(()=>{
const box=document.getElementById('ecEnquiry'), form=box.querySelector('.ec-form');
const modal=bootstrap.Modal.getOrCreateInstance(box), s=sessionStorage;
const newToken=()=>Array.from(crypto.getRandomValues(new Uint8Array(16)),b=>b.toString(16).padStart(2,'0')).join('');
const open=(type,topic='')=>{form.source_type.value=type;form.session_topic.value=topic;form.token.value||=newToken();modal.show();};
document.addEventListener('click',ev=>{const b=ev.target.closest('[data-enquire]');if(b)open(b.dataset.enquire,b.dataset.topic);});
box.addEventListener('hidden.bs.modal',()=>s.setItem('ecSec','0'));
setInterval(()=>{
  if(s.getItem('ecDone')||document.hidden||document.querySelector('.modal.show')||document.activeElement?.matches('input,textarea,select'))return;
  const n=Number(s.getItem('ecSec')||0)+1; s.setItem('ecSec',n);
  if(n>=EC_WAIT)open('automatic popup');
},1000);
document.querySelectorAll('.ec-form').forEach(form=>form.addEventListener('submit',async ev=>{
  ev.preventDefault(); form.token.value||=newToken(); const out=form.querySelector('.ec-result'); const btn=form.querySelector('button'); btn.disabled=true; out.textContent='Saving…';
  try{
    const r=await fetch(form.action,{method:'POST',body:new FormData(form)}), d=await r.json();
    if(!r.ok)throw new Error(d.error);
    s.setItem('ecDone','1');
    out.textContent=`Saved. Reference ${d.reference}. Open WhatsApp and press Send. `;
    const a=Object.assign(document.createElement('a'),{href:d.whatsapp,target:'_blank',rel:'noopener',textContent:'Continue to WhatsApp',className:'btn ec-btn mt-2'});
    out.append(a); form.token.value=newToken();
  }catch(x){out.textContent=x.message||'Could not submit. Please try again.';}
  btn.disabled=false;
}));
})();
