<?php
declare(strict_types=1);

/** Installer storage primitives. Importing this file never connects or starts a session. */
final class SdoInstallStorage {
    public static function absolute(string $path): string {
        if($path===''||$path[0]!=='/'||preg_match('/[\x00-\x1f\x7f\\\\]/',$path))throw new RuntimeException('Нужен абсолютный путь Linux без управляющих символов.');
        $parts=[];foreach(explode('/',$path) as $part){if($part==='')continue;if($part==='.'||$part==='..')throw new RuntimeException('Не используйте . или .. в приватном пути.');$parts[]=$part;}
        return '/'.implode('/',$parts);
    }
    public static function inside(string $path,string $root): bool {
        $path=self::absolute($path);$root=rtrim(self::absolute($root),'/');return $path===$root||str_starts_with($path,$root.'/');
    }
    public static function noLinks(string $path): void {
        $cursor='';foreach(explode('/',self::absolute($path)) as $part){if($part==='')continue;$cursor.='/'.$part;if(is_link($cursor))throw new RuntimeException('Символические ссылки в приватном пути не разрешены.');}
    }
    private static function ownerOkay(string $path): bool {
        return !function_exists('posix_geteuid')||posix_geteuid()===0||fileowner($path)===posix_geteuid();
    }
    public static function privateDirectory(string $path): void {
        self::noLinks($path);clearstatcache(true,$path);
        if(!is_dir($path)||!is_readable($path)||!is_writable($path)||(fileperms($path)&0077)!==0||!self::ownerOkay($path))throw new RuntimeException('Приватной папке нужны права 0700 и владелец пользователя PHP.');
    }
    public static function privateFile(string $path): void {
        self::noLinks($path);clearstatcache(true,$path);
        if(!is_file($path)||!is_readable($path)||(fileperms($path)&0077)!==0||!self::ownerOkay($path))throw new RuntimeException('Приватному файлу нужны права 0600 и владелец пользователя PHP.');
    }
    public static function candidate(string $root,string $path,?string $documentRoot=null): string {
        $root=self::absolute(realpath($root)?:$root);$path=self::absolute($path);self::noLinks($path);
        if(self::inside($path,$root)||($documentRoot&&self::inside($path,self::absolute(realpath($documentRoot)?:$documentRoot))))throw new RuntimeException('Приватное хранилище должно находиться вне публичного каталога сайта.');
        $parent=dirname($path);self::noLinks($parent);
        if(!is_dir($parent)||!is_readable($parent)||!is_writable($parent))throw new RuntimeException('Родитель приватной папки должен существовать и быть доступен пользователю PHP.');
        // A sticky system temp directory is safe for an exclusively created,
        // random private child; ordinary group/world-writable parents are not.
        $mode=fileperms($parent);
        if(($mode&0022)!==0&&($mode&01000)===0)throw new RuntimeException('Родитель приватной папки не должен быть доступен на запись другим пользователям.');
        if(file_exists($path)){self::privateDirectory($path);if(array_diff(scandir($path)?:[],['.','..']))throw new RuntimeException('Выберите новую пустую приватную папку.');}
        elseif(is_link($path))throw new RuntimeException('Не используйте символические ссылки.');
        return $path;
    }
    public static function prepare(string $root,string $path,string $id,?string $documentRoot=null): void {
        if(!preg_match('/^[a-f0-9]{32}$/D',$id))throw new RuntimeException('Некорректный идентификатор установки.');
        $marker=$path.'/install-state.json';
        if(is_file($marker)&&!is_link($marker)){
            $state=self::readJson($marker);if(($state['installation_id']??'')!==$id||($state['root_hash']??'')!==hash('sha256',$root))throw new RuntimeException('Приватная папка принадлежит другой установке.');
            self::privateDirectory($path);foreach(['uploads','backups','logs','sessions','tmp'] as $part)self::privateDirectory($path.'/'.$part);return;
        }
        self::candidate($root,$path,$documentRoot);
        if(!is_dir($path)&&!@mkdir($path,0700))throw new RuntimeException('Не удалось создать приватную папку. Выберите другой путь в настройках хостинга.');
        if(!@chmod($path,0700))throw new RuntimeException('Не удалось защитить приватную папку правами 0700.');
        self::privateDirectory($path);
        foreach(['uploads','backups','logs','sessions','tmp'] as $part){$target=$path.'/'.$part;if(!@mkdir($target,0700)||!@chmod($target,0700))throw new RuntimeException('Не удалось создать защищённые подпапки.');self::privateDirectory($target);}
        self::publish($marker,json_encode(['format'=>1,'installation_id'=>$id,'root_hash'=>hash('sha256',$root),'phase'=>'claimed'],JSON_THROW_ON_ERROR)."\n");
    }
    /** Same-directory hard-link publication is atomic and never replaces a target. */
    public static function publish(string $path,string $bytes,bool $allowIdentical=false): void {
        self::noLinks($path);
        if(file_exists($path)){
            self::privateFile($path);if($allowIdentical&&file_get_contents($path)===$bytes)return;
            throw new RuntimeException('Существующая конфигурация не перезаписывается.');
        }
        $temporary=dirname($path).'/.sdo-publish-'.bin2hex(random_bytes(12));$h=@fopen($temporary,'xb');
        if(!$h)throw new RuntimeException('Не удалось создать защищённый файл. Проверьте права папки в панели хостинга.');
        try{
            if(!@chmod($temporary,0600))throw new RuntimeException('Не удалось ограничить права файла.');
            self::writeAll($h,$bytes);
            if(!@link($temporary,$path))throw new RuntimeException('Не удалось опубликовать новый файл без перезаписи. Проверьте поддержку link и права папки.');
        }finally{fclose($h);if(is_file($temporary)&&!is_link($temporary))@unlink($temporary);}
        self::privateFile($path);
    }
    public static function writeAll($handle,string $bytes): void {
        $offset=0;$size=strlen($bytes);while($offset<$size){$written=fwrite($handle,substr($bytes,$offset));if($written===false||$written===0)throw new RuntimeException('Не удалось сохранить установочные файлы. Проверьте свободное место.');$offset+=$written;}
        if(!fflush($handle)||(function_exists('fsync')&&!fsync($handle)))throw new RuntimeException('Не удалось надёжно сохранить установочные файлы.');
    }
    public static function readJson(string $path): array {
        self::privateFile($path);if(filesize($path)>65536)throw new RuntimeException('Повреждён установочный файл.');
        try{$data=json_decode((string)file_get_contents($path),true,20,JSON_THROW_ON_ERROR);}catch(Throwable $e){throw new RuntimeException('Повреждён установочный файл.',0,$e);}
        if(!is_array($data)||array_is_list($data))throw new RuntimeException('Некорректный установочный файл.');return $data;
    }
    public static function rewriteState(string $path,array $state): void {
        self::privateFile($path);$temporary=dirname($path).'/.sdo-state-'.bin2hex(random_bytes(12));self::publish($temporary,json_encode($state,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n");
        if(!@rename($temporary,$path)){@unlink($temporary);throw new RuntimeException('Не удалось сохранить состояние установки.');}
    }
    /** Runtime reads data, never executes the external JSON as PHP. */
    public static function installedPrivateConfig(string $root): ?array {
        $root=self::absolute(realpath($root)?:$root);$pointer=$root.'/config/install.pointer.json';
        if(!file_exists($pointer)&&!is_link($pointer))return null;
        $data=self::readJson($pointer);$keys=array_keys($data);sort($keys);
        if($keys!==['format','installation_id','private_config']||$data['format']!==1||!is_string($data['installation_id'])||!preg_match('/^[a-f0-9]{32}$/D',$data['installation_id'])||!is_string($data['private_config']))throw new RuntimeException('Некорректный указатель установки.');
        $lock=self::readJson($root.'/config/install.lock');
        if(($lock['phase']??'')!=='complete'||($lock['installation_id']??'')!==$data['installation_id']||($lock['root_hash']??'')!==hash('sha256',$root))throw new RuntimeException('Установка ещё не завершена.');
        $file=self::absolute($data['private_config']);if(basename($file)!=='configuration.json'||self::inside($file,$root))throw new RuntimeException('Некорректный путь приватной конфигурации.');
        $storage=dirname($file);self::privateDirectory($storage);$marker=self::readJson($storage.'/install-state.json');$envelope=self::readJson($file);
        if(($marker['phase']??'')!=='complete'||($marker['root_hash']??'')!==hash('sha256',$root)||($marker['installation_id']??'')!==$data['installation_id']||($envelope['format']??'')!==1||($envelope['installation_id']??'')!==$data['installation_id']||!is_array($envelope['configuration']??null))throw new RuntimeException('Не удалось проверить завершённую установку.');
        $values=$envelope['configuration'];$allowed=['url','db_dsn','db_user','db_password','storage_dir','timezone','demo_mode','public_demo','demo_database','release_zip','release_sha256'];
        foreach($values as $key=>$value)if(!in_array($key,$allowed,true)||(!is_string($value)&&!is_bool($value)))throw new RuntimeException('Некорректная приватная конфигурация.');
        foreach(['url','db_dsn','db_user','db_password','storage_dir','timezone'] as $key)if(!isset($values[$key])||!is_string($values[$key])||str_contains($values[$key],"\0"))throw new RuntimeException('Некорректный тип приватной конфигурации.');
        if(($values['storage_dir']??'')!==$storage)throw new RuntimeException('Приватная конфигурация не соответствует хранилищу.');return $values;
    }
}
