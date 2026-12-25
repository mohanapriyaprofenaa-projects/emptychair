(()=>{
if('IntersectionObserver' in window){const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target);}}));document.querySelectorAll('main section:not(.ec-hero)').forEach(s=>{s.classList.add('ec-reveal');io.observe(s);});}
document.querySelectorAll('.swiper').forEach(el=>new Swiper(el,{spaceBetween:20,grabCursor:true,a11y:true,pagination:{el:el.querySelector('.swiper-pagination'),clickable:true},breakpoints:{576:{slidesPerView:Math.min(2,+el.dataset.slides)},992:{slidesPerView:+el.dataset.slides}}}));
const box=document.getElementById('ecView'); if(!box)return;
const modal=new bootstrap.Modal(box), body=box.querySelector('.modal-body'), title=box.querySelector('.modal-title'), base=body.dataset.base;
const make=(tag,props)=>Object.assign(document.createElement(tag),props);
const show=(t,...nodes)=>{title.textContent=t;body.replaceChildren(...nodes);modal.show();};
box.addEventListener('hidden.bs.modal',()=>body.replaceChildren());
function viewPoster(d){
  const nodes=[make('img',{src:d.poster,alt:d.title,className:'img-fluid'})];
  if(d.on==='1')nodes.push(make('button',{textContent:'Enquire Now',className:'btn ec-btn mt-3',onclick:()=>{
    box.addEventListener('hidden.bs.modal',()=>{const b=make('button',{hidden:true});Object.assign(b.dataset,{enquire:'poster',topic:d.topic});document.body.append(b);b.click();b.remove();},{once:true});
    modal.hide();}}));
  show(d.title,...nodes);
}
function viewVideo(d){
  const src=d.video==='youtube'?`https://www.youtube-nocookie.com/embed/${encodeURIComponent(d.id)}`:`https://www.instagram.com/p/${encodeURIComponent(d.id)}/embed/`;
  show(d.title,make('iframe',{src,title:d.title,allowFullscreen:true,className:'ec-player'}),make('a',{href:d.link,target:'_blank',rel:'noopener',textContent:`Watch on ${d.video==='youtube'?'YouTube':'Instagram'}`,className:'d-block mt-2'}));
}
async function archive(type){
  const search=make('input',{className:'form-control mb-3',placeholder:'Search by title'}), grid=make('div',{className:'ec-grid'}), more=make('button',{textContent:'Load More',className:'btn ec-btn-line mt-3'});
  const cat=make('input',{className:'form-control',placeholder:'Category'}), date=make('input',{className:'form-control',type:'date',ariaLabel:'Date'}), plat=make('select',{className:'form-select',ariaLabel:'Platform'}), bar=make('div',{className:'d-flex flex-wrap gap-2 mb-3'});
  [['','All platforms'],['youtube','YouTube'],['instagram','Instagram']].forEach(([value,textContent])=>plat.append(make('option',{value,textContent})));
  bar.append(cat,date); if(type==='videos')bar.append(plat);
  let offset=0, run=0;
  async function load(reset){
    const mine=++run; if(reset){offset=0;grid.replaceChildren();} more.hidden=true;
    try{
      const r=await fetch(`${base}api/archive.php?type=${type}&offset=${offset}&${new URLSearchParams({q:search.value,category:cat.value,date:date.value,platform:plat.value})}`), d=await r.json();
      if(mine!==run)return; if(!r.ok)throw 0;
      d.items.forEach(x=>{
        const v=type==='videos', b=make('button',{className:'ec-thumb',onclick:()=>v?viewVideo({video:x.platform,id:x.video_id,title:x.title,link:x.video_url}):viewPoster({poster:base+x.image_path,title:x.title,on:String(Number(x.enable_enquiry)),topic:x.session_topic||x.title})});
        b.append(make('img',{src:v?(x.thumbnail?base+x.thumbnail:`https://i.ytimg.com/vi/${x.video_id}/hqdefault.jpg`):base+x.image_path,alt:''}),make('span',{textContent:`${x.title} (${x.publish_at.slice(0,10)})`}));
        grid.append(b);
      });
      offset+=d.items.length; more.hidden=!d.more; if(!offset)grid.textContent='No matching records.';
    }catch{grid.textContent='Could not load the archive. Please try again.';}
  }
  [search,cat,date,plat].forEach(x=>x.oninput=()=>load(true)); more.onclick=()=>load(false);
  show(type==='videos'?'All Videos':'Poster Archive',search,bar,grid,more); load(true);
}
document.addEventListener('click',ev=>{
  const b=ev.target.closest('[data-poster],[data-video],[data-archive]'); if(!b)return;
  b.dataset.archive?archive(b.dataset.archive):b.dataset.poster?viewPoster(b.dataset):viewVideo(b.dataset);
});
})();
