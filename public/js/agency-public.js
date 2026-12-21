/* Progressive enhancement: links and native form POST work without JS. */
document.querySelectorAll('[data-pz-filter]').forEach(group=>{
 const buttons=[...group.querySelectorAll('button[data-value]')];
 const container=document.getElementById(group.dataset.pzFilter);
 if(!container||!buttons.length)return;
 const panels=[...container.querySelectorAll('[data-pz-category]')];
 const select=(value,notify=true)=>{
  buttons.forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.value===value)));
  panels.forEach(p=>{p.hidden=value!=='all'&&p.dataset.pzCategory!==value;});
  if(notify)document.dispatchEvent(new Event('pz:content-change'));
 };
 buttons.forEach(b=>b.addEventListener('click',()=>select(b.dataset.value)));
 group.hidden=false;select(buttons[0].dataset.value,false);
});
document.querySelectorAll('form[data-pz-enquiry]').forEach(form=>{
 const status=form.querySelector('[role="status"]'),button=form.querySelector('button[type="submit"]');
 if(!status||!button)return;
 let busy=false;
 form.addEventListener('submit',async(event)=>{
  event.preventDefault();form.classList.add('pz-submitted');if(busy||!form.reportValidity())return;
  busy=true;button.disabled=true;const original=button.textContent;button.textContent='Sending…';status.textContent='';status.removeAttribute('data-error');
  try{
   const response=await fetch(form.action,{method:'POST',credentials:'same-origin',headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'},body:new FormData(form)});
   const data=await response.json().catch(()=>null);
   if(!response.ok||!data)throw Error(data?.errors?Object.values(data.errors).flat().join(' '):data?.message||'Unable to submit your enquiry. Please try again.');
   status.textContent=data.message||'Your enquiry has been received.';form.reset();
   if(data.created===true && typeof window.gtag==='function'){try{if(form.dataset.googleAds&&form.dataset.googleAdsLabel)window.gtag('event','conversion',{send_to:form.dataset.googleAds+'/'+form.dataset.googleAdsLabel});if(form.dataset.googleAnalytics)window.gtag('event','generate_lead',{send_to:form.dataset.googleAnalytics});}catch(_){}}
  }catch(error){status.dataset.error='true';status.textContent=error.message||'Unable to send. Please try again.';}
  finally{busy=false;button.disabled=false;button.textContent=original;}
 });
});


/* Keep motion optional; no canvas loops or pointer-driven layout reads. */
(()=>{
 const reduced=matchMedia('(prefers-reduced-motion: reduce)');
 const controls=[...document.querySelectorAll('[data-pz-motion-toggle]')];
 let paused=false;
 const sync=()=>{document.body.classList.toggle('pz-motion-paused',paused||reduced.matches);controls.forEach(button=>{button.hidden=reduced.matches;button.setAttribute('aria-pressed',String(paused));button.textContent=paused?'Resume animations':'Pause animations';});};
 controls.forEach(button=>button.addEventListener('click',()=>{paused=!paused;sync();}));
 reduced.addEventListener?.('change',sync);sync();
 if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>entries.forEach(entry=>entry.target.classList.toggle('pz-offscreen',!entry.isIntersecting)));document.querySelectorAll('[data-pz-marquee]').forEach(el=>observer.observe(el));}
})();
/* Client-side discovery and project planning. Nothing is submitted until the visitor sends the form. */
document.querySelectorAll('[data-pz-planner]').forEach(planner=>{
 const service=planner.querySelector('[data-pz-plan-service]'),scope=planner.querySelector('[data-pz-plan-scope]'),features=[...planner.querySelectorAll('[data-pz-plan-feature]')],title=planner.querySelector('[data-pz-plan-title]'),price=planner.querySelector('[data-pz-plan-price]'),summary=planner.querySelector('[data-pz-plan-summary]'),apply=planner.querySelector('[data-pz-plan-apply]');
 if(!service||!scope||!title||!price||!summary||!apply)return;
 const describe=()=>{const selected=features.filter(f=>f.checked).map(f=>f.value);return scope.value+(selected.length?' · '+selected.join(', '):' · Features to be discussed');};
 const update=()=>{const option=service.selectedOptions[0];title.textContent=service.value||'Choose a service';price.textContent=option?.dataset.price?'From '+option.dataset.price:'Request a quote';summary.textContent=service.value?describe():'Choose your requirements to prepare an enquiry.';apply.disabled=!service.value;};
 [service,scope,...features].forEach(el=>el.addEventListener('change',update));update();
 apply.addEventListener('click',()=>{const form=document.querySelector('#project-quote form[data-pz-enquiry]');if(!form)return;const target=form.querySelector('[name="service"]'),message=form.querySelector('[name="message"]');if(target&&[...target.options].some(o=>o.value===service.value)){target.value=service.value;target.dispatchEvent(new Event('change',{bubbles:true}));}if(message){const brief='Project planner: '+service.value+' — '+describe();if(!message.value.includes(brief)){const next=(message.value.trim()?message.value.trim()+'\n\n':'')+brief;if(next.length<=message.maxLength)message.value=next;}}document.getElementById('project-quote')?.scrollIntoView({behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});target?.focus({preventScroll:true});});
});
document.querySelectorAll('[data-pz-directory]').forEach(directory=>{
 const input=directory.querySelector('[data-pz-search]'),status=directory.querySelector('[data-pz-search-status]'),entries=[...directory.querySelectorAll('[data-pz-service-entry]')],more=directory.querySelector('[data-pz-show-more]');if(!input||!status)return;
 const pageSize=Number(directory.dataset.pzPageSize)||entries.length;let expanded=false;
 const filter=(notify=true)=>{const query=input.value.trim().toLowerCase().split(/\s+/).filter(Boolean);const matches=query.length?entries.filter(entry=>query.every(word=>(entry.dataset.pzSearchText || entry.textContent).toLowerCase().includes(word))):entries;const visible=new Set(query.length||expanded?matches:matches.slice(0,pageSize));
 entries.forEach(entry=>{entry.hidden=!visible.has(entry);});status.textContent=matches.length===0?'No matching services — try another search.':visible.size+' of '+matches.length+(query.length?' matching':'')+' services';
 if(more){more.hidden=!!query.length||matches.length<=pageSize;more.setAttribute('aria-expanded',String(expanded));more.textContent=expanded?'Show fewer services':'Show all '+matches.length+' services';}
 if(notify)document.dispatchEvent(new Event('pz:content-change'));
 };
 input.addEventListener('input',()=>filter());more?.addEventListener('click',()=>{expanded=!expanded;filter();});filter(false);
});
document.documentElement.classList.add('pz-interactive-ready');
/* Native checklist, horizontal gallery and comparison controls. */
document.querySelectorAll('[data-pz-checklist]').forEach(checklist=>{
 const items=[...checklist.querySelectorAll('[data-pz-checklist-item]')];
 const label=checklist.querySelector('[data-pz-checklist-label]'),progress=checklist.querySelector('[data-pz-checklist-progress]');
 const ring=checklist.querySelector('[data-pz-chart-ring]'),percent=checklist.querySelector('[data-pz-chart-percent]');
 if(!label||!progress)return;
 const update=()=>{
  const count=items.filter(item=>item.checked).length;
  const fraction=items.length?count/items.length:0;
  progress.max=items.length||1;progress.value=count;label.textContent=count+' of '+items.length+' complete';
  if(ring){const circumference=Number(ring.getAttribute('stroke-dasharray'))||257.61;ring.setAttribute('stroke-dashoffset',String(circumference*(1-fraction)));}
  if(percent)percent.textContent=Math.round(fraction*100)+'%';
 };
 items.forEach(item=>item.addEventListener('change',update));update();
});
document.querySelectorAll('.pz-motion-gallery').forEach(section=>{
 const viewport=section.querySelector('.pz-gallery-viewport');
 const prev=section.querySelector('[data-pz-gallery-prev]'),next=section.querySelector('[data-pz-gallery-next]');
 if(!viewport||!prev||!next)return;
 const reduce=window.matchMedia('(prefers-reduced-motion: reduce)');
 const update=()=>{
  const max=Math.max(0,viewport.scrollWidth-viewport.clientWidth);
  prev.disabled=viewport.scrollLeft<=2;next.disabled=viewport.scrollLeft>=max-2;
 };
 const move=direction=>viewport.scrollBy({left:viewport.clientWidth*.72*direction,behavior:reduce.matches||document.body.classList.contains('pz-motion-paused')?'auto':'smooth'});
 prev.hidden=false;next.hidden=false;
 prev.addEventListener('click',()=>move(-1));next.addEventListener('click',()=>move(1));
 viewport.addEventListener('scroll',update,{passive:true});
 if('ResizeObserver' in window)new ResizeObserver(update).observe(viewport);
 if(!('ResizeObserver' in window))window.addEventListener('resize',update,{passive:true});
});
document.querySelectorAll('.pz-comparison-section').forEach(section=>{
 const comparison=section.querySelector('[data-pz-comparison]'),range=section.querySelector('[data-pz-compare-range]');
 if(!comparison||!range)return;
 const update=()=>comparison.style.setProperty('--pz-compare',range.value+'%');
 const fromPointer=event=>{
  const box=comparison.getBoundingClientRect();
  if(!box.width)return;
  range.value=String(Math.max(0,Math.min(100,(event.clientX-box.left)/box.width*100)));update();
 };
 let pointer=null;
 range.addEventListener('input',update);update();
 comparison.addEventListener('pointerdown',event=>{
  if(!event.isPrimary||event.button!==0)return;
  pointer=event.pointerId;comparison.setPointerCapture?.(pointer);fromPointer(event);
 });
 comparison.addEventListener('pointermove',event=>{if(event.pointerId===pointer)fromPointer(event);});
 for(const name of ['pointerup','pointercancel','lostpointercapture'])comparison.addEventListener(name,event=>{if(event.pointerId===pointer)pointer=null;});
});
