document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('[data-view]').forEach(btn=>{
    btn.addEventListener('click',()=>{
      const v=btn.getAttribute('data-view');
      document.querySelectorAll('[data-view-panel]').forEach(el=>el.classList.toggle('d-none',el.getAttribute('data-view-panel')!==v));
      document.querySelectorAll('[data-view]').forEach(b=>b.classList.remove('active')); btn.classList.add('active');
    });
  });
  document.querySelectorAll('img[data-alts]').forEach(img=>{
    const alts=JSON.parse(img.dataset.alts||'[]'); let i=0;
    img.addEventListener('error',()=>{ if(i<alts.length){ img.src=alts[i++]; } }, {once:false});
  });
});