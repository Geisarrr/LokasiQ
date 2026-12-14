/* LokasiQ design importer. Runs only inside Figma Design. No network or credentials. */
(async function () {
  const rgba = h => ({r:parseInt(h.slice(1,3),16)/255,g:parseInt(h.slice(3,5),16)/255,b:parseInt(h.slice(5,7),16)/255});
  const paint = (h,opacity=1) => ({type:'SOLID',color:rgba(h),opacity});
  const frameIndex={},links=[],components={},textStyles={};
  let importedPages=[];
  try {
    // Load every required face before creating anything; never silently replace brand fonts.
    const available=await figma.listAvailableFontsAsync();
    const fonts={};
    for(const [family,weights] of [['Poppins',[400,500,600]],['Playfair Display',[600,700]]]){
      for(const weight of weights){
        const wanted={400:'regular',500:'medium',600:'semibold',700:'bold'}[weight];
        const hit=available.find(f=>f.fontName.family===family&&f.fontName.style.toLowerCase().replace(/\s/g,'')===wanted);
        if(!hit)throw new Error('Font '+family+' '+wanted+' belum tersedia. Instal font dalam folder fonts, lalu buka ulang Figma dan jalankan plugin lagi.');
        fonts[family+'/'+weight]=hit.fontName;
      }
    }
    await Promise.all(Object.values(fonts).map(f=>figma.loadFontAsync(f)));
    const rootPage=figma.createPage();rootPage.name='00 · LokasiQ / Fondasi';importedPages.push(rootPage);
    await figma.setCurrentPageAsync(rootPage);
    // Local paint styles retain the semantic naming from the design system.
    for(const [theme,palette] of [['Light',DESIGN.palette],['Dark',DESIGN.darkPalette]]){
      for(const [name,hex] of Object.entries(palette)){
        const style=figma.createPaintStyle();style.name='LokasiQ/'+theme+'/'+name;style.paints=[paint(hex)];
      }
    }
    for(const [name,family,size,weight,lineHeight] of [['Page title','Playfair Display',34,600,44],['Section title','Playfair Display',24,600,32],['Body','Poppins',14,400,22],['Body large','Poppins',16,400,26],['Label','Poppins',12,500,20],['Caption','Poppins',12,400,18],['Metric','Poppins',29,600,38]]){
      const style=figma.createTextStyle();style.name='LokasiQ/'+name;style.fontName=fonts[family+'/'+weight];style.fontSize=size;style.lineHeight={unit:'PIXELS',value:lineHeight};textStyles[name]=style;
    }
    function addText(data,parent){
      const n=figma.createText();n.name=data.name||data.text;n.fontName=fonts[data.font+'/'+data.weight]||fonts['Poppins/400'];n.fontSize=data.size;n.lineHeight={unit:'PIXELS',value:data.size*(data.font==='Playfair Display'?1.35:1.6)};n.fills=[paint(data.color)];n.characters=data.text;n.resize(Math.max(1,data.w),Math.max(1,data.h||data.size*1.6));n.textAutoResize='HEIGHT';if(data.tracking)n.letterSpacing={unit:'PIXELS',value:data.tracking};parent.appendChild(n);n.x=data.x;n.y=data.y;return n;
    }
    const mainPalette=DESIGN.palette;
    function buttonColors(data,f){const t=f.theme==='dark'?DESIGN.darkPalette:mainPalette;return data.kind==='primary'?{bg:f.theme==='dark'?t.beige:t.espresso,fg:f.theme==='dark'?t.espresso:t.cream}:data.kind==='inverse'?{bg:t.beige,fg:t.espresso}:data.kind==='disabled'?{bg:t.subtle,fg:t.muted,border:t.line}:data.kind==='danger'?{bg:t.danger,fg:f.theme==='dark'?t.espresso:t.cream}:{bg:t.surface,fg:t.ink,border:t.control};}
    function badgeColors(data,f){const t=f.theme==='dark'?DESIGN.darkPalette:mainPalette;return data.tone==='brand'?{bg:t.accent,fg:t.espresso}:data.tone==='neutral'?{bg:t.subtle,fg:t.secondary}:{bg:t[data.tone+'Bg'],fg:t[data.tone]};}
    function control(data,f){
      const isButton=data.type==='button',colors=isButton?buttonColors(data,f):badgeColors(data,f);
      const key=data.type+'/'+(data.kind||data.tone)+'/'+f.theme+(f.role==='publik'?'/public':'');
      if(!components[key]){
        const master=figma.createComponent();rootPage.appendChild(master);master.name='LokasiQ/'+(isButton?'Button':'Badge')+'/'+(data.kind||data.tone)+'/'+f.theme;
        master.resize(isButton?210:200,isButton?44:26);master.layoutMode='HORIZONTAL';master.primaryAxisSizingMode='FIXED';master.counterAxisSizingMode='FIXED';master.primaryAxisAlignItems='CENTER';master.counterAxisAlignItems='CENTER';master.paddingLeft=10;master.paddingRight=10;master.cornerRadius=isButton?(f.role==='publik'?22:12):13;master.fills=[paint(colors.bg)];master.strokes=colors.border?[paint(colors.border)]:[];
        const text=addText({text:isButton?'Button':'Status',size:isButton?12:10,w:170,font:'Poppins',weight:500,color:colors.fg,x:0,y:0,name:'Label'},master);text.textAutoResize='WIDTH_AND_HEIGHT';master.x=(Object.keys(components).length%5)*260;master.y=1750+Math.floor(Object.keys(components).length/5)*100;
        master.description='Komponen lokal LokasiQ; label dan lebar dapat dioverride. Tinggi '+(isButton?'44':'26')+'px.';components[key]=master;
      }
      const instance=components[key].createInstance();instance.resize(data.w,data.h);instance.findOne(n=>n.type==='TEXT').characters=data.label;instance.name=data.name;return instance;
    }
    const prototypePage=figma.createPage();prototypePage.name='01 · LokasiQ / UI & Prototype';importedPages.push(prototypePage);
    await figma.setCurrentPageAsync(prototypePage);
    const sections={};
    for(const [index,key,name] of [[0,'pelanggan','01 · Pelanggan'],[1,'admin','02 · Admin'],[2,'mitra','03 · Mitra'],[3,'publik','04 · Publik & akun'],[4,'varian','05 · Mobile, Dark & State']]){
      const section=figma.createSection();section.name=name;section.x=index*4900;section.y=0;section.resizeWithoutConstraints(4700,14000);sections[key]=section;
    }
    const layoutCounts={};
    for(const screen of DESIGN.frames){
      const variant=/^(S|D0|MB|P03[B-C]|P06C|M04[C-P]|A03[C-I])/.test(screen.id);const page=screen.role==='fondasi'?rootPage:prototypePage;
      const section=screen.role==='fondasi'?null:sections[variant?'varian':screen.role];
      await figma.setCurrentPageAsync(page);
      const f=figma.createFrame();f.name=screen.id+' / '+screen.title+' / '+screen.theme;f.resize(screen.w,screen.h);f.clipsContent=true;f.fills=[];if(section)section.appendChild(f);else page.appendChild(f);
      const groupKey=section?section.id:page.id;const state=layoutCounts[groupKey]||(layoutCounts[groupKey]={count:0,y:0,maxHeight:0});const idx=state.count++;if(idx>0&&idx%3===0){state.y+=state.maxHeight+140;state.maxHeight=0;}f.x=(idx%3)*1540;f.y=state.y;state.maxHeight=Math.max(state.maxHeight,screen.h);frameIndex[screen.id]=f;
      f.setPluginData('lokasiq-screen-id',screen.id);
      for(const data of screen.nodes){
        let n;
        if(data.type==='rect'){
          n=figma.createRectangle();n.resize(data.w,data.h);n.cornerRadius=data.r||0;n.fills=[paint(data.fill,data.opacity===undefined?1:data.opacity)];n.strokes=data.stroke?[paint(data.stroke)]:[];
        }else if(data.type==='text'){n=addText(data,f);}
        else if(data.type==='fragment'){
          n=figma.createFrame();n.resize(data.w,data.h);n.fills=[];n.clipsContent=true;
          const original=frameIndex[data.source];if(!original)throw new Error('Preview source missing: '+data.source);
          const clipped=original.clone();clipped.setPluginData('lokasiq-screen-id','');n.appendChild(clipped);
          const scale=Math.min(data.w/data.crop[2],data.h/data.crop[3]);clipped.rescale(scale);clipped.x=-data.crop[0]*scale;clipped.y=-data.crop[1]*scale;
        }else if(data.type==='icon'){
          const svg='<svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="'+(DESIGN.icons[data.icon]||DESIGN.icons.info)+'" fill="none" stroke="'+data.color+'" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/></svg>';
          n=figma.createNodeFromSvg(svg);n.resize(data.w,data.h);
        }else if(data.type==='button'||data.type==='badge'){n=control(data,screen);}
        else if(data.type==='hotspot'){n=figma.createRectangle();n.resize(data.w,data.h);n.fills=[paint('#FFFFFF',0)];n.strokes=[];}
        if(!n)continue;
        f.appendChild(n);n.x=data.x;n.y=data.y;n.name=data.name||data.type;
        if(data.target)links.push({node:n,target:data.target});
      }
    }
    for(const section of Object.values(sections)){const state=layoutCounts[section.id];if(state)section.resizeWithoutConstraints(4700,state.y+state.maxHeight+120);}
    for(const link of links){const destination=frameIndex[link.target];if(destination&&typeof link.node.setReactionsAsync==='function')await link.node.setReactionsAsync([{trigger:{type:'ON_CLICK'},actions:[{type:'NODE',destinationId:destination.id,navigation:'NAVIGATE',transition:null,preserveScrollPosition:false}]}]);}
    await figma.setCurrentPageAsync(prototypePage);const first=frameIndex.P01;figma.currentPage.selection=[first];figma.viewport.scrollAndZoomIntoView([first]);
    figma.closePlugin('LokasiQ: '+DESIGN.frames.length+' layar, '+Object.keys(components).length+' komponen, '+links.length+' tautan prototype. Semua teks dan frame dapat diedit.');
  } catch(error){
    figma.notify('Impor belum selesai: '+error.message,{error:true,timeout:15000});
    figma.closePlugin('Impor berhenti. '+(importedPages.length?'Halaman yang sudah dibuat tetap tersedia; hindari menjalankan ulang sebelum memeriksa hasil. ':'Belum ada halaman yang dibuat. ')+error.message);
  }
})();
