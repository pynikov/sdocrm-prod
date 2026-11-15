#!/usr/bin/env python3
"""Build deterministic, root-flat SDOCRM source and hosting archives.
Run after the release owner signs the frozen attribution manifest. No signing key,
production configuration, database or uploaded documents belong in a release.
"""
import argparse,hashlib,json,re,stat,subprocess,zipfile
from pathlib import Path
ROOT=Path(__file__).resolve().parent.parent
ROOT_FILES={'.editorconfig','.gitignore','.gitattributes','.htaccess','.user.ini','VERSION','LICENSE','NOTICE','README.md','CHANGELOG.md','robots.txt','sitemap.xml','INSTALL.html','help.html','archive.php','auth.php','backup_db.php','backup_files.php','db.php','download-release.php','footer.php','functions.php','header.php','helpers.php','index.php','install.php','login.php','logout.php','script.js','style.css'}
SOURCE_DIRS={'tools','assets','admin','api','bin','config','css','docs','includes','journals','js','resources','tests','deploy','screenshots','.github'}
SKIP_PARTS={'.git','node_modules','vendor','__pycache__','dist','outputs','storage','logs','uploads','backups','test-results','.auth'}
PRIVATE_PATHS={'config/database.php','config/install.pointer.json','config/install.lock','config/install-state.json'}
PUBLIC_RESOURCES={'resources/.htaccess','resources/attribution.json','resources/attribution.sig','resources/attribution-public.pem'}
PRIVATE_SUFFIXES={'.tgz','.zip','.gz','.tar','.bak','.old','.orig','.log','.key','.p12','.pfx','.cnf','.sqlite','.db','.pyc'}

def collect(root):
    result={}
    for path in sorted(root.rglob('*')):
        rel=path.relative_to(root).as_posix();parts=path.relative_to(root).parts
        if any(p in SKIP_PARTS for p in parts):continue
        if path.is_symlink():raise ValueError('Release symlink: '+rel)
        if not path.is_file():continue
        if rel in PRIVATE_PATHS or path.name.startswith('.env') or path.suffix.lower() in PRIVATE_SUFFIXES:continue
        if path.suffix.lower()=='.sql' and rel!='migrations/schema.sql':continue
        if path.suffix.lower()=='.pem' and rel!='resources/attribution-public.pem':continue
        if len(parts)==1:
            if rel not in ROOT_FILES:continue
        elif parts[0]=='migrations':
            if rel not in {'migrations/schema.sql','migrations/universal.php'}:continue
        elif parts[0] not in SOURCE_DIRS:continue
        if parts[0]=='config' and rel not in {'config/.htaccess','config/database.example.php','config/private.example.php'}:continue
        if parts[0]=='resources' and rel not in PUBLIC_RESOURCES:continue
        if path.name.startswith('.') and path.name not in {'.htaccess','.user.ini','.gitignore','.gitattributes'}:continue
        data=path.read_bytes()
        if re.search(rb'-----BEGIN (?:RSA |EC |OPENSSH |ENCRYPTED )?PRIVATE KEY-----|gh[pousr]_[A-Za-z0-9]{20,}|github_pat_[A-Za-z0-9_]{30,}',data):raise ValueError('Credential signature in '+rel)
        for private in [b'Stage'+b'Only-',b'192.168.'+b'2.11',b'/var/www/'+b'sdocrm_usr',b'sdocrm_public_demo_'+b'20261108']:
            if private in data:raise ValueError('Deployment/test secret marker in '+rel)
        if re.search(rb'\$2[aby]\$\d\d\$[./A-Za-z0-9]{40,}',data):raise ValueError('Password hash in '+rel)
        result[rel]=data
    return result

def hosting(rel):
    if rel in {'.gitignore','.gitattributes','CHANGELOG.md'} or rel.split('/')[0] in {'tests','screenshots','.github'}:return False
    if rel.startswith('deploy/'):return rel=='deploy/attribution-prepend.php.example'
    if rel.startswith('docs/'):
        return rel in {'docs/INSTALL.md','docs/OPERATIONS.md','docs/ATTRIBUTION.md','docs/DEMO.md','docs/ROADMAP.md','docs/RELEASE-0.2.0.md','docs/RELEASE.md','docs/HOSTING-README.md','docs/nginx-location.conf.example','docs/apache.conf.example'}
    return not (rel.startswith('bin/') and rel not in {'bin/install.php','bin/migrate.php','bin/check.php','bin/seed-demo.php'})

def build(root,output,php='php'):
    files=collect(root);version=(root/'VERSION').read_text().strip()
    if not re.fullmatch(r'\d+\.\d+\.\d+',version):raise ValueError('Use a stable semantic release version')
    signed=json.loads(files['resources/attribution.json'])['protected_files']
    for name,digest in signed.items():
        if name not in files or hashlib.sha256(files[name]).hexdigest()!=digest or not hosting(name):raise ValueError('Signed file missing/changed/outside hosting: '+name)
    subprocess.run([php,'-r','require $argv[1]; SdoAttribution::verify(); echo "RSA attribution verified\\n";',str(root/'includes/attribution.php')],check=True)
    output.mkdir(parents=True,exist_ok=True);archives=[]
    for variant in ['source','hosting']:
        chosen={n:b for n,b in files.items() if variant=='source' or hosting(n)}
        if variant=='hosting':
            readme=files['docs/HOSTING-README.md'].decode('utf-8').replace('(../INSTALL.html)','(INSTALL.html)')
            for document in ['INSTALL.md','OPERATIONS.md','ATTRIBUTION.md']:readme=readme.replace('('+document+')','(docs/'+document+')')
            chosen['README.md']=readme.encode('utf-8')
        manifest={'product':'SDOCRM','version':version,'variant':variant,'layout':'domain-root','files':[{'path':n,'bytes':len(b),'sha256':hashlib.sha256(b).hexdigest()} for n,b in chosen.items()]}
        chosen['RELEASE-MANIFEST.json']=(json.dumps(manifest,ensure_ascii=False,indent=2)+'\n').encode()
        archive=output/f'SDOCRM-{version}-{variant}.zip'
        with zipfile.ZipFile(archive,'w',zipfile.ZIP_DEFLATED,compresslevel=9) as z:
            for name,data in sorted(chosen.items()):
                info=zipfile.ZipInfo(name,(1980,1,1,0,0,0));info.create_system=3;info.external_attr=(stat.S_IFREG|0o644)<<16;z.writestr(info,data,compress_type=zipfile.ZIP_DEFLATED,compresslevel=9)
            assert z.testzip() is None
        archives.append({'file':archive.name,'sha256':hashlib.sha256(archive.read_bytes()).hexdigest(),'bytes':archive.stat().st_size,'files':len(chosen)})
    checksums=''.join(x['sha256']+'  '+x['file']+'\n' for x in archives)
    (output/f'SDOCRM-{version}-SHA256SUMS.txt').write_text(checksums)
    (output/f'SDOCRM-{version}-release.json').write_text(json.dumps({'version':version,'archives':archives},ensure_ascii=False,indent=2)+'\n',encoding='utf-8')
    return archives

if __name__=='__main__':
    parser=argparse.ArgumentParser();parser.add_argument('--output',type=Path,default=ROOT/'dist');parser.add_argument('--php',default='php');args=parser.parse_args()
    for archive in build(ROOT,args.output,args.php):print(json.dumps(archive,ensure_ascii=False))
