/* Local GSAP motion studio. All enhancements are progressive; no scroll hijacking. */
(()=>{
 'use strict';
 const G=window.gsap,ST=window.ScrollTrigger,root=document.querySelector('.patrozen-public main');if(!G||!ST||!root)return;
 const plugins=['ScrollTrigger','SplitText','Flip','Draggable','InertiaPlugin','MorphSVGPlugin','DrawSVGPlugin','MotionPathPlugin','ScrambleTextPlugin','Observer'].map(name=>window[name]).filter(Boolean);G.registerPlugin(...plugins);
 const reduced=matchMedia('(prefers-reduced-motion: reduce)'),fine=matchMedia('(hover: hover) and (pointer: fine)');
 const allowed=()=>!reduced.matches&&!document.body.classList.contains('pz-motion-paused')&&!document.hidden;
 const $=s=>root.querySelector(s),all=s=>[...root.querySelectorAll(s)];
 const clean='transform,opacity,filter,clipPath';let context,desktopMotion;
 const run=(target,from,to={})=>{if(target&&allowed())return G.fromTo(target,from,{duration:.55,ease:'power3.out',clearProps:clean,overwrite:'auto',...to});};
 const enter=(target,fn)=>target&&ST.create({trigger:target,start:'top 90%',once:true,onEnter:()=>{if(allowed())fn();}});
 const progress=document.createElement('div');progress.className='pz-scroll-progress';progress.setAttribute('aria-hidden','true');document.body.append(progress);
 const updateProgress=()=>{const distance=document.documentElement.scrollHeight-innerHeight;progress.style.transform='scaleX('+(distance>0?scrollY/distance:0)+')';};
 addEventListener('scroll',updateProgress,{passive:true});addEventListener('resize',updateProgress,{passive:true});updateProgress();
 function motion(){
  if(!allowed())return;
  context=G.context(()=>{
   // Text reveal without changing indexable headings or accessible names.
   const hero=$('.pz-hero h1, .intro-copy h1');
   if(hero&&window.SplitText){const split=SplitText.create(hero,{type:'words,chars',aria:'auto'});G.fromTo(split.chars,{y:16,opacity:0,rotationX:-25},{y:0,opacity:1,rotationX:0,stagger:.018,duration:.52,ease:'power3.out',onComplete:()=>split.revert()});}
   all('.pz-expanded-heading h2,.pz-center h2,.section-heading h2').slice(0,18).forEach((heading,i)=>enter(heading,()=>{
    if(!window.SplitText||heading.querySelector('a'))return;
    const type=['words','lines','chars'][i%3],split=SplitText.create(heading,{type,aria:'auto',...(type==='lines'?{mask:'lines'}:{})});
    G.fromTo(split[type],{y:i%2?14:24,opacity:0,filter:i%4===0?'blur(4px)':'none'},{y:0,opacity:1,filter:'none',duration:.48,stagger:type==='chars'?.012:.06,ease:'power3.out',onComplete:()=>split.revert()});
   }));
   // Intro tag text is a visual enhancement, not a replacement for service copy.
   const tags=all('.pz-tags span');if(tags.length)G.fromTo(tags,{clipPath:'inset(0 100% 0 0)',y:9},{clipPath:'inset(0 0 0 0)',y:0,stagger:.12,duration:.45,clearProps:'clipPath,transform'});
   const subtitle=$('.pz-hero .pz-sub');
   if(subtitle&&window.ScrambleTextPlugin){const text=subtitle.textContent;G.to(subtitle,{duration:.9,scrambleText:{text,chars:'lowerCase',revealDelay:.15,speed:.5},onComplete:()=>subtitle.textContent=text});}
   all('.pz-topic-photo img,.pz-service-row-image img,.pz-publication img,.pz-blog-entry img').slice(0,45).forEach((img,i)=>enter(img,()=>run(img,{clipPath:i%2?'inset(0 0 100% 0)':'inset(0 100% 0 0)',scale:1.035},{clipPath:'inset(0 0 0 0)',scale:1,duration:.7})));
   // Scroll-scrub parallax on images only, not on links or forms.
   const mm=desktopMotion=G.matchMedia();mm.add('(min-width: 900px)',()=>{
    all('.pz-hero-art .pz-photo img,.pz-workplace-photos figure img,.hero-figure img').forEach((img,i)=>G.fromTo(img,{yPercent:-3,scale:1.09},{yPercent:3,scale:1.09,ease:'none',scrollTrigger:{trigger:img.parentElement,start:'top bottom',end:'bottom top',scrub:.7}}));
    const process=$('.process-list');if(process){const items=[...process.querySelectorAll('li .step')];G.fromTo(items,{scale:.8,opacity:.45},{scale:1,opacity:1,stagger:.18,ease:'none',scrollTrigger:{trigger:process,start:'top 85%',end:'bottom 50%',scrub:.6}});}
    // Scroll story: gallery moves horizontally while its short section is pinned.
    const section=$('.pz-motion-gallery'),viewport=$('.pz-gallery-viewport'),track=$('.pz-gallery-track');const distance=()=>Math.max(0,track.scrollWidth-viewport.clientWidth);
    if(section&&viewport&&track&&distance()>20){section.classList.add('pz-gallery-pinned');const tween=G.to(track,{x:()=>-distance(),ease:'none',scrollTrigger:{trigger:section,start:'top 105px',end:()=>'+='+Math.min(900,distance()+160),pin:true,scrub:.7,anticipatePin:1,invalidateOnRefresh:true}});return()=>{tween.scrollTrigger?.kill();section.classList.remove('pz-gallery-pinned');G.set(track,{clearProps:'transform'});};}
   });
   // Gentle background transitions tied to scroll; no layout movement.
   all('.pz-feature,.pz-topic-section,.pz-workplace').forEach((section,i)=>G.fromTo(section,{'--pz-scroll-glow':0},{'--pz-scroll-glow':.18+(i%3)*.06,ease:'none',scrollTrigger:{trigger:section,start:'top 90%',end:'top 30%',scrub:.5}}));
   all('.pz-workflow-path').forEach(svg=>{const path=svg.querySelector('[data-pz-path]'),dot=svg.querySelector('[data-pz-path-dot]');if(!path||!dot)return;enter(svg,()=>{const tl=G.timeline();if(window.DrawSVGPlugin)tl.fromTo(path,{drawSVG:'0%'},{drawSVG:'100%',duration:.6});if(window.MorphSVGPlugin)tl.to(path,{morphSVG:'M 5 15 C 55 2 65 27 120 15 S 185 2 235 15',duration:.6});if(window.MotionPathPlugin)tl.to(dot,{motionPath:{path,align:path,alignOrigin:[.5,.5]},duration:.9,ease:'power2.inOut'});});});
   // Optional media: only scrub explicitly marked real videos with valid duration.
   all('video[data-pz-scrub]').forEach(video=>{const setup=()=>{if(Number.isFinite(video.duration)&&video.duration>0)G.to(video,{currentTime:video.duration,ease:'none',scrollTrigger:{trigger:video,start:'top bottom',end:'bottom top',scrub:true}});};if(video.readyState>=1)setup();else video.addEventListener('loadedmetadata',setup,{once:true});});
  },root);
 }
 motion();
 const reset=()=>{desktopMotion?.revert();desktopMotion=null;context?.revert();context=null;root.querySelectorAll('[data-pz-pointer]').forEach(el=>G.set(el,{clearProps:'transform'}));if(allowed())motion();};
 reduced.addEventListener?.('change',reset);document.querySelectorAll('[data-pz-motion-toggle]').forEach(b=>b.addEventListener('click',()=>requestAnimationFrame(reset)));
 // Pointer-based UI: magnetic CTAs, ripple, spotlight and subtle 3D movement.
 document.querySelectorAll('.hero-actions .btn,.contact-actions .btn,.final-cta .button').forEach(button=>{
  button.dataset.pzPointer='true';const x=G.quickTo(button,'x',{duration:.3,ease:'power3.out'}),y=G.quickTo(button,'y',{duration:.3,ease:'power3.out'});
  button.addEventListener('pointermove',e=>{if(!allowed()||!fine.matches)return;const r=button.getBoundingClientRect();x((e.clientX-r.left-r.width/2)*.13);y((e.clientY-r.top-r.height/2)*.13);});button.addEventListener('pointerleave',()=>{x(0);y(0);});
 });
 document.querySelectorAll('.btn-primary,.button,.pz-filter button').forEach(button=>button.addEventListener('pointerdown',e=>{if(!allowed())return;const r=button.getBoundingClientRect(),ripple=document.createElement('span');ripple.className='pz-ripple';ripple.style.left=e.clientX-r.left+'px';ripple.style.top=e.clientY-r.top+'px';button.append(ripple);G.fromTo(ripple,{scale:0,opacity:.5},{scale:14,opacity:0,duration:.6,onComplete:()=>ripple.remove()});}));
 all('.pz-service-row,.pz-service-index>[data-pz-service-entry],.pz-catalog-editorial>a,.pz-gallery-slide').forEach(card=>{card.addEventListener('pointermove',e=>{if(!allowed()||!fine.matches)return;const r=card.getBoundingClientRect();card.style.setProperty('--pz-spot-x',e.clientX-r.left+'px');card.style.setProperty('--pz-spot-y',e.clientY-r.top+'px');});});
 const hero=$('.pz-hero-art');if(hero){const figure=hero.querySelector('.pz-photo');if(figure){const rx=G.quickTo(figure,'rotationX',{duration:.45}),ry=G.quickTo(figure,'rotationY',{duration:.45});hero.addEventListener('pointermove',e=>{if(!allowed()||!fine.matches)return;const r=hero.getBoundingClientRect();rx((.5-(e.clientY-r.top)/r.height)*5);ry(((e.clientX-r.left)/r.width-.5)*5);});hero.addEventListener('pointerleave',()=>{rx(0);ry(0);});}}
 // Native gallery navigation with drag / momentum on non-pinned layouts.
 const gallery=$('.pz-gallery-viewport'),section=$('.pz-motion-gallery');if(gallery&&section){const prev=section.querySelector('[data-pz-gallery-prev]'),next=section.querySelector('[data-pz-gallery-next]');[prev,next].forEach(b=>{if(b)b.hidden=false;});const move=direction=>{if(section.classList.contains('pz-gallery-pinned')){const st=ST.getAll().find(t=>t.trigger===section);if(st){const step=(st.end-st.start)/3;window.scrollTo({top:G.utils.clamp(st.start,st.end,scrollY+step*direction),behavior:allowed()?'smooth':'auto'});return;}}gallery.scrollBy({left:gallery.clientWidth*.72*direction,behavior:allowed()?'smooth':'auto'});};prev?.addEventListener('click',()=>move(-1));next?.addEventListener('click',()=>move(1));}
 if(gallery&&section&&window.Draggable&&window.InertiaPlugin){const dragMedia=G.matchMedia();dragMedia.add('(min-width: 640px) and (max-width: 899px) and (pointer: fine)',()=>{const proxy=document.createElement('div');proxy.style.position='absolute';proxy.style.width='1px';proxy.style.height='1px';proxy.style.pointerEvents='none';section.append(proxy);const max=()=>Math.max(0,gallery.scrollWidth-gallery.clientWidth);const [drag]=Draggable.create(proxy,{type:'x',trigger:gallery,dragClickables:false,inertia:true,bounds:{minX:-max(),maxX:0},onPress(){if(!allowed())return this.endDrag();G.set(proxy,{x:-gallery.scrollLeft});this.update();this.applyBounds({minX:-max(),maxX:0});},onDrag(){gallery.scrollLeft=-this.x;},onThrowUpdate(){gallery.scrollLeft=-this.x;}});return()=>{drag.kill();proxy.remove();};});}
 const comparison=$('[data-pz-comparison]'),range=$('[data-pz-compare-range]');if(comparison&&range){const update=()=>comparison.style.setProperty('--pz-compare',range.value+'%');range.addEventListener('input',update);update();let held=false;comparison.addEventListener('pointerdown',e=>{held=true;comparison.setPointerCapture(e.pointerId);const r=comparison.getBoundingClientRect();range.value=G.utils.clamp(0,100,(e.clientX-r.left)/r.width*100);update();});comparison.addEventListener('pointermove',e=>{if(!held)return;const r=comparison.getBoundingClientRect();range.value=G.utils.clamp(0,100,(e.clientX-r.left)/r.width*100);update();});comparison.addEventListener('pointerup',()=>held=false);comparison.addEventListener('pointercancel',()=>held=false);}
 // Live chart based solely on checklist responses (not fabricated business metrics).
 const checklist=$('[data-pz-checklist]'),ring=$('[data-pz-chart-ring]'),percent=$('[data-pz-chart-percent]');if(checklist&&ring&&percent){const items=[...checklist.querySelectorAll('[data-pz-checklist-item]')],state={value:0};const draw=()=>{const fraction=items.filter(i=>i.checked).length/items.length;const paint=()=>{ring.setAttribute('stroke-dashoffset',String(257.61*(1-state.value)));percent.textContent=Math.round(state.value*100)+'%';};if(allowed())G.to(state,{value:fraction,duration:.45,ease:'power2.out',overwrite:true,onUpdate:paint});else{state.value=fraction;paint();}};items.forEach(i=>i.addEventListener('change',draw));draw();}
 // Native disclosures stay responsible for keyboard behavior and content visibility.
 document.querySelectorAll('details').forEach(details=>details.addEventListener('toggle',()=>{if(details.open&&allowed()){const content=[...details.children].filter(el=>el.tagName!=='SUMMARY');if(content.length)run(content,{opacity:.65,y:7},{duration:.24});}ST.refresh();}));
 const mobileNav=document.getElementById('primary-navigation');if(mobileNav)new MutationObserver(()=>{if(mobileNav.classList.contains('is-open')&&allowed()&&innerWidth<1180)run(mobileNav,{opacity:.4,x:14},{duration:.28});}).observe(mobileNav,{attributes:true,attributeFilter:['class']});
 ['leadModalBackdrop','panChatPanel'].forEach(id=>{const el=document.getElementById(id);if(el)new MutationObserver(()=>{if(el.classList.contains('open')&&allowed())run(el.querySelector('[role=dialog]')||el,{opacity:.4,y:12,scale:.985},{duration:.3});}).observe(el,{attributes:true,attributeFilter:['class']});});
 // Loading sheen only while a real image is loading; never block first paint.
 all('img[loading=lazy]').forEach(img=>{if(img.complete)return;const parent=img.parentElement;if(!parent||parent.tagName==='A')return;parent.classList.add('pz-image-pending');const done=()=>parent.classList.remove('pz-image-pending');img.addEventListener('load',done,{once:true});img.addEventListener('error',done,{once:true});});
 addEventListener('load',()=>ST.refresh(),{once:true});
})();
