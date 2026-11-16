#!/usr/bin/env python3
"""Documentation contracts; does not claim end-to-end application coverage."""
import base64,hashlib,json,re,subprocess,sys,xml.etree.ElementTree as ET
from pathlib import Path
from urllib.parse import unquote,urlsplit
ROOT=Path(__file__).resolve().parents[1];errors=[];checks=0

def check(ok,message):
 global checks
 checks+=1
 if not ok:errors.append(message)
def target(source,url):
 url=html_unescape(url);parts=urlsplit(url)
 if parts.scheme or url.startswith('//'):return
 path=unquote(parts.path);resolved=(source.parent/path).resolve() if path else source
 check(resolved==ROOT or ROOT in resolved.parents,'Path outside repository: '+str(source)+' '+url)
 check(resolved.exists(),'Missing link: '+str(source.relative_to(ROOT))+' '+url)
 if parts.fragment and resolved.is_file() and resolved.suffix=='.md':
  text=resolved.read_text(encoding='utf-8-sig');ids=set(re.findall(r'(?:id|name)="([^"]+)"',text))
  for heading in re.findall(r'^#{1,6}\s+(.+)$',text,re.M):ids.add(re.sub(r'[^\w\s-]','',heading.lower()).strip().replace(' ','-'))
  check(unquote(parts.fragment) in ids,'Missing anchor: '+url)
def html_unescape(text):
 import html
 return html.unescape(text)
for source in sorted(ROOT.rglob('*.md')):
 if '.git' in source.parts:continue
 text=source.read_text(encoding='utf-8-sig')
 for url in re.findall(r'\[[^\]]*\]\(([^)]+)\)',text)+re.findall(r'(?:href|src)="([^"]+)"',text):target(source,url)
 for srcset in re.findall(r'srcset="([^"]+)"',text):
  for candidate in srcset.split(','):target(source,candidate.strip().split()[0])
 check(text.count('<picture>')==text.count('</picture>'),'Unbalanced picture '+str(source))
 check(not re.search(r'(?:[A-Z]:[\\/](?:Users|Temp)|plugin://)',text),'Local/private URI: '+str(source))
 check(text.count('<details>')==text.count('</details>'),'Unbalanced details '+str(source))
 for detail in re.findall(r'<details>(.*?)</details>',text,re.S):check(detail.count('<summary>')==detail.count('</summary>')==1,'Bad summary '+str(source))
 for tag in re.findall(r'<table\b[^>]*>',text):check('width="100%"' in tag,'Table width '+str(source))
for path in sorted((ROOT/'docs/assets').rglob('*.svg')):
 doc=ET.fromstring(path.read_bytes());check('viewBox' in doc.attrib,'SVG viewBox '+str(path));ids=[]
 for node in doc.iter():
  check(node.tag.split('}')[-1] not in {'script','foreignObject'},'Executable SVG '+str(path))
  if 'id' in node.attrib:ids.append(node.attrib['id'])
  for key,val in node.attrib.items():
   if key.split('}')[-1]=='href':
    allowed = val.startswith('#')
    if path.name in {'technologies.svg','technologies-mobile.svg'} and path.parent == ROOT/'docs/assets' and node.tag.split('}')[-1]=='image' and val.startswith('data:image/svg+xml;base64,'):
     embedded = base64.b64decode(val.split(',',1)[1], validate=True)
     allowed = any(embedded == logo.read_bytes() for logo in (ROOT/'docs/assets/technology-logos').glob('*.svg'))
    check(allowed,'External SVG reference '+str(path))
 check(len(ids)==len(set(ids)),'SVG duplicate IDs '+str(path))
 if path.parent.name=='mobile':
  check(float(doc.attrib['viewBox'].split()[2])<=390,'Mobile SVG too wide '+str(path))
  def text_sizes(node,inherited=16):
   size=float(node.attrib.get('font-size',inherited))
   if node.tag.split('}')[-1]=='text':check(size>=20,'Small mobile SVG text '+str(path))
   for child in node:text_sizes(child,size)
  text_sizes(doc)
manifest=json.loads((ROOT/'screenshots/0.2.0/manifest.json').read_text())
for row in manifest['images']:
 data=(ROOT/'screenshots/0.2.0'/row['file']).read_bytes();check(hashlib.sha256(data).hexdigest()==row['sha256'],'Screenshot hash '+row['file'])
 import struct
 offset=2;dimensions=None
 while offset<len(data):
  if data[offset]!=255:offset+=1;continue
  marker=data[offset+1];offset+=2
  if marker in (0xD8,0xD9):continue
  length=struct.unpack('>H',data[offset:offset+2])[0]
  if marker in (0xC0,0xC1,0xC2):
   h,w=struct.unpack('>HH',data[offset+3:offset+7]);dimensions=(w,h);break
  offset+=length
 check(data[:2]==bytes([255,216]) and dimensions==(row['width'],row['height']),'Screenshot dimensions '+row['file'])
metadata=json.loads((ROOT/'resources/attribution.json').read_text())
for rel,digest in metadata['protected_files'].items():check(hashlib.sha256((ROOT/rel).read_bytes()).hexdigest()==digest,'Signed runtime changed '+rel)
check((ROOT/'VERSION').read_text().strip()=='0.2.0','Version changed during documentation work')
if errors:
 print('\n'.join(errors));raise SystemExit(1)
print(f'Documentation contracts: {checks} checks passed (links, anchors, SVG, screenshots, signed bytes).')
