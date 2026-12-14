from pathlib import Path
from fontTools.ttLib import TTFont
import json
ROOT=Path(__file__).resolve().parent
DATA=json.loads((ROOT/'design-data.json').read_text())
fonts={('Poppins',400):TTFont(ROOT/'fonts/Poppins-Regular.ttf'),('Poppins',500):TTFont(ROOT/'fonts/Poppins-Medium.ttf'),('Poppins',600):TTFont(ROOT/'fonts/Poppins-SemiBold.ttf'),('Playfair Display',600):TTFont(ROOT/'fonts/PlayfairDisplay.ttf')}
def measure(s,family,size,weight,tracking=0):
 f=fonts[(family,weight)];cmap=f.getBestCmap();metrics=f['hmtx'].metrics;units=f['head'].unitsPerEm
 return sum(metrics[cmap.get(ord(c),'.notdef')][0] for c in s)*size/units+max(0,len(s)-1)*tracking
issues=[];ids={f['id'] for f in DATA['frames']}
for f in DATA['frames']:
 for n in f['nodes']:
  if n.get('target') and n['target'] not in ids:issues.append(dict(frame=f['id'],issue='broken link',node=n))
  if n['type']=='text':
   width=max(measure(s,n['font'],n['size'],n['weight'],n.get('tracking',0)) for s in n['text'].split('\n'))
   if width>n['w']+2:issues.append(dict(frame=f['id'],issue='text width',text=n['text'],width=round(width,1),available=n['w']))
  if n['x']<0 or n['y']<0 or n['x']+n['w']>f['w']+1 or n['y']+n['h']>f['h']+1:issues.append(dict(frame=f['id'],issue='outside frame',name=n.get('name'),bounds=[n['x'],n['y'],n['w'],n['h']]))
print(json.dumps(issues,indent=2,ensure_ascii=False))
(ROOT/'layout-audit.json').write_text(json.dumps({'frames':len(DATA['frames']),'issues':issues},indent=2,ensure_ascii=False))
