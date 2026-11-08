#!/usr/bin/env python3
"""Run destructive file-tampering checks in disposable copies, never in the application."""
import argparse,hashlib,json,shutil,subprocess,tempfile
from pathlib import Path

def run(root,php):
    manifest=json.loads((root/'resources/attribution.json').read_text())
    names=list(manifest['protected_files'])+['resources/attribution.json','resources/attribution.sig','resources/attribution-public.pem']
    cases=[]
    def check(name,mutator,expected):
        with tempfile.TemporaryDirectory(prefix='sdo-attribution-') as temporary:
            copy=Path(temporary)/'app';copy.mkdir()
            for rel in names:
                target=copy/rel;target.parent.mkdir(parents=True,exist_ok=True);shutil.copyfile(root/rel,target)
            mutator(copy)
            result=subprocess.run([php,'-r','require $argv[1]; SdoAttribution::bootstrap(); echo "VERIFIED";',str(copy/'includes/attribution.php')],stdout=subprocess.PIPE,stderr=subprocess.PIPE,text=True)
            passed=result.returncode==expected and ('VERIFIED' in result.stdout if expected==0 else 'ATTRIBUTION_INTEGRITY' in result.stderr)
            cases.append({'name':name,'passed':passed,'exit_code':result.returncode})
    check('unmodified signed copy',lambda p:None,0)
    check('footer removed',lambda p:(p/'footer.php').unlink(),78)
    check('footer edited',lambda p:(p/'footer.php').write_bytes((p/'footer.php').read_bytes()+b'\n<!-- removed -->'),78)
    check('styles edited',lambda p:(p/'style.css').write_bytes((p/'style.css').read_bytes()+b'\n#wdsr-attribution{display:none}'),78)
    check('browser guard edited',lambda p:(p/'js/attribution.js').write_text('// disabled\n'),78)
    check('signature corrupted',lambda p:(p/'resources/attribution.sig').write_text('invalid'),78)
    check('public key substituted',lambda p:(p/'resources/attribution-public.pem').write_text('not a public key'),78)
    def manifest_edit(p):
        file=p/'resources/attribution.json';data=json.loads(file.read_text());data['protected_files'].pop('footer.php');file.write_text(json.dumps(data))
    check('manifest weakened',manifest_edit,78)
    def symlink(p):
        file=p/'style.css';target=p/'original-style';file.rename(target);file.symlink_to(target)
    check('protected file symlink',symlink,78)
    def hardlink(p):
        import os
        os.link(p/'footer.php',p/'duplicate-footer')
    check('protected file hardlink',hardlink,78)
    return {'passed':sum(c['passed'] for c in cases),'total':len(cases),'cases':cases}
if __name__=='__main__':
    parser=argparse.ArgumentParser();parser.add_argument('--root',type=Path,default=Path(__file__).resolve().parent.parent);parser.add_argument('--php',default='php');args=parser.parse_args();result=run(args.root,args.php);print(json.dumps(result,ensure_ascii=False,indent=2));raise SystemExit(0 if result['passed']==result['total'] else 1)
