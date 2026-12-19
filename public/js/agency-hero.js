/* Accessible, local hero carousel. The first slide is usable without JavaScript. */
(()=>{
 const root=document.querySelector('[data-pz-hero-slider]');if(!root)return;
 const slides=[...root.querySelectorAll('[data-pz-hero-slide]')],selectors=[...root.querySelectorAll('[data-pz-hero-select]')],controls=root.querySelector('[data-pz-hero-controls]'),choices=root.querySelector('[data-pz-hero-selectors]'),play=root.querySelector('[data-pz-hero-play]'),count=root.querySelector('[data-pz-hero-count]'),status=root.querySelector('[data-pz-hero-status]');
 if(slides.length<2||!controls||!choices||!play||!count||!status)return;
 const reduced=matchMedia('(prefers-reduced-motion: reduce)'),fine=matchMedia('(hover: hover) and (pointer: fine)');
 let index=0,timer=0,playing=!reduced.matches,hovered=false,focused=false,visible=true,touchStart=null;
 const duration=6500,globalPaused=()=>document.body.classList.contains('pz-motion-paused');
 const canPlay=()=>playing&&!reduced.matches&&!globalPaused()&&!hovered&&!focused&&visible&&!document.hidden;
 const sync=()=>{play.textContent=playing?'Pause':'Play';play.setAttribute('aria-label',playing?'Pause featured service slideshow':'Play featured service slideshow');play.disabled=reduced.matches||globalPaused();};
 const preload=i=>{const img=slides[(i+slides.length)%slides.length].querySelector('img');if(img)img.loading='eager';};
 const schedule=()=>{clearTimeout(timer);sync();if(canPlay())timer=setTimeout(()=>show(index+1,false),duration);};
 function show(value,manual){
  const next=(value+slides.length)%slides.length;
  if(manual)playing=false;
  if(next===index){schedule();return;}
  const previous=slides[index],incoming=slides[next];if(previous.contains(document.activeElement)){selectors[next]?.focus({preventScroll:true});}
  previous.hidden=true;incoming.hidden=false;index=next;
  selectors.forEach((button,i)=>{if(i===next)button.setAttribute('aria-current','true');else button.removeAttribute('aria-current');});
  count.textContent=(index+1)+' / '+slides.length;
  if(manual)status.textContent=incoming.getAttribute('aria-label');
  if(!reduced.matches&&!globalPaused()&&typeof incoming.animate==='function')incoming.animate([{opacity:.35,transform:'translateY(7px)'},{opacity:1,transform:'translateY(0)'}],{duration:420,easing:'cubic-bezier(.2,.75,.2,1)'});
  preload(index+1);schedule();
 }
 controls.hidden=false;choices.hidden=false;
 root.querySelector('[data-pz-hero-prev]')?.addEventListener('click',()=>show(index-1,true));
 root.querySelector('[data-pz-hero-next]')?.addEventListener('click',()=>show(index+1,true));
 selectors.forEach((button,i)=>button.addEventListener('click',()=>show(i,true)));
 play.addEventListener('click',()=>{playing=!playing;schedule();});
 root.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse'&&fine.matches){hovered=true;schedule();}});
 root.addEventListener('pointerleave',()=>{hovered=false;schedule();});
 root.addEventListener('focusin',()=>{focused=true;schedule();});
 root.addEventListener('focusout',e=>{if(!root.contains(e.relatedTarget)){focused=false;schedule();}});
 root.addEventListener('keydown',e=>{if(e.altKey||e.ctrlKey||e.metaKey||e.shiftKey||!['ArrowLeft','ArrowRight'].includes(e.key))return;e.preventDefault();show(index+(e.key==='ArrowRight'?1:-1),true);});
 const stage=root.querySelector('.pz-hero-slide-stage');
 stage?.addEventListener('touchstart',e=>{const t=e.changedTouches[0];touchStart={x:t.clientX,y:t.clientY};},{passive:true});
 stage?.addEventListener('touchend',e=>{if(!touchStart)return;const t=e.changedTouches[0],dx=t.clientX-touchStart.x,dy=t.clientY-touchStart.y;touchStart=null;if(Math.abs(dx)>55&&Math.abs(dx)>Math.abs(dy)*1.5)show(index+(dx<0?1:-1),true);},{passive:true});
 stage?.addEventListener('touchcancel',()=>{touchStart=null;},{passive:true});
 if('IntersectionObserver' in window)new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;schedule();},{threshold:.15}).observe(root);
 reduced.addEventListener?.('change',()=>{if(reduced.matches)playing=false;schedule();});
 document.addEventListener('visibilitychange',schedule);
 document.querySelectorAll('[data-pz-motion-toggle]').forEach(button=>button.addEventListener('click',()=>requestAnimationFrame(schedule)));
 preload(1);schedule();
})();
