/* Shared hero motion: Canvas 2D fallback, particle strip and typewriter. */
(() => {
  'use strict';
  const hero = document.querySelector('.pz-hero-reference');
  if (!hero) return;
  const space = hero.querySelector('[data-pz-hero-space]');
  const field = hero.querySelector('[data-pz-hero-particles]');
  const word = hero.querySelector('[data-pz-hero-words]');
  if (!word || !space || !field) return;
  const cursor = word.querySelector('.pz-hero-cursor');
  const words = word.dataset.pzHeroWords.split('|').filter(Boolean);
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const surfaces = [space, field].map(canvas => {
    let ctx = null;
    try { ctx = canvas.getContext('2d'); } catch (_) {}
    return {canvas, ctx, w:0, h:0};
  });
  const random = (n, seed) => { const x = Math.sin(n * 127.1 + seed * 311.7) * 43758.5453; return x - Math.floor(x); };
  const stars = Array.from({length:170}, (_,i) => ({x:random(i,1),y:random(i,2),phase:random(i,3)*6.28,r:.6+random(i,4)*1.6}));
  const dots = Array.from({length:60}, (_,i) => ({x:random(i,5),y:random(i,6),phase:random(i,7)*6.28}));
  // Icosahedron edge list, projected to the canvas with depth and rotation.
  const g = (1+Math.sqrt(5))/2;
  const vertices = [[-1,g,0],[1,g,0],[-1,-g,0],[1,-g,0],[0,-1,g],[0,1,g],[0,-1,-g],[0,1,-g],[g,0,-1],[g,0,1],[-g,0,-1],[-g,0,1]];
  const edges = [];
  vertices.forEach((a,i)=>vertices.forEach((b,j)=>{ if(j>i && Math.abs(Math.hypot(a[0]-b[0],a[1]-b[1],a[2]-b[2])-2)<.01) edges.push([i,j]); }));
  let visible=true, frame=0, last=0, elapsed=0, pointerX=0, pointerY=0, px=0, py=0;
  function resize(){
    surfaces.forEach(s=>{
      if(!s.ctx) return;
      const r=s.canvas.getBoundingClientRect(), dpr=Math.min(1.25,window.devicePixelRatio||1);
      s.w=r.width; s.h=r.height;
      s.canvas.width=Math.max(1,Math.round(s.w*dpr)); s.canvas.height=Math.max(1,Math.round(s.h*dpr));
      s.ctx.setTransform(dpr,0,0,dpr,0,0);
    });
    draw(elapsed);
  }
  function point(ctx,x,y,r,color){ctx.fillStyle=color;ctx.beginPath();ctx.arc(x,y,r,0,Math.PI*2);ctx.fill();}
  function draw(ms){
    const t=ms/1000;
    const a=surfaces[0], b=surfaces[1];
    px+=(pointerX-px)*.08; py+=(pointerY-py)*.08;
    if(a.ctx && a.w && a.h && !hero.classList.contains('pz-three-ready')){
      const {ctx,w,h}=a; ctx.clearRect(0,0,w,h);
      stars.slice(0,w<400?45:85).forEach((p,i)=>{
        const x=p.x*w+Math.sin(t*.21+p.phase)*15+px*12, y=p.y*h+Math.cos(t*.18+p.phase)*18+py*9;
        point(ctx,x,y,p.r,i%5===0?'#fb923c70':'#c3b5f850');
      });
      const angle=t*.14+px*.13, tilt=.36+py*.1, radius=Math.min(w*.43,h*.51,235);
      const ca=Math.cos(angle), sa=Math.sin(angle), cb=Math.cos(tilt), sb=Math.sin(tilt);
      const projected=vertices.map(([x,y,z])=>{
        const xx=x*ca+z*sa, zz=-x*sa+z*ca, yy=y*cb-zz*sb, depth=y*sb+zz*cb, factor=4/(5-depth);
        return [w*.5+xx*radius*.67*factor,h*.47+yy*radius*.67*factor,depth];
      });
      // The graphic lives in its own right-hand region, away from the copy.
      const orbit = radius * 1.08;
      ctx.lineWidth=.8;
      ctx.strokeStyle='#a99aff35';
      ctx.beginPath();ctx.ellipse(w*.5,h*.47,orbit,orbit*.30,-.35+px*.06,0,Math.PI*2);ctx.stroke();
      ctx.strokeStyle='#65b7ff25';
      ctx.beginPath();ctx.ellipse(w*.5,h*.47,orbit,orbit*.48,.55+py*.04,0,Math.PI*2);ctx.stroke();
      ctx.lineWidth=1.3;
      edges.forEach(([i,j])=>{const p=projected[i],q=projected[j];ctx.strokeStyle=(p[2]+q[2])>0?'#ffab77b3':'#a99aff50';ctx.beginPath();ctx.moveTo(p[0],p[1]);ctx.lineTo(q[0],q[1]);ctx.stroke();});
      projected.forEach(p=>point(ctx,p[0],p[1],p[2]>0?2:1.2,p[2]>0?'#ffd1ab':'#a99aff90'));
    }
    if(b.ctx && b.w && b.h){
      const {ctx,w,h}=b; ctx.clearRect(0,0,w,h);
      const positions=dots.slice(0,w<600?30:60).map(p=>[p.x*w+Math.sin(t*.37+p.phase)*12,p.y*h+Math.cos(t*.28+p.phase)*8]);
      ctx.lineWidth=.6;ctx.strokeStyle='#cbd5e133';
      positions.forEach((p,i)=>{point(ctx,p[0],p[1],1.1,'#e2e8f098');for(let j=i+1;j<positions.length;j++){const q=positions[j],dx=p[0]-q[0],dy=p[1]-q[1];if(dx*dx+dy*dy<1600){ctx.beginPath();ctx.moveTo(p[0],p[1]);ctx.lineTo(q[0],q[1]);ctx.stroke();}}});
    }
  }
  const node=document.createTextNode(words[0]||'in sync.');
  word.replaceChildren(node,...(cursor?[cursor]:[]));
  let index=0, length=words[0]?.length||0, deleting=true, next=1800;
  function type(){
    if(elapsed<next || !words.length)return;
    const value=words[index];
    if(deleting){length=Math.max(0,length-1);next=elapsed+38;if(!length){index=(index+1)%words.length;deleting=false;next=elapsed+180;}}
    else{length=Math.min(value.length,length+1);next=elapsed+77;if(length===value.length){deleting=true;next=elapsed+1700;}}
    node.nodeValue=words[index].slice(0,length);
  }
  const paused=()=>motion.matches||document.hidden||!visible||document.documentElement.classList.contains('pz-motion-paused')||document.body.classList.contains('pz-motion-paused');
  function tick(now){
    frame=0;if(paused()){last=0;return;}
    if(!last)last=now-34;
    if(now-last>=33){elapsed+=Math.min(now-last,67);last=now;draw(elapsed);type();hero.dispatchEvent(new CustomEvent('pz:hero-frame',{detail:{time:elapsed/1000,x:px,y:py}}));}
    frame=requestAnimationFrame(tick);
  }
  function sync(){if(paused()){cancelAnimationFrame(frame);frame=0;last=0;if(motion.matches){node.nodeValue=words[0];index=0;length=words[0].length;deleting=true;next=elapsed+1800;}}else if(!frame){frame=requestAnimationFrame(tick);}}
  hero.addEventListener('pointermove',e=>{if(e.pointerType!=='mouse')return;pointerX=e.clientX/Math.max(1,innerWidth)*2-1;pointerY=e.clientY/Math.max(1,innerHeight)*2-1;},{passive:true});
  hero.addEventListener('pointerleave',()=>{pointerX=pointerY=0;},{passive:true});
  if('ResizeObserver' in window)new ResizeObserver(resize).observe(hero);else window.addEventListener('resize',resize,{passive:true});
  if('IntersectionObserver' in window)new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;sync();}).observe(hero);
  const observer=new MutationObserver(sync);observer.observe(document.documentElement,{attributes:true,attributeFilter:['class']});observer.observe(document.body,{attributes:true,attributeFilter:['class']});
  motion.addEventListener('change',sync);
  document.addEventListener('visibilitychange',sync);
  resize();sync();
})();
