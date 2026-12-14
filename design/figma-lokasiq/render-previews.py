"""Render preview-only SVGs with font outlines so raster previews never use fallback fonts."""
from pathlib import Path
from fontTools.ttLib import TTFont
from fontTools.varLib.instancer import instantiateVariableFont
from fontTools.pens.svgPathPen import SVGPathPen
import xml.etree.ElementTree as ET
ROOT=Path(__file__).resolve().parent
OUT=Path('/private/tmp/lokasiq-outlined');OUT.mkdir(exist_ok=True)
fonts={('Poppins',400):TTFont(ROOT/'fonts/Poppins-Regular.ttf'),('Poppins',500):TTFont(ROOT/'fonts/Poppins-Medium.ttf'),('Poppins',600):TTFont(ROOT/'fonts/Poppins-SemiBold.ttf'),('Playfair Display',600):instantiateVariableFont(TTFont(ROOT/'fonts/PlayfairDisplay.ttf'),{'wght':600},inplace=False)}
fallback=TTFont('/System/Library/Fonts/Supplemental/Arial Unicode.ttf')
ns='http://www.w3.org/2000/svg';ET.register_namespace('',ns)
for src in (ROOT/'screens').glob('*.svg'):
 tree=ET.parse(src);root=tree.getroot();defs=ET.Element('{'+ns+'}defs');glyph_cache=set()
 for parent in list(root.iter()):
  for n in list(parent):
   if n.tag!='{'+ns+'}text':continue
   family=n.get('font-family','Poppins');weight=int(n.get('font-weight','400'));font=fonts[(family,weight)];glyphs=font.getGlyphSet();cmap=font.getBestCmap();upem=font['head'].unitsPerEm;size=float(n.get('font-size','14'));scale=size/upem;tracking=float(n.get('letter-spacing','0'));x=float(n.get('x','0'));y=float(n.get('y','0'));anchor=n.get('text-anchor','start');group=ET.Element('{'+ns+'}g',{'fill':n.get('fill','#231815')})
   rows=list(n) or [n]
   for row in rows:
    content=''.join(row.itertext());x=float(row.get('x',x));y+=float(row.get('dy','0'));width=sum(font['hmtx'].metrics[cmap.get(ord(c),'.notdef')][0] for c in content)*scale+max(0,len(content)-1)*tracking
    pen_x=x-(width/2 if anchor=='middle' else width if anchor=='end' else 0)
    for c in content:
     glyphfont=font if ord(c) in cmap else fallback;glyphmap=glyphfont.getBestCmap();name=glyphmap.get(ord(c),'.notdef');actual_scale=size/glyphfont['head'].unitsPerEm;gid=('Fallback' if glyphfont is fallback else family.replace(' ','')+str(weight))+'_'+str(glyphfont.getGlyphID(name))
     if gid not in glyph_cache:
      actualglyphs=glyphfont.getGlyphSet();pen=SVGPathPen(actualglyphs);actualglyphs[name].draw(pen);ET.SubElement(defs,'{'+ns+'}path',{'id':gid,'d':pen.getCommands()});glyph_cache.add(gid)
     ET.SubElement(group,'{'+ns+'}use',{'href':'#'+gid,'transform':f'translate({pen_x:.4f},{y:.4f}) scale({actual_scale:.6f},-{actual_scale:.6f})'})
     pen_x+=glyphfont['hmtx'].metrics[name][0]*actual_scale+tracking
   parent.insert(list(parent).index(n),group);parent.remove(n)
 root.insert(0,defs);root.attrib.pop('style',None);tree.write(OUT/src.name,encoding='utf-8',xml_declaration=True)
print('Outlined preview-only sources:',len(list(OUT.glob('*.svg'))))
