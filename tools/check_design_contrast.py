"""Check semantic solid-color contrast pairs in the active LokasiQ design system."""
from pathlib import Path
import re,json,sys
ROOT=Path(__file__).resolve().parents[1]
s=(ROOT/'docs/design-system.md').read_text()
tokens={name:(light,dark) for name,light,dark in re.findall(r'^\| `([^`]+)` \| `(#[\da-fA-F]{6})` \| `(#[\da-fA-F]{6})` \|',s,re.M) if '.' in name}
statuses=re.findall(r'^\| `(success|warning|danger|info|neutral)` \| `(#[\da-fA-F]{6})` \| `(#[\da-fA-F]{6})` \| `(#[\da-fA-F]{6})` \| `(#[\da-fA-F]{6})` \|',s,re.M)
def luminance(h):
    vals=[int(h[i:i+2],16)/255 for i in (1,3,5)]
    vals=[v/12.92 if v<=.04045 else ((v+.055)/1.055)**2.4 for v in vals]
    return sum(v*w for v,w in zip(vals,(.2126,.7152,.0722)))
def contrast(a,b):
    a,b=sorted((luminance(a),luminance(b)),reverse=True)
    return (a+.05)/(b+.05)
checks=[]
def add(theme,pair,a,b,minimum=4.5):
    v=contrast(a,b);checks.append(dict(theme=theme,pair=pair,foreground=a,background=b,ratio=round(v,3),minimum=minimum,passed=v>=minimum))
for i,theme in enumerate(('light','dark')):
    for fg in ('text.primary','text.secondary','text.muted'):
        for bg in ('bg.canvas','bg.surface','bg.subtle','bg.raised','bg.hover','bg.selected'):
            add(theme,f'{fg} / {bg}',tokens[fg][i],tokens[bg][i])
    for fg,bg,threshold in [('text.link','bg.surface',4.5),('border.control','bg.surface',3),('focus.ring','bg.canvas',3),('sidebar.fg','sidebar.bg',4.5),('sidebar.muted','sidebar.bg',4.5),('sidebar.fg','sidebar.hover',4.5),('sidebar.active.fg','sidebar.active.bg',4.5)]:
        add(theme,f'{fg} / {bg}',tokens[fg][i],tokens[bg][i],threshold)
    for kind in ('primary','danger'):
        for state in ('bg','hover','pressed'):
            add(theme,f'action.{kind}.fg / action.{kind}.{state}',tokens[f'action.{kind}.fg'][i],tokens[f'action.{kind}.{state}'][i])
    for name,lf,lb,df,db in statuses:
        add(theme,f'status.{name}',(lf,df)[i],(lb,db)[i])
add('shared','espresso / caramel','#231815','#A67C52')
out=ROOT/'design/figma-lokasiq/contrast-audit.json';out.parent.mkdir(parents=True,exist_ok=True)
report=dict(total=len(checks),passed=sum(c['passed'] for c in checks),checks=checks)
out.write_text(json.dumps(report,indent=2)+'\n')
print(json.dumps({k:v for k,v in report.items() if k!='checks'}))
for c in checks:
    if not c['passed']:print(json.dumps(c))
sys.exit(0 if all(c['passed'] for c in checks) else 1)
