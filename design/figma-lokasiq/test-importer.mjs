import vm from 'node:vm';
import fs from 'node:fs';
import path from 'node:path';
import {fileURLToPath} from 'node:url';
const root=path.dirname(fileURLToPath(import.meta.url));
const source=fs.readFileSync(path.join(root,'figma-plugin/code.js'),'utf8');
const data=JSON.parse(fs.readFileSync(path.join(root,'design-data.json'),'utf8'));
let seq=0,all=[],closed='',notifications=[],paintStyles=[],textStyles=[],fontLoads=[];
class Node {
 constructor(type){this.id=String(++seq);this.type=type;this.children=[];this.width=1;this.height=1;all.push(this);}
 appendChild(n){if(n.parent)n.parent.children=n.parent.children.filter(c=>c!==n);n.parent=this;this.children.push(n);}
 resize(w,h){if(!(w>0&&h>0))throw Error('Non-positive node dimensions');this.width=w;this.height=h;}
 resizeWithoutConstraints(w,h){this.resize(w,h);}
 setPluginData(k,v){this[k]=v;}
 findOne(fn){for(const n of this.children){if(fn(n))return n;const hit=n.findOne(fn);if(hit)return hit;}return null;}
 clone(){const copy=new Node(this.type);for(const [k,v] of Object.entries(this)){if(!['id','children','parent'].includes(k))copy[k]=v;}for(const c of this.children)copy.appendChild(c.clone());return copy;}
 rescale(scale){if(!(scale>0))throw Error('Invalid scale');this.width*=scale;this.height*=scale;}
 createInstance(){const clone=new Node('INSTANCE');const child=new Node('TEXT');Object.assign(child,{characters:'',fontName:this.findOne(n=>n.type==='TEXT').fontName});clone.appendChild(child);return clone;}
 async setReactionsAsync(reactions){for(const r of reactions){if(r.trigger.type!=='ON_CLICK'||!r.actions.length)throw Error('Invalid reaction');for(const a of r.actions){const dst=all.find(n=>n.id===a.destinationId);if(!dst||dst.type!=='FRAME')throw Error('Missing frame destination');const page=n=>{while(n&&n.type!=='PAGE')n=n.parent;return n;};if(page(this)!==page(dst))throw Error('Cross-page prototype link');}}this.reactions=reactions;}
}
const document=new Node('DOCUMENT');let current=new Node('PAGE');document.appendChild(current);
const create=type=>{const n=new Node(type);current.appendChild(n);return n;};
const figma={root:document,currentPage:current,listAvailableFontsAsync:async()=>[['Poppins','Regular'],['Poppins','Medium'],['Poppins','SemiBold'],['Playfair Display','SemiBold'],['Playfair Display','Bold']].map(([family,style])=>({fontName:{family,style}})),loadFontAsync:async font=>fontLoads.push(font),createPage:()=>{const n=new Node('PAGE');document.appendChild(n);return n;},setCurrentPageAsync:async p=>{current=p;figma.currentPage=p;},createPaintStyle:()=>{const n={};paintStyles.push(n);return n;},createTextStyle:()=>{const n={};textStyles.push(n);return n;},createText:()=>create('TEXT'),createComponent:()=>create('COMPONENT'),createFrame:()=>create('FRAME'),createSection:()=>create('SECTION'),createRectangle:()=>create('RECTANGLE'),createNodeFromSvg:svg=>{if(!svg.startsWith('<svg'))throw Error('Invalid SVG');return create('FRAME');},notify:(s)=>notifications.push(s),closePlugin:s=>closed=s,viewport:{scrollAndZoomIntoView:()=>{}}};
await vm.runInNewContext(source,{figma,console,Promise});
if(notifications.length)throw Error(notifications.join('\n'));
const screens=all.filter(n=>n['lokasiq-screen-id']);if(screens.length!==data.frames.length)throw Error('Screen count mismatch');
const labels=all.filter(n=>n.type==='TEXT');if(!labels.length)throw Error('No editable text');
const result={importerValidation:'Executed against a structural Figma API mock; not a live Figma test',frames:screens.length,editableTextNodes:labels.length,componentMasters:all.filter(n=>n.type==='COMPONENT').length,componentInstances:all.filter(n=>n.type==='INSTANCE').length,prototypeLinks:all.filter(n=>n.reactions).length,paintStyles:paintStyles.length,textStyles:textStyles.length,fontFacesLoaded:fontLoads.length,completionMessage:closed};
// Missing fonts must stop before adding pages or content.
const before=all.length;figma.listAvailableFontsAsync=async()=>[];closed='';await vm.runInNewContext(source,{figma,console,Promise});if(all.length!==before)throw Error('Missing-font error left partial pages');result.missingFontGuard='passed before document mutation';
fs.writeFileSync(path.join(root,'importer-audit.json'),JSON.stringify(result,null,2));console.log(JSON.stringify(result));
