<?php
declare(strict_types=1);
require_once __DIR__.'/install_storage.php';

final class SdoInstallerInputException extends RuntimeException {}

/** Browser fresh installer. It does not load the application or connect on import. */
final class SdoInstaller {
    private string $root;
    private array $state=[],$errors=[],$checks=[];
    private const TTL=1800;
    private const STEPS=['welcome'=>'Начало','requirements'=>'Проверка хостинга','database'=>'Подключение','administrator'=>'Организация и администратор','review'=>'Проверка и установка','complete'=>'Готово'];
    public function __construct(string $root){$actual=realpath($root);if(!$actual)throw new RuntimeException('Папка приложения не найдена.');$this->root=SdoInstallStorage::absolute($actual);}
    public static function requiresSetup(string $root): bool {
        foreach(['SDO_LOCAL_CONFIG','SDO_DB_DSN','SDO_DB_USER','SDO_DB_PASSWORD','SDO_APP_URL','SDO_STORAGE_DIR'] as $key)if(getenv($key)!==false)return false;
        foreach(['/config/database.php','/config/install.pointer.json','/config/install.lock'] as $part)if(file_exists($root.$part)||is_link($root.$part))return false;
        return !file_exists(dirname($root).'/documents-private.php')&&!is_link(dirname($root).'/documents-private.php');
    }
    private function https(): bool {return in_array(strtolower((string)($_SERVER['HTTPS']??'')),['on','1'],true)||(int)($_SERVER['SERVER_PORT']??0)===443;}
    private function local(): bool {
        $host=trim((string)parse_url('http://'.($_SERVER['HTTP_HOST']??''),PHP_URL_HOST),'[]');
        return in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true)&&in_array($host,['localhost','127.0.0.1','::1'],true);
    }
    private function origin(): string {
        $host=(string)($_SERVER['HTTP_HOST']??'localhost');
        if(!preg_match('/\A(?:[a-zA-Z0-9.-]+|\[[0-9a-fA-F:]+\])(?::[0-9]{1,5})?\z/D',$host))throw new SdoInstallerInputException('Откройте установщик по основному адресу сайта.');
        return ($this->https()?'https':'http').'://'.$host;
    }
    private function defaults(): array {
        try{$url=$this->origin();}catch(SdoInstallerInputException $e){$url='';}
        return ['db_host'=>'localhost','db_port'=>'3306','db_name'=>'','db_user'=>'','app_url'=>$url,'storage_dir'=>'','timezone'=>'Europe/Moscow','admin_username'=>'admin','admin_name'=>'Администратор','organization_name'=>'','with_demo'=>'0'];
    }
    private function start(): void {
        if(!$this->https()&&!$this->local()){http_response_code(403);throw new SdoInstallerInputException('Откройте установщик по HTTPS. HTTP разрешён только на локальном компьютере.');}
        if(session_status()!==PHP_SESSION_NONE)throw new SdoInstallerInputException('Откройте установщик отдельной страницей.');
        ini_set('session.use_strict_mode','1');ini_set('session.gc_maxlifetime',(string)self::TTL);
        session_name('SDO_INSTALL_'.substr(hash('sha256',$this->root),0,12));
        session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$this->https(),'httponly'=>true,'samesite'=>'Strict']);
        if(!session_start())throw new SdoInstallerInputException('Не удалось открыть сессию. Проверьте session.save_path в панели PHP.');
        $saved=$_SESSION['sdo_installer']??null;
        if(!is_array($saved)||($saved['root_hash']??'')!==hash('sha256',$this->root)||($saved['expires']??0)<time()){
            $saved=['root_hash'=>hash('sha256',$this->root),'step'=>'welcome','csrf'=>bin2hex(random_bytes(32)),'owner_secret'=>bin2hex(random_bytes(32)),'attempt_id'=>bin2hex(random_bytes(16)),'expires'=>time()+self::TTL,'values'=>$this->defaults()];
        }
        $this->state=$saved;
    }
    private function scalar(string $key,int $max=4096): string {
        $value=$_POST[$key]??'';
        if(!is_string($value)||strlen($value)>$max||preg_match('/[\x00-\x1f\x7f]/',$value)||preg_match('//u',$value)!==1)throw new SdoInstallerInputException('Проверьте формат полей. Управляющие символы и некорректная кодировка не поддерживаются.');
        return $value;
    }
    private function requirement(string $label,bool $ok,string $hint,bool $required=true): void {$this->checks[]=['label'=>$label,'ok'=>$ok,'hint'=>$hint,'required'=>$required];}
    private function requirements(): bool {
        $this->checks=[];$this->requirement('Linux и PHP 8.3+',PHP_OS_FAMILY==='Linux'&&PHP_VERSION_ID>=80300,'Выберите PHP 8.3 или новее на Linux-хостинге. Другие платформы этим выпуском не подтверждены.');
        foreach(['pdo_mysql','mbstring','zip','fileinfo','openssl','dom','json','session','filter','hash','ctype'] as $ext)$this->requirement('Расширение '.$ext,extension_loaded($ext),'Включите расширение в панели PHP.');
        foreach(['random_bytes','password_hash','password_verify','fopen','flock','fwrite','fflush','fsync','chmod','mkdir','link','rename'] as $fn)$this->requirement('Функция '.$fn,function_exists($fn),'Разрешите функцию в панели PHP. Для атомарной конфигурации нужна link.');
        $dir=$this->root.'/config';$safe=is_dir($dir)&&is_writable($dir)&&!is_link($dir)&&(fileperms($dir)&0022)===0;
        $this->requirement('Запись в папку config',$safe,'На время установки разрешите PHP запись в config, обычно права 0755 и владелец пользователя сайта. Не используйте 777.');
        $this->requirement('Полный пакет приложения',is_readable($this->root.'/migrations/schema.sql')&&is_readable($this->root.'/config/database.example.php'),'Загрузите весь архив, включая migrations и config.');
        $this->requirement('Сессия установщика',session_status()===PHP_SESSION_ACTIVE,'Проверьте session.save_path и разрешение cookies.');
        $this->requirement('Загрузка файлов',filter_var(ini_get('file_uploads'),FILTER_VALIDATE_BOOLEAN),'Включите file_uploads.');
        $this->requirement('До 20 файлов за один раз',(int)ini_get('max_file_uploads')>=30,'Рекомендуется max_file_uploads=30: приложение принимает до 20 и должно видеть превышение лимита.',false);
        $this->requirement('Время выполнения',((int)ini_get('max_execution_time')===0||(int)ini_get('max_execution_time')>=60),'Для большой установки удобно max_execution_time=120.',false);
        foreach($this->checks as $check)if($check['required']&&!$check['ok'])return false;return true;
    }
    private function autoStorage(): string {
        $doc=realpath((string)($_SERVER['DOCUMENT_ROOT']??''))?:$this->root;
        return dirname($doc).'/.sdo-private-'.substr(hash('sha256',$this->root),0,10).'-'.substr($this->state['attempt_id'],0,10);
    }
    private function rate(): void {
        $path=$this->root.'/config/.installer-rate.json';SdoInstallStorage::noLinks($path);$h=@fopen($path,'c+b');
        if(!$h)throw new SdoInstallerInputException('Для шагов установки разрешите PHP запись в папку config. Не используйте права 777.');
        try{
            if(!chmod($path,0600)||!flock($h,LOCK_EX))throw new SdoInstallerInputException('Не удалось безопасно ограничить попытки установки.');
            $raw=stream_get_contents($h,65537);if($raw===false||strlen($raw)>65536)throw new SdoInstallerInputException('Повреждён счётчик установщика. Обратитесь к администратору хостинга.');
            $data=$raw===''?[]:json_decode($raw,true,8,JSON_THROW_ON_ERROR);if(!is_array($data))throw new RuntimeException('Invalid installer budget');
            $now=time();foreach($data as $key=>$row)if(!is_array($row)||($row['start']??0)<$now-900)unset($data[$key]);
            $key=hash('sha256',(string)($_SERVER['REMOTE_ADDR']??''));$row=$data[$key]??['start'=>$now,'count'=>0];
            if($row['count']>=80||count($data)>128){http_response_code(429);throw new SdoInstallerInputException('Слишком много попыток. Повторите установку через 15 минут.');}
            $row['count']++;$data[$key]=$row;rewind($h);if(!ftruncate($h,0))throw new RuntimeException('Cannot write budget');SdoInstallStorage::writeAll($h,json_encode($data,JSON_THROW_ON_ERROR));
        }finally{flock($h,LOCK_UN);fclose($h);}
    }
    private function signature(): string {
        return hash('sha256',json_encode([$this->state['values'],$this->state['db_password']??''],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
    }
    private function connect(): PDO {
        $v=$this->state['values'];$host=trim($v['db_host'],'[]');
        $pdo=new PDO('mysql:host='.$host.';port='.$v['db_port'].';dbname='.$v['db_name'].';charset=utf8mb4',$v['db_user'],$this->state['db_password']??'',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_TIMEOUT=>5]);
        $version=(string)$pdo->query('SELECT VERSION()')->fetchColumn();
        if(stripos($version,'mariadb')!==false||!preg_match('/^(\d+\.\d+\.\d+)/',$version,$m)||version_compare($m[1],'8.0.16','<'))throw new SdoInstallerInputException('Нужна MySQL 8.0.16 или новее. MariaDB этим выпуском не поддерживается.');
        $offset=(new DateTimeImmutable('now',new DateTimeZone($v['timezone'])))->format('P');$pdo->exec('SET SESSION time_zone='.$pdo->quote($offset));return $pdo;
    }
    private function database(): void {
        if(!empty($this->state['finalize_only']))throw new SdoInstallerInputException('База уже подготовлена этой установкой. Завершите публикацию конфигурации на последнем шаге.');
        $old=$this->state['values'];$sameTarget=true;
        foreach(['db_host','db_port','db_name','db_user','app_url','storage_dir','timezone'] as $key){$value=trim($this->scalar($key));if(in_array($key,['db_host','db_port','db_name','db_user'],true)&&$value!==$old[$key])$sameTarget=false;$this->state['values'][$key]=$value;}
        $v=$this->state['values'];
        if(!preg_match('/^[A-Za-z0-9_.:\[\]-]{1,255}$/D',$v['db_host'])||!ctype_digit($v['db_port'])||(int)$v['db_port']<1||(int)$v['db_port']>65535||!preg_match('/^[A-Za-z0-9_]{1,64}$/D',$v['db_name'])||$v['db_user']===''||strlen($v['db_user'])>128)throw new SdoInstallerInputException('Проверьте сервер, порт, имя базы и пользователя.');
        $url=rtrim($v['app_url'],'/');$parts=parse_url($url);$actual=parse_url($this->origin());
        if(!filter_var($url,FILTER_VALIDATE_URL)||!$parts||isset($parts['user'])||isset($parts['pass'])||isset($parts['query'])||isset($parts['fragment'])||!empty($parts['path'])||strtolower((string)($parts['host']??''))!==strtolower((string)($actual['host']??''))||($parts['scheme']??'')!==$actual['scheme']||(int)($parts['port']??($parts['scheme']==='https'?443:80))!==(int)($actual['port']??($actual['scheme']==='https'?443:80)))throw new SdoInstallerInputException('Укажите текущий основной адрес сайта без подпапки и параметров. Откройте мастер сразу по нужному домену.');
        if(!in_array($v['timezone'],DateTimeZone::listIdentifiers(),true))throw new SdoInstallerInputException('Выберите существующий часовой пояс.');
        $password=$this->scalar('db_password');if(!$sameTarget&&$password==='')throw new SdoInstallerInputException('Для другого подключения заново введите пароль базы.');
        if($password!==''||!$sameTarget||!array_key_exists('db_password',$this->state))$this->state['db_password']=$password;
        if(!empty($this->state['requires_new_database'])){$this->state['attempt_id']=bin2hex(random_bytes(16));if($v['storage_dir']===($this->state['failed_storage']??''))$v['storage_dir']='';}
        $this->state['values']['app_url']=$url;
        try{$storage=SdoInstallStorage::candidate($this->root,$v['storage_dir']!==''?$v['storage_dir']:$this->autoStorage(),$_SERVER['DOCUMENT_ROOT']??null);}catch(RuntimeException $e){throw new SdoInstallerInputException($e->getMessage());}
        $this->state['values']['storage_dir']=$storage;
        $pdo=$this->connect();if($pdo->query('SHOW FULL TABLES')->fetchColumn()!==false)throw new SdoInstallerInputException('База не пуста. Выберите отдельную новую пустую базу. Существующие таблицы установщик не удаляет.');
        $this->state['database_validated']=$this->signature();unset($this->state['admin_hash'],$this->state['requires_new_database']);$this->state['step']='administrator';
    }
    private function administrator(): void {
        foreach(['admin_username','admin_name','organization_name'] as $key)$this->state['values'][$key]=trim($this->scalar($key,512));
        $v=$this->state['values'];$password=$this->scalar('admin_password',1024);$confirm=$this->scalar('admin_password_confirm',1024);
        if(!preg_match('/^[\p{L}\p{N}_.@-]{1,50}$/uD',$v['admin_username'])||$v['admin_name']===''||mb_strlen($v['admin_name'])>100||$v['organization_name']===''||mb_strlen($v['organization_name'])>120)throw new SdoInstallerInputException('Укажите логин до 50 символов, ФИО до 100 и название организации до 120 символов.');
        if(strlen($password)<12||strlen($password)>72||trim($password)===''||!hash_equals($password,$confirm))throw new SdoInstallerInputException('Пароль администратора: 12–72 байта. Подтверждение должно совпадать.');
        $demo=$this->scalar('with_demo',1);if(!in_array($demo,['','0','1'],true))throw new SdoInstallerInputException('Выберите допустимый вариант примеров.');
        if($demo==='1'&&!is_readable($this->root.'/includes/demo_seed.php'))throw new SdoInstallerInputException('Пакет учебных данных не найден. Выберите чистую установку.');
        $this->state['values']['with_demo']=$demo==='1'?'1':'0';$this->state['admin_hash']=password_hash($password,PASSWORD_BCRYPT,['cost'=>12]);unset($_POST['admin_password'],$_POST['admin_password_confirm']);
        // The connection was validated before adding organization/admin display values.
        $this->state['database_validated']=$this->signature();$this->state['step']='review';
    }
    private function lockPath(): string {return $this->root.'/config/install.lock';}
    private function ownLock(array $lock): bool {return ($lock['owner_hash']??'')===hash('sha256',$this->state['owner_secret']??'')&&($lock['root_hash']??'')===hash('sha256',$this->root);}
    private function writeLock(array $data): void {
        if(file_exists($this->lockPath()))SdoInstallStorage::rewriteState($this->lockPath(),$data);else SdoInstallStorage::publish($this->lockPath(),json_encode($data,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n");
    }
    private function markerMatches(PDO $pdo,string $id): bool {
        try{$st=$pdo->prepare("SELECT setting_key,setting_value FROM settings WHERE setting_key IN('installation_id','installation_schema_sha256')");$st->execute();$values=$st->fetchAll(PDO::FETCH_KEY_PAIR);return ($values['installation_id']??'')===$id&&($values['installation_schema_sha256']??'')===hash_file('sha256',$this->root.'/migrations/schema.sql');}catch(PDOException $e){return false;}
    }
    private function seed(PDO $pdo,string $id): void {
        require_once $this->root.'/includes/app_config.php';$v=$this->state['values'];$pdo->beginTransaction();$commitAttempted=false;
        try{
            $pdo->prepare('INSERT INTO users(username,name,role,password)VALUES(?,?,?,?)')->execute([$v['admin_username'],$v['admin_name'],'admin',$this->state['admin_hash']]);$adminId=(int)$pdo->lastInsertId();
            $insert=$pdo->prepare('INSERT INTO settings(setting_key,setting_value)VALUES(?,?)');
            foreach(appConfigurationRegistry() as $key=>$spec)$insert->execute([$key,$key==='organization_name'?$v['organization_name']:$spec['default']]);
            foreach(['site_title'=>'Документооборот','schema_version'=>'universal-1','universal_migration_v1'=>'1','installation_id'=>$id,'installation_schema_sha256'=>hash_file('sha256',$this->root.'/migrations/schema.sql')] as $key=>$value)$insert->execute([$key,$value]);
            $st=$pdo->prepare('INSERT INTO statuses(name,color,is_completed)VALUES(?,?,?)');foreach([['Новый','#64748b',0],['В работе','#2563eb',0],['Завершено','#15803d',1],['Отменено','#6b7280',1]] as $row)$st->execute($row);
            if($v['with_demo']==='1'){require_once $this->root.'/includes/demo_seed.php';$result=sdoSeedDemoData($pdo,$adminId,$this->root,$v['storage_dir']);$this->state['seed_counts']=array_intersect_key($result,array_flip(['documents','archived_documents','attachments','tasks','counterparties','responsibles']));}
            $commitAttempted=true;if(!$pdo->commit())throw new RuntimeException('Commit not acknowledged');
        }catch(Throwable $e){
            $rolledBack=false;try{if($pdo->inTransaction())$rolledBack=$pdo->rollBack();}catch(Throwable $ignored){}
            // New private storage is retained on every failed attempt. In particular,
            // never unlink training files when COMMIT may have succeeded.
            $this->state['commit_uncertain']=$commitAttempted&&!$rolledBack;throw $e;
        }
    }
    private function install(): void {
        if($this->state['step']!=='review'||$this->scalar('confirm_install',1)!=='1'||empty($this->state['admin_hash'])||($this->state['database_validated']??'')!==$this->signature())throw new SdoInstallerInputException('Проверьте последний шаг и подтвердите установку.');
        if(!$this->requirements())throw new SdoInstallerInputException('Сначала устраните обязательные замечания проверки хостинга.');
        $guardPath=$this->root.'/config/.install.guard';SdoInstallStorage::noLinks($guardPath);$guard=@fopen($guardPath,'c+b');if(!$guard)throw new SdoInstallerInputException('Не удалось открыть блокировку установки. Проверьте права config.');
        $pdo=null;$dbLock=null;$status=[];
        try{
            if(!chmod($guardPath,0600)||!flock($guard,LOCK_EX|LOCK_NB))throw new SdoInstallerInputException('Другой процесс уже выполняет установку. Повторите позже.');
            if(file_exists($this->lockPath())){$prior=SdoInstallStorage::readJson($this->lockPath());if(($prior['phase']??'')==='complete'||!$this->ownLock($prior))throw new SdoInstallerInputException('Установка уже завершена или занята другой сессией. Существующие файлы не изменены.');}
            elseif(!self::requiresSetup($this->root))throw new SdoInstallerInputException('Найдена существующая конфигурация. Повторная установка запрещена.');
            $v=$this->state['values'];$id=$this->state['attempt_id'];$status=['format'=>1,'root_hash'=>hash('sha256',$this->root),'installation_id'=>$id,'owner_hash'=>hash('sha256',$this->state['owner_secret']),'phase'=>'claimed','started_at'=>gmdate('c')];$this->writeLock($status);
            $pdo=$this->connect();$dbLock='sdo.install.'.substr(hash('sha256',(string)$pdo->query('SELECT DATABASE()')->fetchColumn()),0,40);$q=$pdo->prepare('SELECT GET_LOCK(?,0)');$q->execute([$dbLock]);if((int)$q->fetchColumn()!==1)throw new SdoInstallerInputException('С этой базой уже работает другой установщик.');
            $seeded=$this->markerMatches($pdo,$id);
            if(!$seeded&&$pdo->query('SHOW FULL TABLES')->fetchColumn()!==false)throw new SdoInstallerInputException('База больше не пуста. Установка не удаляет и не заменяет существующие таблицы.');
            SdoInstallStorage::prepare($this->root,$v['storage_dir'],$id,$_SERVER['DOCUMENT_ROOT']??null);
            if(!$seeded){
                $status['phase']='schema';$this->writeLock($status);SdoInstallStorage::rewriteState($v['storage_dir'].'/install-state.json',$status);
                $schema=file_get_contents($this->root.'/migrations/schema.sql');if($schema===false)throw new RuntimeException('Schema unavailable');
                try{$pdo->exec($schema);}finally{try{$pdo->exec('SET FOREIGN_KEY_CHECKS=1');}catch(Throwable $ignored){}}
                $status['phase']='seeding';$this->writeLock($status);SdoInstallStorage::rewriteState($v['storage_dir'].'/install-state.json',$status);$this->seed($pdo,$id);
            }
            if(!$this->markerMatches($pdo,$id))throw new RuntimeException('Installation marker missing');
            $status['phase']='seeded';$this->writeLock($status);SdoInstallStorage::rewriteState($v['storage_dir'].'/install-state.json',$status);$this->state['finalize_only']=true;
            $configuration=['url'=>$v['app_url'],'db_dsn'=>'mysql:host='.trim($v['db_host'],'[]').';port='.$v['db_port'].';dbname='.$v['db_name'].';charset=utf8mb4','db_user'=>$v['db_user'],'db_password'=>$this->state['db_password'],'storage_dir'=>$v['storage_dir'],'timezone'=>$v['timezone'],'demo_mode'=>false,'public_demo'=>false,'demo_database'=>'','release_zip'=>''];
            $configFile=$v['storage_dir'].'/configuration.json';$bytes=json_encode(['format'=>1,'installation_id'=>$id,'configuration'=>$configuration],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)."\n";SdoInstallStorage::publish($configFile,$bytes,true);
            $template=file_get_contents($this->root.'/config/database.example.php');if($template===false)throw new RuntimeException('Configuration template missing');SdoInstallStorage::publish($this->root.'/config/database.php',$template,true);
            $pointer=json_encode(['format'=>1,'installation_id'=>$id,'private_config'=>$configFile],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";SdoInstallStorage::publish($this->root.'/config/install.pointer.json',$pointer,true);
            $status['phase']='complete';$status['completed_at']=gmdate('c');SdoInstallStorage::rewriteState($v['storage_dir'].'/install-state.json',$status);$this->writeLock($status);
            $this->state=['step'=>'complete','values'=>['admin_username'=>$v['admin_username'],'organization_name'=>$v['organization_name'],'app_url'=>$v['app_url']],'csrf'=>'','expires'=>time()+self::TTL,'root_hash'=>hash('sha256',$this->root)];
            unset($_SESSION['sdo_installer']);session_regenerate_id(true);
        }catch(Throwable $e){
            if($status&&isset($this->state['values']['storage_dir'])){
                $status['phase']='failed';$status['failed_at']=gmdate('c');try{$this->writeLock($status);}catch(Throwable $ignored){}
                $storage=$this->state['values']['storage_dir'];if(is_file($storage.'/install-state.json'))try{SdoInstallStorage::rewriteState($storage.'/install-state.json',$status);}catch(Throwable $ignored){}
                // Seed marker is transactional proof. Reconnection is only a read,
                // never a second seeding attempt or destructive schema cleanup.
                $confirmed=false;try{$probe=$this->connect();$confirmed=$this->markerMatches($probe,$this->state['attempt_id']);}catch(Throwable $ignored){}
                if($confirmed){$this->state['finalize_only']=true;$this->state['step']='review';$this->errors[]='База подготовлена. Файлы сохранены. Устраните причину в настройках хостинга и повторите последний шаг: данные повторно не создаются.';}
                else{$this->state['requires_new_database']=true;$this->state['failed_storage']=$storage;$this->state['step']='database';unset($this->state['database_validated'],$this->state['admin_hash']);$this->errors[]='Установка остановлена. Существующие таблицы и приватная папка сохранены. Для новой попытки выберите другую пустую базу и новую папку; установщик ничего не удаляет.';}
                error_log('SDO installer stopped in controlled phase; exception class='.get_class($e).'; SQLSTATE='.($e instanceof PDOException?(string)$e->getCode():'n/a'));
                http_response_code(422);
            }else throw $e;
        }finally{
            if($pdo&&$dbLock)try{$pdo->prepare('SELECT RELEASE_LOCK(?)')->execute([$dbLock]);}catch(Throwable $ignored){}
            if(is_resource($guard)){flock($guard,LOCK_UN);fclose($guard);}
        }
    }
    private function model(bool $locked=false): array {
        $values=$this->state['values']??$this->defaults();$summary=[];
        foreach(['app_url'=>'Адрес программы','organization_name'=>'Организация','admin_username'=>'Администратор','db_host'=>'Сервер MySQL','db_name'=>'Новая база','db_user'=>'Пользователь базы','storage_dir'=>'Приватное хранилище','timezone'=>'Часовой пояс'] as $key=>$label)if(isset($values[$key]))$summary[]=['label'=>$label,'value'=>(string)$values[$key]];
        $summary[]=['label'=>'Начальные данные','value'=>($values['with_demo']??'0')==='1'?'Учебные примеры, вход под вашим администратором':'Чистая установка'];
        $step=$locked?'complete':($this->state['step']??'welcome');$canContinue=true;
        if($step==='requirements')foreach($this->checks as $check)if($check['required']&&!$check['ok'])$canContinue=false;
        return ['step'=>$step,'steps'=>self::STEPS,'csrf'=>$this->state['csrf']??'','values'=>$values,'errors'=>$this->errors,'checks'=>$this->checks,'summary'=>$summary,'notice'=>$locked?'Установка уже настроена или заблокирована. Повторная установка не изменяет существующие данные.':(!empty($this->state['finalize_only'])?'Осталось безопасно завершить запись конфигурации. Повторного заполнения базы не будет.':''),'can_continue'=>$canContinue&&!$locked,'locked'=>$locked,'login_url'=>!empty($values['app_url'])?$values['app_url'].'/login.php':'login.php','demo_available'=>is_readable($this->root.'/includes/demo_seed.php')];
    }
    public function handleRequest(): array {
        try{
            $this->start();
            $lock=file_exists($this->lockPath())||is_link($this->lockPath())?SdoInstallStorage::readJson($this->lockPath()):null;
            if($lock&&($lock['phase']??'')==='complete'){http_response_code(410);return $this->model(true);}
            if(!self::requiresSetup($this->root)&&(!$lock||!$this->ownLock($lock))){http_response_code(410);return $this->model(true);}
            if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
                if(!is_string($_POST['_csrf']??null)||!hash_equals($this->state['csrf'],$_POST['_csrf'])){http_response_code(403);throw new SdoInstallerInputException('Форма устарела. Обновите страницу и повторите шаг.');}
                $this->rate();
                $action=$this->scalar('action',32);
                if($action==='requirements'){$wasWelcome=$this->state['step']==='welcome';$this->state['step']='requirements';if($this->requirements()&&!$wasWelcome)$this->state['step']='database';}
                elseif($action==='database'&&in_array($this->state['step'],['database','administrator','review'],true))$this->database();
                elseif($action==='administrator'&&$this->state['step']==='administrator')$this->administrator();
                elseif($action==='install'&&$this->state['step']==='review')$this->install();
                elseif($action==='back'){
                    $target=$this->scalar('target',32);$current=array_search($this->state['step'],array_keys(self::STEPS),true);$wanted=array_search($target,array_keys(self::STEPS),true);
                    if(!empty($this->state['finalize_only'])||$wanted===false||$current===false||$wanted>=$current||$target==='complete')throw new SdoInstallerInputException('Продолжите с текущего шага.');
                    $this->state['step']=$target;if($target==='database')unset($this->state['admin_hash'],$this->state['database_validated']);
                }else throw new SdoInstallerInputException('Продолжите установку с текущего шага.');
            }
        }catch(PDOException $e){http_response_code(422);$this->errors[]='Не удалось подключиться к новой базе. Проверьте сервер, базу, пользователя, пароль и права в панели хостинга.';}
        catch(SdoInstallerInputException $e){if(http_response_code()<400)http_response_code(422);$this->errors[]=$e->getMessage();}
        catch(Throwable $e){if(http_response_code()<400)http_response_code(422);$this->errors[]='Не удалось безопасно выполнить шаг. Проверьте папки, права и полный пакет приложения. Существующие данные не перезаписываются.';error_log('SDO installer request failed; exception class='.get_class($e));}
        if(session_status()===PHP_SESSION_ACTIVE&&($this->state['step']??'')!=='complete'){$this->state['expires']=time()+self::TTL;$_SESSION['sdo_installer']=$this->state;}
        if(($this->state['step']??'')==='requirements')$this->requirements();
        $model=$this->model();$model['redirect']=(($_SERVER['REQUEST_METHOD']??'GET')==='POST'&&$this->errors===[]&&($this->state['step']??'')!=='complete');return $model;
    }
}
