(() => {
 const backdrop=document.getElementById('leadModalBackdrop'),form=document.getElementById('leadCaptureForm');
 if(!backdrop||!form)return;
 const name=document.getElementById('leadName'), purpose=document.getElementById('leadPurpose'), btn=document.getElementById('leadSubmitButton'), status=document.getElementById('leadFormSuccess');
 let previous=null,busy=false;
 const close=()=>{backdrop.classList.remove('open');backdrop.setAttribute('aria-hidden','true');document.body.classList.remove('lead-modal-open');if(previous?.getClientRects().length)previous.focus();else document.querySelector('[data-pz-eng-open-planner], [data-pz-eng-open-offer]')?.focus();};
 const open=el=>{previous=el;if(purpose && el.dataset.leadPurpose && [...purpose.options].some(o=>o.value===el.dataset.leadPurpose))purpose.value=el.dataset.leadPurpose;backdrop.classList.add('open');backdrop.setAttribute('aria-hidden','false');document.body.classList.add('lead-modal-open');name?.focus();};
 document.querySelectorAll('a[href="#contact"],a[href="#contact-prep"],[data-open-lead]').forEach(el=>el.addEventListener('click',e=>{e.preventDefault();open(el);}));
 document.getElementById('leadModalClose')?.addEventListener('click',close);
 backdrop.addEventListener('click',e=>{if(e.target===backdrop)close();});
 document.addEventListener('keydown',e=>{if(!backdrop.classList.contains('open'))return;if(e.key==='Escape')close();if(e.key==='Tab'){const items=[...backdrop.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]),select:not([disabled])')];if(!items.length)return;const first=items[0],last=items[items.length-1];if(e.shiftKey&&(document.activeElement===first||!backdrop.contains(document.activeElement))){e.preventDefault();last.focus();}else if(!e.shiftKey&&(document.activeElement===last||!backdrop.contains(document.activeElement))){e.preventDefault();first.focus();}}});
 form.addEventListener('submit',async e=>{
  e.preventDefault();form.classList.add('pz-submitted');if(busy||!form.reportValidity())return;busy=true;
  const original=btn.innerHTML;btn.disabled=true;btn.textContent='Sending request…';form.setAttribute('aria-busy','true');status.classList.remove('show','error');status.textContent='';
  const controller=new AbortController();const timeout=setTimeout(()=>controller.abort(),15000);
  try{const response=await fetch(form.action,{method:'POST',credentials:'same-origin',headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':form.querySelector('[name="_token"]').value},body:new FormData(form),signal:controller.signal});const data=await response.json().catch(()=>null);
   if(!response.ok||!data)throw Error(data?.errors?Object.values(data.errors).flat().join(' '):data?.message||'Unable to send. Please try again.');
   status.textContent=data.message||'Thank you! Your enquiry has been received.';status.classList.add('show');form.reset();
   if(data.created===true && typeof window.gtag==='function'){try{if(form.dataset.googleAds&&form.dataset.googleAdsLabel)window.gtag('event','conversion',{send_to:form.dataset.googleAds+'/'+form.dataset.googleAdsLabel});if(form.dataset.googleAnalytics)window.gtag('event','generate_lead',{send_to:form.dataset.googleAnalytics,event_category:'engagement',event_label:'website_lead_form'});}catch(_){}}
  }catch(err){status.textContent=err.name==='AbortError'?'The response timed out. Check your connection before retrying.':err.message||'Unable to send. Please try again.';status.classList.add('show','error');}
  finally{clearTimeout(timeout);busy=false;btn.disabled=false;btn.innerHTML=original;form.removeAttribute('aria-busy');}
 });
})();