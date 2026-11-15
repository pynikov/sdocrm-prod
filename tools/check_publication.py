"""Проверка всей доступной истории и публикуемого дерева на секреты Gitleaks 8.30.1.

Содержимое находок не выводится. Исключаются только проверенные хеши файлов,
открытые отпечатки и точно перечисленные публичные идентификаторы.
"""
from pathlib import Path,PurePosixPath
import subprocess,tempfile,json,hashlib,re,shutil,os
ROOT=Path(__file__).resolve().parents[1]
EXE=os.environ.get('GITLEAKS','gitleaks')
def git(*args):return subprocess.check_output(['git',*args],cwd=ROOT,stderr=subprocess.PIPE)
def literal(s):return "'''"+s+"'''"
def main():
    names=sorted({x.decode() for x in git('ls-files','--cached','--others','--exclude-standard','-z').split(b'\0') if x and (ROOT/x.decode()).is_file()})
    errors=[];allowed={}
    def permit(path,value):allowed.setdefault(path,set()).add(value)
    policy=json.loads((ROOT/'tools/security_public_values.json').read_text('utf8'))
    for row in policy['reviewed_public_values']:
        for value in row['values']:permit(row['file'],value)
    for name in names:
        p=ROOT/name;raw=p.read_bytes()
        if PurePosixPath(name).name in {'.env','id_rsa','id_ed25519','key.properties'} or p.suffix.lower() in {'.jks','.keystore','.p12','.pfx'}:errors.append({'file':name,'reason':'Файл с приватными данными не допускается в Git'})
        if re.search(rb'-----BEGIN (?:RSA |EC |OPENSSH |DSA |ENCRYPTED )?PRIVATE KEY-----[\r\n]+[A-Za-z0-9+/=\r\n]{40,}',raw):errors.append({'file':name,'reason':'Содержимое закрытого ключа'})
        if p.suffix!='.json' or len(raw)>8000000:continue
        try:data=json.loads(raw)
        except (ValueError,UnicodeError):continue
        def walk(value):
            if isinstance(value,dict):
                path=next((value[k] for k in ['path','file','name'] if isinstance(value.get(k),str)),None)
                for key,item in value.items():
                    if isinstance(item,str) and re.fullmatch('[a-f0-9]{64}',item):
                        for target in [key,path]:
                            if not target:continue
                            for candidate in [ROOT/target,p.parent/target,p.parent.parent/target]:
                                try:
                                    if not candidate.resolve().is_relative_to(ROOT.resolve()) or not candidate.is_file():continue
                                    body=candidate.read_bytes();lf=body.replace(b'\r\n',b'\n')
                                    if item in {hashlib.sha256(x).hexdigest() for x in [body,lf,lf.replace(b'\n',b'\r\n')]}:permit(name,item)
                                except OSError:pass
                    elif isinstance(item,(dict,list)):walk(item)
            elif isinstance(value,list):
                for item in value:walk(item)
        walk(data)
    config='[extend]\nuseDefault = true\n\n[[rules]]\nid = "generic-api-key"\n'
    for path,values in sorted(allowed.items()):
        if not values:continue
        config+='\n[[rules.allowlists]]\ndescription = "Проверенные публичные значения; не секреты"\ncondition = "AND"\nregexTarget = "secret"\npaths = ['+literal(r'(?:^|/)'+re.escape(path)+r'$')+']\nregexes = ['+','.join(literal('^'+re.escape(v)+'$') for v in sorted(values))+']\n'
    # Библиотечная константа клавиатуры не является авторизацией.
    if (ROOT/'web/assets/vendor/quill/1.3.7/quill.min.js').is_file():
        config+="""\n[[rules.allowlists]]
condition = "AND"
regexTarget = "match"
paths = ['''(?:^|/)web/assets/vendor/quill/1\\.3\\.7/quill\\.min\\.js$''']
regexes = ['''e\\.SHORTKEY=e\\.default=void ''']
"""
    scans=[]
    with tempfile.TemporaryDirectory(prefix='repository-publication-') as tmp:
        base=Path(tmp);tree=base/'tree';tree.mkdir();cfg=base/'trusted.toml';cfg.write_text(config,encoding='utf8')
        for name in names:
            dest=tree/name;dest.parent.mkdir(parents=True,exist_ok=True);shutil.copyfile(ROOT/name,dest)
        for mode,target in [('git',ROOT),('dir',tree)]:
            report=base/(mode+'.json');cmd=[EXE,mode,str(target),'--redact=100','--no-banner','--no-color','--config='+str(cfg),'--ignore-gitleaks-allow','--report-format=json','--report-path='+str(report),'--log-level=error']
            if mode=='git':cmd+=['--log-opts=--all']
            p=subprocess.run(cmd,capture_output=True,text=True,timeout=900)
            if p.returncode not in [0,1] or not report.exists():raise RuntimeError('Gitleaks не завершил проверку; секретные значения в вывод не включены')
            found=json.loads(report.read_text('utf8'))
            for f in found:errors.append({'scope':mode,'file':f['File'],'line':f['StartLine'],'rule':f['RuleID'],'commit':f.get('Commit','')})
            scans.append({'scope':mode,'unresolved':len(found)})
    print(json.dumps({'scans':scans,'published_files':len(names),'errors':errors},ensure_ascii=False,indent=2))
    raise SystemExit(bool(errors))
if __name__=='__main__':main()
