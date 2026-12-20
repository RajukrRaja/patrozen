/* AOS is the sole scroll-reveal engine. 100 distinct visual presets, with no
   reused preset on one page. Content is readable without JavaScript or motion. */
(()=>{
 'use strict';
 const root=document.querySelector('.patrozen-public main');
 if(!root)return;
 const presets = [
  {"name":"fade-in","transform":"none","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"glide-up","transform":"translate3d(0px, 24px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"glide-down","transform":"translate3d(0px, -24px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"glide-left","transform":"translate3d(28px, 0px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"glide-right","transform":"translate3d(-28px, 0px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"glide-up-left","transform":"translate3d(24px, 24px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"glide-up-right","transform":"translate3d(-24px, 24px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"glide-down-left","transform":"translate3d(24px, -24px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"glide-down-right","transform":"translate3d(-24px, -24px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-in","transform":"scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-out","transform":"scale(1.12)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-from-top","transform":"scale(.85)","origin":"center top","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-from-bottom","transform":"scale(.85)","origin":"center bottom","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-from-left","transform":"scale(.85)","origin":"left center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-from-right","transform":"scale(.85)","origin":"right center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-from-top-left","transform":"scale(.85)","origin":"left top","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-from-top-right","transform":"scale(.85)","origin":"right top","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-from-bottom-left","transform":"scale(.85)","origin":"left bottom","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-from-bottom-right","transform":"scale(.85)","origin":"right bottom","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"expand-horizontal","transform":"scaleX(.72)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"contract-horizontal","transform":"scaleX(1.16)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"expand-vertical","transform":"scaleY(.72)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"contract-vertical","transform":"scaleY(1.16)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-glide-up","transform":"translate3d(0px, 24px, 0) scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-glide-down","transform":"translate3d(0px, -24px, 0) scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-glide-left","transform":"translate3d(28px, 0px, 0) scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-glide-right","transform":"translate3d(-28px, 0px, 0) scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-glide-up-left","transform":"translate3d(24px, 24px, 0) scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-glide-up-right","transform":"translate3d(-24px, 24px, 0) scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-glide-down-left","transform":"translate3d(24px, -24px, 0) scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"zoom-glide-down-right","transform":"translate3d(-24px, -24px, 0) scale(.88)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"pull-back-up","transform":"translate3d(0px, 24px, 0) scale(1.09)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"pull-back-down","transform":"translate3d(0px, -24px, 0) scale(1.09)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"pull-back-left","transform":"translate3d(28px, 0px, 0) scale(1.09)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"pull-back-right","transform":"translate3d(-28px, 0px, 0) scale(1.09)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"pull-back-up-left","transform":"translate3d(24px, 24px, 0) scale(1.09)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"pull-back-up-right","transform":"translate3d(-24px, 24px, 0) scale(1.09)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"pull-back-down-left","transform":"translate3d(24px, -24px, 0) scale(1.09)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"pull-back-down-right","transform":"translate3d(-24px, -24px, 0) scale(1.09)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"rotate-clockwise","transform":"rotate(-12deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"rotate-counterclockwise","transform":"rotate(12deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"hinge-top-left","transform":"rotate(-11deg)","origin":"left top","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"hinge-top-right","transform":"rotate(11deg)","origin":"right top","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"hinge-bottom-left","transform":"rotate(11deg)","origin":"left bottom","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"hinge-bottom-right","transform":"rotate(-11deg)","origin":"right bottom","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"hinge-left","transform":"rotate(-8deg)","origin":"left center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"hinge-right","transform":"rotate(8deg)","origin":"right center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"arc-up","transform":"translate3d(0px, 24px, 0) rotate(-10deg) scale(.96)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"arc-down","transform":"translate3d(0px, -24px, 0) rotate(10deg) scale(.96)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"arc-left","transform":"translate3d(28px, 0px, 0) rotate(-10deg) scale(.96)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"arc-right","transform":"translate3d(-28px, 0px, 0) rotate(10deg) scale(.96)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"arc-up-left","transform":"translate3d(24px, 24px, 0) rotate(-10deg) scale(.96)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"arc-up-right","transform":"translate3d(-24px, 24px, 0) rotate(10deg) scale(.96)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"arc-down-left","transform":"translate3d(24px, -24px, 0) rotate(-10deg) scale(.96)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"arc-down-right","transform":"translate3d(-24px, -24px, 0) rotate(10deg) scale(.96)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"flip-up","transform":"perspective(900px) rotateX(-32deg)","origin":"center bottom","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"flip-down","transform":"perspective(900px) rotateX(32deg)","origin":"center top","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"flip-left","transform":"perspective(900px) rotateY(32deg)","origin":"left center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"flip-right","transform":"perspective(900px) rotateY(-32deg)","origin":"right center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"flip-front-up","transform":"perspective(900px) rotateX(-30deg) translateY(18px)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"flip-front-down","transform":"perspective(900px) rotateX(30deg) translateY(-18px)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"flip-front-left","transform":"perspective(900px) rotateY(30deg) translateX(18px)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"flip-front-right","transform":"perspective(900px) rotateY(-30deg) translateX(-18px)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"corner-flip-top-left","transform":"perspective(900px) rotateX(22deg) rotateY(-22deg)","origin":"left top","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"corner-flip-top-right","transform":"perspective(900px) rotateX(22deg) rotateY(22deg)","origin":"right top","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"corner-flip-bottom-left","transform":"perspective(900px) rotateX(-22deg) rotateY(-22deg)","origin":"left bottom","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"corner-flip-bottom-right","transform":"perspective(900px) rotateX(-22deg) rotateY(22deg)","origin":"right bottom","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"skew-left","transform":"skewX(12deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"skew-right","transform":"skewX(-12deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"skew-up","transform":"skewY(-9deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"skew-down","transform":"skewY(9deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"shear-rise-left","transform":"translateY(22px) skewX(12deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"shear-rise-right","transform":"translateY(22px) skewX(-12deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"shear-drop-left","transform":"translateY(-22px) skewX(12deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"shear-drop-right","transform":"translateY(-22px) skewX(-12deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"0px"},
  {"name":"wipe-from-left","transform":"none","origin":"center","clipFrom":"inset(0 85% 0 0)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-from-right","transform":"none","origin":"center","clipFrom":"inset(0 0 0 85%)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-from-top","transform":"none","origin":"center","clipFrom":"inset(0 0 85% 0)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-from-bottom","transform":"none","origin":"center","clipFrom":"inset(85% 0 0 0)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-from-top-left","transform":"none","origin":"center","clipFrom":"inset(0 80% 80% 0)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-from-top-right","transform":"none","origin":"center","clipFrom":"inset(0 0 80% 80%)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-from-bottom-left","transform":"none","origin":"center","clipFrom":"inset(80% 80% 0 0)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-from-bottom-right","transform":"none","origin":"center","clipFrom":"inset(80% 0 0 80%)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-center-horizontal","transform":"none","origin":"center","clipFrom":"inset(0 46% 0 46%)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-center-vertical","transform":"none","origin":"center","clipFrom":"inset(46% 0 46% 0)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-center-window","transform":"none","origin":"center","clipFrom":"inset(40% 40% 40% 40%)","clipTo":"inset(0 0 0 0)","blur":"0px"},
  {"name":"wipe-rounded-window","transform":"none","origin":"center","clipFrom":"inset(35% 35% 35% 35% round 40px)","clipTo":"inset(0 0 0 0 round 0px)","blur":"0px"},
  {"name":"iris-center","transform":"none","origin":"center","clipFrom":"circle(5% at 50% 50%)","clipTo":"circle(150% at 50% 50%)","blur":"0px"},
  {"name":"iris-top-left","transform":"none","origin":"center","clipFrom":"circle(5% at 0% 0%)","clipTo":"circle(150% at 0% 0%)","blur":"0px"},
  {"name":"iris-top-right","transform":"none","origin":"center","clipFrom":"circle(5% at 100% 0%)","clipTo":"circle(150% at 100% 0%)","blur":"0px"},
  {"name":"iris-bottom-left","transform":"none","origin":"center","clipFrom":"circle(5% at 0% 100%)","clipTo":"circle(150% at 0% 100%)","blur":"0px"},
  {"name":"iris-bottom-right","transform":"none","origin":"center","clipFrom":"circle(5% at 100% 100%)","clipTo":"circle(150% at 100% 100%)","blur":"0px"},
  {"name":"soft-focus-up","transform":"translate3d(0px, 24px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"3px"},
  {"name":"soft-focus-down","transform":"translate3d(0px, -24px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"3px"},
  {"name":"soft-focus-left","transform":"translate3d(28px, 0px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"3px"},
  {"name":"soft-focus-right","transform":"translate3d(-28px, 0px, 0)","origin":"center","clipFrom":"none","clipTo":"none","blur":"3px"},
  {"name":"soft-focus-in","transform":"scale(.9)","origin":"center","clipFrom":"none","clipTo":"none","blur":"3px"},
  {"name":"soft-focus-out","transform":"scale(1.1)","origin":"center","clipFrom":"none","clipTo":"none","blur":"3px"},
  {"name":"soft-focus-clockwise","transform":"rotate(-9deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"3px"},
  {"name":"soft-focus-counterclockwise","transform":"rotate(9deg)","origin":"center","clipFrom":"none","clipTo":"none","blur":"3px"}
 ];
 const palette=["#62c5ff","#ff914d","#ff9838","#58a6ff","#50e3c2","#ffc857","#c6a0ff","#63d8ff","#f7cc65","#ff80b5","#ff83a1","#a5ed76","#8be4f7","#a99aff","#b5ed65","#2dd4bf","#ed9bff","#ff7a7a","#ffa18a","#8bb7ff","#9aaeff","#f4d35e","#73e8cf","#d59aff","#eec37f","#75e2bd","#f5a5ce","#ffaf72","#68b9f2","#7dd3fc","#b6c9ff","#f9a8d4","#97eeae","#bbf77d","#f2cf92","#a5b4fc","#ffb06a","#ffb4a2","#c7a4f7","#5eead4","#75c8e8","#e9b8ff","#fb95ba","#fca65e","#d9ed80","#9bd6ff","#92d2b7","#f9e07f","#ffcf9e","#ec8fff","#8cdbfa","#6ee7a8","#d9bcff","#c4b5fd","#f88d7c","#ff99a9","#9ceecf","#93c5fd","#f4ccff","#f2d1a0","#f2dc99","#b4f2e1","#8cc9f9","#ffb3e6","#e8ad7a","#cbd77b","#c8dc83","#81e4fa","#e9a6d0","#ffcc91","#77e1f5","#a1a9fc","#a9e9a3","#f4a1a1","#cfafff","#82d6aa","#ffcd70","#e0c2ff","#a2c3e8","#febf54","#ed7fa9","#71bfff","#abd8d0","#f0abfc","#eec0fd","#c2ef9f","#ffa66e","#ffa8ce","#86e5bd","#80e0dd","#b1bafa","#fbd38d","#f9d39d","#abbcff","#93e0ee","#f5a76c"];
 const priority=[
  '.pz-expanded-heading,.pz-center,.section-heading,.pz-tech h2,.pz-quote-grid>div:first-child,.pz-workplace-copy,.pz-workplace-photos,.approach-layout>div:first-child,.faq-layout>div:first-child,.contact-inner>div:first-child,.pz-page .section>h2',
  '.pz-service-panel,.pz-service-row,.pz-topic,.pz-industries>a,.pz-publication,.pz-catalog-grid>a,.pz-blog-entry,.pz-contact-options>a,.process-list>li,.pz-prep-grid>article,.pz-demo-panel,.pz-tool-result,.pz-section-action,.guide-section,.pz-deliverable-list>li,.pz-technology-list>li,.final-cta,.faq-list>details,.plan-grid>article,.pz-showcase-panel,.pz-gallery-slide,.pz-image-comparison,.contact-aside,.process-map>li,.pz-service-overview>p,.pz-worksheet-facts,.other-services',
  '.pz-service-index>[data-pz-service-entry],.pz-directory>article'
 ];
 const eligible=el=>!el.closest('[aria-hidden="true"],[role="dialog"],.pz-marquee-track,form,.pz-hero,.intro');
 const candidates=[...root.querySelectorAll(priority.join(','))].filter(eligible);
 candidates.forEach((el,index)=>el.style.setProperty('--pz-item-accent',palette[index%palette.length]));
 [...root.querySelectorAll('section')].filter(section=>!section.closest('[role="dialog"]')).forEach((section,index)=>section.style.setProperty('--pz-section-accent',palette[(index*7+4)%palette.length]));

 // No animation library, no hidden content. Above-the-fold hero content stays
 // unanimated to avoid delaying the largest contentful paint.
 const AOS=window.AOS;
 if(!AOS||typeof AOS.init!=='function'||typeof AOS.refreshHard!=='function')return;
 const targets=[];
 for(const selector of priority){
  for(const el of root.querySelectorAll(selector)){
   if(targets.length===presets.length)break;
   if(!eligible(el)||targets.some(other=>other===el||other.contains(el)||el.contains(other)))continue;
   targets.push(el);
  }
 }
 if(!targets.length)return;
 targets.sort((a,b)=>a===b?0:a.compareDocumentPosition(b)&4?-1:1);
 targets.forEach((el,index)=>{
  // Coprime step interleaves families, without wrapping or repeating a preset.
  const preset=presets[(index*37)%presets.length];
  el.dataset.pzAosPreset='pz-'+preset.name;
  el.style.setProperty('--pz-aos-from',preset.transform);
  el.style.setProperty('--pz-aos-origin',preset.origin);
  el.style.setProperty('--pz-aos-clip-from',preset.clipFrom);
  el.style.setProperty('--pz-aos-clip-to',preset.clipTo);
  el.style.setProperty('--pz-aos-blur',preset.blur);
 });
 const sync=()=>{
  for(const el of targets){
   const rendered=!el.closest('[hidden]')&&el.getClientRects().length>0&&(!el.closest('details:not([open])')||el.matches('details'));
   if(rendered){
    el.setAttribute('data-aos',el.dataset.pzAosPreset);
   }else if(el.hasAttribute('data-aos')){
    el.removeAttribute('data-aos');
    el.classList.remove('aos-init','aos-animate');
   }
  }
 };
 const reduced=window.matchMedia('(prefers-reduced-motion: reduce)');
 const paused=()=>reduced.matches||document.body.classList.contains('pz-motion-paused');
 const finishActive=()=>{if(paused()||document.hidden)targets.filter(el=>el.classList.contains('aos-animate')).forEach(el=>el.classList.add('pz-aos-complete'));};
 root.addEventListener('animationend',event=>{
  if(event.animationName==='pz-aos-reveal'&&event.target.dataset.pzAosPreset)event.target.classList.add('pz-aos-complete');
 });
 root.addEventListener('focusin',event=>event.target.closest('[data-pz-aos-preset]')?.classList.add('pz-aos-complete'));
 sync();
 try{
  AOS.init({once:true,offset:28,duration:600,delay:0,easing:'ease-out',disableMutationObserver:true});
  document.body.classList.add('pz-aos-ready');
  finishActive();
 }catch(error){
  targets.forEach(el=>{el.removeAttribute('data-aos');el.classList.remove('aos-init','aos-animate');});
  return;
 }
 let frame=0;
 const refresh=()=>{
  if(frame)return;
  frame=requestAnimationFrame(()=>{
   frame=0;sync();AOS.refreshHard();finishActive();
  });
 };
 window.addEventListener('load',refresh,{once:true});
 document.addEventListener('pz:content-change',refresh);
 root.addEventListener('toggle',refresh,true);
 reduced.addEventListener?.('change',finishActive);
 document.addEventListener('visibilitychange',finishActive);
 document.querySelectorAll('[data-pz-motion-toggle]').forEach(button=>button.addEventListener('click',()=>requestAnimationFrame(finishActive)));
})();
