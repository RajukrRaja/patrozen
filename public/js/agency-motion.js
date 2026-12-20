/* 100 distinct AOS profiles. Start on scroll, not on the first paint.
   Only composited transform and opacity are animated. Content always remains readable. */
(()=>{
 'use strict';
 const root=document.querySelector('.patrozen-public main');
 if(!root)return;
 const presets = [
 {
  "name": "fade-in",
  "transform": "translate3d(0,8px,0)",
  "origin": "center"
 },
 {
  "name": "glide-up",
  "transform": "translate3d(0px, 24px, 0)",
  "origin": "center"
 },
 {
  "name": "glide-down",
  "transform": "translate3d(0px, -24px, 0)",
  "origin": "center"
 },
 {
  "name": "glide-left",
  "transform": "translate3d(28px, 0px, 0)",
  "origin": "center"
 },
 {
  "name": "glide-right",
  "transform": "translate3d(-28px, 0px, 0)",
  "origin": "center"
 },
 {
  "name": "glide-up-left",
  "transform": "translate3d(24px, 24px, 0)",
  "origin": "center"
 },
 {
  "name": "glide-up-right",
  "transform": "translate3d(-24px, 24px, 0)",
  "origin": "center"
 },
 {
  "name": "glide-down-left",
  "transform": "translate3d(24px, -24px, 0)",
  "origin": "center"
 },
 {
  "name": "glide-down-right",
  "transform": "translate3d(-24px, -24px, 0)",
  "origin": "center"
 },
 {
  "name": "zoom-in",
  "transform": "scale(.88)",
  "origin": "center"
 },
 {
  "name": "zoom-out",
  "transform": "scale(1.12)",
  "origin": "center"
 },
 {
  "name": "zoom-from-top",
  "transform": "scale(.85)",
  "origin": "center top"
 },
 {
  "name": "zoom-from-bottom",
  "transform": "scale(.85) scale(0.987)",
  "origin": "center bottom"
 },
 {
  "name": "zoom-from-left",
  "transform": "scale(.85) scale(0.986)",
  "origin": "left center"
 },
 {
  "name": "zoom-from-right",
  "transform": "scale(.85) scale(0.985)",
  "origin": "right center"
 },
 {
  "name": "zoom-from-top-left",
  "transform": "scale(.85) scale(0.984)",
  "origin": "left top"
 },
 {
  "name": "zoom-from-top-right",
  "transform": "scale(.85) scale(0.983)",
  "origin": "right top"
 },
 {
  "name": "zoom-from-bottom-left",
  "transform": "scale(.85) scale(0.982)",
  "origin": "left bottom"
 },
 {
  "name": "zoom-from-bottom-right",
  "transform": "scale(.85) scale(0.981)",
  "origin": "right bottom"
 },
 {
  "name": "expand-horizontal",
  "transform": "scaleX(.72)",
  "origin": "center"
 },
 {
  "name": "contract-horizontal",
  "transform": "scaleX(1.16)",
  "origin": "center"
 },
 {
  "name": "expand-vertical",
  "transform": "scaleY(.72)",
  "origin": "center"
 },
 {
  "name": "contract-vertical",
  "transform": "scaleY(1.16)",
  "origin": "center"
 },
 {
  "name": "zoom-glide-up",
  "transform": "translate3d(0px, 24px, 0) scale(.88)",
  "origin": "center"
 },
 {
  "name": "zoom-glide-down",
  "transform": "translate3d(0px, -24px, 0) scale(.88)",
  "origin": "center"
 },
 {
  "name": "zoom-glide-left",
  "transform": "translate3d(28px, 0px, 0) scale(.88)",
  "origin": "center"
 },
 {
  "name": "zoom-glide-right",
  "transform": "translate3d(-28px, 0px, 0) scale(.88)",
  "origin": "center"
 },
 {
  "name": "zoom-glide-up-left",
  "transform": "translate3d(24px, 24px, 0) scale(.88)",
  "origin": "center"
 },
 {
  "name": "zoom-glide-up-right",
  "transform": "translate3d(-24px, 24px, 0) scale(.88)",
  "origin": "center"
 },
 {
  "name": "zoom-glide-down-left",
  "transform": "translate3d(24px, -24px, 0) scale(.88)",
  "origin": "center"
 },
 {
  "name": "zoom-glide-down-right",
  "transform": "translate3d(-24px, -24px, 0) scale(.88)",
  "origin": "center"
 },
 {
  "name": "pull-back-up",
  "transform": "translate3d(0px, 24px, 0) scale(1.09)",
  "origin": "center"
 },
 {
  "name": "pull-back-down",
  "transform": "translate3d(0px, -24px, 0) scale(1.09)",
  "origin": "center"
 },
 {
  "name": "pull-back-left",
  "transform": "translate3d(28px, 0px, 0) scale(1.09)",
  "origin": "center"
 },
 {
  "name": "pull-back-right",
  "transform": "translate3d(-28px, 0px, 0) scale(1.09)",
  "origin": "center"
 },
 {
  "name": "pull-back-up-left",
  "transform": "translate3d(24px, 24px, 0) scale(1.09)",
  "origin": "center"
 },
 {
  "name": "pull-back-up-right",
  "transform": "translate3d(-24px, 24px, 0) scale(1.09)",
  "origin": "center"
 },
 {
  "name": "pull-back-down-left",
  "transform": "translate3d(24px, -24px, 0) scale(1.09)",
  "origin": "center"
 },
 {
  "name": "pull-back-down-right",
  "transform": "translate3d(-24px, -24px, 0) scale(1.09)",
  "origin": "center"
 },
 {
  "name": "rotate-clockwise",
  "transform": "rotate(-12deg)",
  "origin": "center"
 },
 {
  "name": "rotate-counterclockwise",
  "transform": "rotate(12deg)",
  "origin": "center"
 },
 {
  "name": "hinge-top-left",
  "transform": "rotate(-11deg)",
  "origin": "left top"
 },
 {
  "name": "hinge-top-right",
  "transform": "rotate(11deg)",
  "origin": "right top"
 },
 {
  "name": "hinge-bottom-left",
  "transform": "rotate(11deg) scale(0.956)",
  "origin": "left bottom"
 },
 {
  "name": "hinge-bottom-right",
  "transform": "rotate(-11deg) scale(0.955)",
  "origin": "right bottom"
 },
 {
  "name": "hinge-left",
  "transform": "rotate(-8deg)",
  "origin": "left center"
 },
 {
  "name": "hinge-right",
  "transform": "rotate(8deg)",
  "origin": "right center"
 },
 {
  "name": "arc-up",
  "transform": "translate3d(0px, 24px, 0) rotate(-10deg) scale(.96)",
  "origin": "center"
 },
 {
  "name": "arc-down",
  "transform": "translate3d(0px, -24px, 0) rotate(10deg) scale(.96)",
  "origin": "center"
 },
 {
  "name": "arc-left",
  "transform": "translate3d(28px, 0px, 0) rotate(-10deg) scale(.96)",
  "origin": "center"
 },
 {
  "name": "arc-right",
  "transform": "translate3d(-28px, 0px, 0) rotate(10deg) scale(.96)",
  "origin": "center"
 },
 {
  "name": "arc-up-left",
  "transform": "translate3d(24px, 24px, 0) rotate(-10deg) scale(.96)",
  "origin": "center"
 },
 {
  "name": "arc-up-right",
  "transform": "translate3d(-24px, 24px, 0) rotate(10deg) scale(.96)",
  "origin": "center"
 },
 {
  "name": "arc-down-left",
  "transform": "translate3d(24px, -24px, 0) rotate(-10deg) scale(.96)",
  "origin": "center"
 },
 {
  "name": "arc-down-right",
  "transform": "translate3d(-24px, -24px, 0) rotate(10deg) scale(.96)",
  "origin": "center"
 },
 {
  "name": "flip-up",
  "transform": "perspective(900px) rotateX(-32deg)",
  "origin": "center bottom"
 },
 {
  "name": "flip-down",
  "transform": "perspective(900px) rotateX(32deg)",
  "origin": "center top"
 },
 {
  "name": "flip-left",
  "transform": "perspective(900px) rotateY(32deg)",
  "origin": "left center"
 },
 {
  "name": "flip-right",
  "transform": "perspective(900px) rotateY(-32deg)",
  "origin": "right center"
 },
 {
  "name": "flip-front-up",
  "transform": "perspective(900px) rotateX(-30deg) translateY(18px)",
  "origin": "center"
 },
 {
  "name": "flip-front-down",
  "transform": "perspective(900px) rotateX(30deg) translateY(-18px)",
  "origin": "center"
 },
 {
  "name": "flip-front-left",
  "transform": "perspective(900px) rotateY(30deg) translateX(18px)",
  "origin": "center"
 },
 {
  "name": "flip-front-right",
  "transform": "perspective(900px) rotateY(-30deg) translateX(-18px)",
  "origin": "center"
 },
 {
  "name": "corner-flip-top-left",
  "transform": "perspective(900px) rotateX(22deg) rotateY(-22deg)",
  "origin": "left top"
 },
 {
  "name": "corner-flip-top-right",
  "transform": "perspective(900px) rotateX(22deg) rotateY(22deg)",
  "origin": "right top"
 },
 {
  "name": "corner-flip-bottom-left",
  "transform": "perspective(900px) rotateX(-22deg) rotateY(-22deg)",
  "origin": "left bottom"
 },
 {
  "name": "corner-flip-bottom-right",
  "transform": "perspective(900px) rotateX(-22deg) rotateY(22deg)",
  "origin": "right bottom"
 },
 {
  "name": "skew-left",
  "transform": "skewX(12deg)",
  "origin": "center"
 },
 {
  "name": "skew-right",
  "transform": "skewX(-12deg)",
  "origin": "center"
 },
 {
  "name": "skew-up",
  "transform": "skewY(-9deg)",
  "origin": "center"
 },
 {
  "name": "skew-down",
  "transform": "skewY(9deg)",
  "origin": "center"
 },
 {
  "name": "shear-rise-left",
  "transform": "translateY(22px) skewX(12deg)",
  "origin": "center"
 },
 {
  "name": "shear-rise-right",
  "transform": "translateY(22px) skewX(-12deg)",
  "origin": "center"
 },
 {
  "name": "shear-drop-left",
  "transform": "translateY(-22px) skewX(12deg)",
  "origin": "center"
 },
 {
  "name": "shear-drop-right",
  "transform": "translateY(-22px) skewX(-12deg)",
  "origin": "center"
 },
 {
  "name": "wipe-from-left",
  "transform": "translate3d(0,26px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-from-right",
  "transform": "translate3d(0,8px,0) scale(0.923)",
  "origin": "center"
 },
 {
  "name": "wipe-from-top",
  "transform": "translate3d(0,9px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-from-bottom",
  "transform": "translate3d(0,10px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-from-top-left",
  "transform": "translate3d(0,11px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-from-top-right",
  "transform": "translate3d(0,12px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-from-bottom-left",
  "transform": "translate3d(0,13px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-from-bottom-right",
  "transform": "translate3d(0,14px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-center-horizontal",
  "transform": "translate3d(0,15px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-center-vertical",
  "transform": "translate3d(0,16px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-center-window",
  "transform": "translate3d(0,17px,0)",
  "origin": "center"
 },
 {
  "name": "wipe-rounded-window",
  "transform": "translate3d(0,18px,0)",
  "origin": "center"
 },
 {
  "name": "iris-center",
  "transform": "translate3d(0,19px,0)",
  "origin": "center"
 },
 {
  "name": "iris-top-left",
  "transform": "translate3d(0,20px,0)",
  "origin": "center"
 },
 {
  "name": "iris-top-right",
  "transform": "translate3d(0,21px,0)",
  "origin": "center"
 },
 {
  "name": "iris-bottom-left",
  "transform": "translate3d(0,22px,0)",
  "origin": "center"
 },
 {
  "name": "iris-bottom-right",
  "transform": "translate3d(0,23px,0)",
  "origin": "center"
 },
 {
  "name": "soft-focus-up",
  "transform": "translate3d(0px, 24px, 0) scale(0.907)",
  "origin": "center"
 },
 {
  "name": "soft-focus-down",
  "transform": "translate3d(0px, -24px, 0) scale(0.906)",
  "origin": "center"
 },
 {
  "name": "soft-focus-left",
  "transform": "translate3d(28px, 0px, 0) scale(0.905)",
  "origin": "center"
 },
 {
  "name": "soft-focus-right",
  "transform": "translate3d(-28px, 0px, 0) scale(0.904)",
  "origin": "center"
 },
 {
  "name": "soft-focus-in",
  "transform": "scale(.9)",
  "origin": "center"
 },
 {
  "name": "soft-focus-out",
  "transform": "scale(1.1)",
  "origin": "center"
 },
 {
  "name": "soft-focus-clockwise",
  "transform": "rotate(-9deg)",
  "origin": "center"
 },
 {
  "name": "soft-focus-counterclockwise",
  "transform": "rotate(9deg)",
  "origin": "center"
 }
];
 const reduced=matchMedia('(prefers-reduced-motion: reduce)');
 const paused=()=>reduced.matches||document.body.classList.contains('pz-motion-paused');
 let initialized=false;
 const start=()=>{
  if(initialized||paused()||!window.AOS)return;
  initialized=true;
  const AOS=window.AOS;
  const selector=document.body.classList.contains('pz-home')?'section:not(.pz-hero)':'section,.pz-service-row,.pz-catalog-grid>a,.guide-section';
  // Select non-overlapping targets; never enumerate every card and descendant on initial load.
  const candidates=[...root.querySelectorAll(selector)].filter(el=>!el.closest('[hidden],[role="dialog"],[aria-hidden="true"],form,.intro,.pz-hero'));
  const targets=[];
  const limit=matchMedia('(max-width:720px)').matches?30:60;
  for(const el of candidates){
   if(targets.length>=limit)break;
   if(!targets.some(other=>other.contains(el)||el.contains(other)))targets.push(el);
  }
  // All geometry reads occur together before any style updates.
  const bounds=targets.map(el=>el.getBoundingClientRect().top);
  targets.forEach((el,index)=>{
   const preset=presets[(index*37)%presets.length];
   el.dataset.pzAosPreset='pz-'+preset.name;
   el.dataset.aos=el.dataset.pzAosPreset;
   el.style.setProperty('--pz-aos-from',preset.transform);
   el.style.setProperty('--pz-aos-origin',preset.origin);
   if(bounds[index]<innerHeight+40)el.classList.add('pz-aos-complete');
  });
  try{
   AOS.init({once:true,offset:16,duration:450,delay:0,easing:'ease-out',disableMutationObserver:true,throttleDelay:120,debounceDelay:180});
   document.body.classList.add('pz-aos-ready');
  }catch(error){targets.forEach(el=>el.removeAttribute('data-aos'));return;}
  root.addEventListener('animationend',event=>{if(event.animationName==='pz-aos-reveal')event.target.classList.add('pz-aos-complete');});
  root.addEventListener('focusin',event=>event.target.closest('[data-pz-aos-preset]')?.classList.add('pz-aos-complete'));
  let refreshTimer=0;
  const refresh=()=>{clearTimeout(refreshTimer);refreshTimer=setTimeout(()=>AOS.refresh(),180);};
  document.addEventListener('pz:content-change',refresh);
  root.addEventListener('toggle',refresh,true);
  const finish=()=>{if(paused()||document.hidden)targets.forEach(el=>{if(el.classList.contains('aos-animate'))el.classList.add('pz-aos-complete');});};
  reduced.addEventListener?.('change',finish);document.addEventListener('visibilitychange',finish);
  document.querySelectorAll('[data-pz-motion-toggle]').forEach(button=>button.addEventListener('click',()=>requestAnimationFrame(finish)));
  window.removeEventListener('scroll',start);
 };
 // Preserve the initial LCP and leave all content visible until the visitor scrolls.
 window.addEventListener('scroll',start,{passive:true});
})();
