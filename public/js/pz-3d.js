/* Patrozen additive 3D tilt + orbs — 2026-12-21. Additive only. */
(function(){
"use strict";
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var fine=window.matchMedia("(hover: hover) and (pointer: fine)").matches;
/* Decorative floating orbs in hero + quote sections */
if(!reduced){
  [".pz-hero",".pz-quote"].forEach(function(sel,i){
    var s=document.querySelector(sel); if(!s) return;
    var o=document.createElement("div"); o.className="pz-orb"; o.setAttribute("aria-hidden","true");
    var sz=i?260:340;
    o.style.cssText="width:"+sz+"px;height:"+sz+"px;top:"+(i?10:-60)+"px;"+(i?"left:-80px;background:rgba(56,189,248,.5)":"right:-70px;background:rgba(124,92,255,.55)");
    s.appendChild(o);
  });
}
/* Optimization: lazy-load below-fold images lacking loading attr */
document.querySelectorAll("img:not([loading])").forEach(function(img){
  var r=img.getBoundingClientRect();
  if(r.top>window.innerHeight){img.loading="lazy";}
  if(!img.decoding) img.decoding="async";
});
if(reduced||!fine) return;
/* Subtle 3D tilt on cards/panels */
var targets=document.querySelectorAll(".pz-service-panel,.pz-quote-benefits>div,.pz-choices a,[class*='card']");
var count=0;
targets.forEach(function(el){
  if(count>=60||el.closest("form,dialog,nav,header,footer")) return;
  count++; el.classList.add("pz-tilt");
  var raf=null;
  el.addEventListener("pointermove",function(e){
    if(raf) return;
    raf=requestAnimationFrame(function(){
      raf=null;
      var r=el.getBoundingClientRect();
      var x=(e.clientX-r.left)/r.width, y=(e.clientY-r.top)/r.height;
      el.style.setProperty("--pz-mx",(x*100)+"%");
      el.style.setProperty("--pz-my",(y*100)+"%");
      el.style.transform="perspective(900px) rotateX("+((0.5-y)*6).toFixed(2)+"deg) rotateY("+((x-0.5)*6).toFixed(2)+"deg) translateY(-3px)";
    });
  });
  el.addEventListener("pointerleave",function(){el.style.transform="";});
});
/* Hero visual parallax tilt */
var hero=document.querySelector(".pz-hero-reference-visual");
var img=document.querySelector(".pz-hero-support-image");
if(hero&&img){
  hero.addEventListener("pointermove",function(e){
    var r=hero.getBoundingClientRect();
    var x=(e.clientX-r.left)/r.width-0.5, y=(e.clientY-r.top)/r.height-0.5;
    img.style.transform="rotateX("+(-y*5).toFixed(2)+"deg) rotateY("+(x*7).toFixed(2)+"deg) translateZ(12px)";
  });
  hero.addEventListener("pointerleave",function(){img.style.transform="";});
}
})();
