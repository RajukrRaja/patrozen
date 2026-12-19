/* AOS extension: 15 motion families x 28 distinct amplitude/timing profiles (420 presets).
   Each visible target receives a unique sequential preset on its page; dynamic search results
   use the same animation engine with IntersectionObserver rather than stale AOS positions. */
(()=>{
 const root=document.querySelector('.patrozen-public main');if(!root)return;
 const palette=["#ff914d","#58a6ff","#ffc857","#63d8ff","#ff80b5","#a5ed76","#a99aff","#2dd4bf","#ff7a7a","#8bb7ff","#f4d35e","#d59aff","#75e2bd","#ffaf72","#7dd3fc","#f9a8d4","#bbf77d","#a5b4fc","#ffb4a2","#5eead4","#e9b8ff","#fca65e","#9bd6ff","#f9e07f","#ec8fff","#6ee7a8","#c4b5fd","#ff99a9","#93c5fd","#f2d1a0","#b4f2e1","#ffb3e6","#cbd77b","#81e4fa","#ffcc91","#a1a9fc","#f4a1a1","#82d6aa","#e0c2ff","#febf54","#71bfff","#f0abfc","#c2ef9f","#ffa8ce","#80e0dd","#fbd38d","#abbcff","#f5a76c"];
 const selectors=['[data-aos]','.pz-expanded-heading','.pz-center','.pz-quote-grid>div:first-child','.pz-tech h2','.pz-service-index>a','.pz-service-row','.pz-topic','.pz-industries>a','.pz-publication','.pz-catalog-grid>a','.pz-blog-entry','.pz-directory>article','.pz-contact-options>a','.process-list>li','.pz-prep-grid>article','.pz-demo-panel','.pz-tool-result','.pz-section-action','.section-heading','.guide-section','.pz-deliverable-list>li','.pz-technology-list>li','.final-cta','.faq-list>details','.plan-grid>article','.pz-showcase-picture','.pz-logo-tile:not([aria-hidden=true])','.intro-copy','.hero-figure','.contact-aside','.pz-service-overview>h2'];
 const nodes=[...root.querySelectorAll(selectors.join(','))].filter(el=>!el.closest('[aria-hidden="true"], [role="dialog"], .pz-marquee-track')&&!el.closest('form'));
 const targets=nodes.filter(el=>!nodes.some(other=>other!==el&&other.contains(el)));
 // Accent assignment covers both grouped and standalone content, independent of motion preferences.
 nodes.forEach((el,index)=>el.style.setProperty('--pz-item-accent',palette[index%palette.length]));
 const reduced=window.matchMedia('(prefers-reduced-motion: reduce)');
 const active=()=>!reduced.matches&&!document.body.classList.contains('pz-motion-paused')&&!document.hidden;
 const G=window.gsap,ST=window.ScrollTrigger;if(G&&ST)G.registerPlugin(ST);
 const running=new Map(),played=new WeakSet(),presets=new WeakMap();
 const frame=(transform,opacity)=>({transform,opacity});
 function makePreset(index){
  const family=index%15,variant=Math.floor(index/15)%28,d=10+variant*1.35,a=3+variant*.38,s=.91+variant*.0025;
  const n='translate3d(0,0,0) scale(1)';
  const starts=[
   'translateY('+d+'px)','translateY(-'+d+'px)','translateX('+d+'px)','translateX(-'+d+'px)',
   'translate('+d+'px,'+d+'px)','translate(-'+d+'px,'+d+'px)','translate('+d+'px,-'+d+'px)','translate(-'+d+'px,-'+d+'px)',
   'scale('+s+')','scale('+(2-s)+')','translateY('+d+'px) scale('+s+')',
   'rotate('+a+'deg) scale('+s+')','rotate(-'+a+'deg) scale('+s+')',
   'perspective(800px) rotateX('+a*2+'deg) translateY('+d+'px)',
   'perspective(800px) rotateY(-'+a*2+'deg) translateX('+d+'px)'
  ];
  const frames=[frame(starts[family],.12),frame(n,1)];
  if(family===9){frames[0].filter='blur('+(3+variant*.18)+'px)';frames[1].filter='blur(0px)';}
  if(family===8||family===10){frames.splice(1,0,{...frame('scale('+(1.012+variant*.0005)+')',.94),offset:.78});}
  const easing=['cubic-bezier(.2,.7,.2,1)','cubic-bezier(.16,1,.3,1)','cubic-bezier(.25,.65,.25,1)','cubic-bezier(.22,.8,.3,1)'][variant%4];
  return {frames,options:{duration:440+variant*9+(family%3)*23,easing,fill:'none'}};
 }
 function reveal(el){
  if(played.has(el)||el.hidden||!el.getClientRects().length)return;
  played.add(el);if(!active()||(!G&&typeof el.animate!=='function'))return;
  const id=presets.get(el),preset=makePreset(id);
  if(G){const from=preset.frames[0],family=id%15;const tween=G.fromTo(el,from,{transform:'none',opacity:1,filter:'none',duration:preset.options.duration/1000,ease:family===8?'elastic.out(1,.65)':family===10?'bounce.out':'power3.out',delay:(id%4)*.035,clearProps:'transform,opacity,filter',overwrite:'auto',onComplete:()=>running.delete(el)});running.set(el,{cancel(){tween.progress(1);tween.kill();}});return;}
  const animation=el.animate(preset.frames,preset.options);running.set(el,animation);
  const done=()=>running.delete(el);animation.addEventListener('finish',done,{once:true});animation.addEventListener('cancel',done,{once:true});
 }
 const observer='IntersectionObserver' in window?new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){reveal(entry.target);if(played.has(entry.target))observer.unobserve(entry.target);}}),{threshold:.06}):null;
 const offset=[...location.pathname].reduce((sum,char)=>(sum*31+char.charCodeAt(0))%420,0);
 const aosTargets=[];
 targets.forEach((el,index)=>{
  presets.set(el,(offset+index)%420);el.dataset.pzMotionPreset=String((offset+index)%420+1);
  // Avoid simultaneous legacy fade/transform rules and preserve existing visible state.
  el.removeAttribute('data-aos');el.removeAttribute('data-aos-delay');el.removeAttribute('data-aos-duration');
  if(G&&ST&&!el.closest('[data-pz-directory], [data-pz-category]')){ST.create({trigger:el,start:'top 96%',once:true,onEnter:()=>reveal(el)});return;}
  if(el.closest('[data-pz-directory], [data-pz-category]')||!window.AOS){observer?.observe(el);return;}
  el.setAttribute('data-aos','pz-custom');aosTargets.push(el);
 });
 nodes.filter(el=>!targets.includes(el)).forEach(el=>{el.removeAttribute('data-aos');el.removeAttribute('data-aos-delay');el.removeAttribute('data-aos-duration');});
 if(aosTargets.length){
  document.addEventListener('aos:in',event=>{if(presets.has(event.detail))reveal(event.detail);});
  try{window.AOS.init({once:true,offset:24,duration:500,disableMutationObserver:true});document.body.classList.add('pz-aos-ready');window.addEventListener('load',()=>window.AOS.refresh(),{once:true});document.querySelectorAll('[data-pz-filter],[data-pz-show-more]').forEach(el=>el.addEventListener('click',()=>requestAnimationFrame(()=>window.AOS.refresh())));}
  catch(_){aosTargets.forEach(el=>observer?.observe(el));}
 }
 if(G&&ST)window.addEventListener('load',()=>ST.refresh(),{once:true});
 const cancel=()=>{if(!active()){running.forEach(animation=>animation.cancel());running.clear();}};
 reduced.addEventListener?.('change',cancel);document.addEventListener('visibilitychange',cancel);
 document.querySelectorAll('[data-pz-motion-toggle]').forEach(button=>button.addEventListener('click',cancel));
})();
