/* Full-width, automatically rotating hero. Global motion control remains available. */
(()=>{
 const root=document.querySelector('[data-pz-hero-slider]');if(!root)return;
 const slides=[...root.querySelectorAll('[data-pz-hero-slide]')],status=root.querySelector('[data-pz-hero-status]');
 if(slides.length<2||!status)return;
 const reduced=matchMedia('(prefers-reduced-motion: reduce)');
 let started=false,index=0,timer=0,focused=false,hovered=false,visible=true,touchStart=null,suppressClickUntil=0;
 const paused=()=>reduced.matches||document.body.classList.contains('pz-motion-paused')||document.hidden||focused||hovered||Boolean(touchStart)||!visible;
 const preload=i=>{const img=slides[(i+slides.length)%slides.length].querySelector('img');if(img){img.fetchPriority='low';img.loading='eager';}};
 const schedule=()=>{clearTimeout(timer);if(started&&!paused())timer=setTimeout(()=>show(index+1,false),3000);};
 function show(value,manual){
  const next=(value+slides.length)%slides.length;if(next===index){schedule();return;}
  const previous=slides[index],incoming=slides[next];
  if(previous.contains(document.activeElement)){root.focus({preventScroll:true});}
  previous.hidden=true;incoming.hidden=false;index=next;
  if(manual)status.textContent=incoming.getAttribute('aria-label');
  if(!reduced.matches&&!document.body.classList.contains('pz-motion-paused')&&typeof incoming.animate==='function')incoming.animate([{opacity:.4},{opacity:1}],{duration:420,easing:'ease-out'});
  if(started)preload(index+1);schedule();
 }
 root.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse'){hovered=true;schedule();}});
 root.addEventListener('pointerleave',e=>{if(e.pointerType==='mouse'){hovered=false;schedule();}});
 root.addEventListener('focusin',()=>{focused=true;schedule();});
 root.addEventListener('focusout',e=>{if(!root.contains(e.relatedTarget)){focused=false;schedule();}});
 root.addEventListener('keydown',e=>{if(e.altKey||e.ctrlKey||e.metaKey||e.shiftKey||!['ArrowLeft','ArrowRight'].includes(e.key))return;e.preventDefault();show(index+(e.key==='ArrowRight'?1:-1),true);});
 const stage=root.querySelector('.pz-hero-slide-stage');
 stage?.addEventListener('touchstart',e=>{const t=e.changedTouches[0];touchStart={x:t.clientX,y:t.clientY};schedule();},{passive:true});
 stage?.addEventListener('touchend',e=>{if(!touchStart)return;const t=e.changedTouches[0],dx=t.clientX-touchStart.x,dy=t.clientY-touchStart.y;touchStart=null;if(Math.abs(dx)>55&&Math.abs(dx)>Math.abs(dy)*1.5){suppressClickUntil=Date.now()+400;show(index+(dx<0?1:-1),true);}else schedule();},{passive:true});
 stage?.addEventListener('touchcancel',()=>{touchStart=null;schedule();},{passive:true});
 stage?.addEventListener('click',e=>{if(Date.now()<suppressClickUntil){e.preventDefault();e.stopImmediatePropagation();}},true);
 if('IntersectionObserver' in window)new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;schedule();},{threshold:.1}).observe(root);
 reduced.addEventListener?.('change',schedule);document.addEventListener('visibilitychange',schedule);
 document.querySelectorAll('[data-pz-motion-toggle]').forEach(button=>button.addEventListener('click',()=>requestAnimationFrame(schedule)));
 const start=()=>{started=true;preload(index+1);schedule();};
 const afterLoad=()=>{if('requestIdleCallback' in window)requestIdleCallback(start,{timeout:2000});else setTimeout(start,400);};
 if(document.readyState==='complete')afterLoad();else window.addEventListener('load',afterLoad,{once:true});
})();
