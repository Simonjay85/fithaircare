jQuery(function(){
 const root=document.querySelector('.fit-edition');
 if (!root) return;
 const photo=root.querySelector('.fe-photo'),zoom=root.querySelector('dialog');
 if(photo) {
  const strip=root.querySelectorAll('.fe-strip button');
  for(const b of strip)b.onclick=()=>{
   strip.forEach(x=>x.setAttribute('aria-pressed',x===b));
   const img=b.querySelector('img').cloneNode();img.loading='eager';
   photo.querySelector('img').replaceWith(img);
  };
  photo.onclick=()=>{
   zoom.querySelector('img')?.remove();
   zoom.append(photo.querySelector('img').cloneNode());
   zoom.showModal();
  };
  zoom.onclick=()=>zoom.close();
 }
 const sel=root.querySelector('select[name=attribute_pa_dong]');
 if(sel && root.querySelectorAll('.variations select').length===1 && window.jQuery?.fn.wc_variation_form) {
  const box=root.querySelector('.fe-choices'),wrap=box.querySelector('.fe-options');
  const buttons=[...sel.options].filter(o=>o.value).map(o=>{
   const b=document.createElement('button');b.type='button';b.value=o.value;
   b.textContent=({ginger:'Gừng · Ginger',oudwood:'Trầm · Oudwood'})[o.value]||o.text;
   b.onclick=()=>window.jQuery(sel).val(b.value).trigger('change');
   wrap.append(b);return b;
  });
  if(buttons.length){
   box.hidden=false; sel.closest('table').hidden=true;
   const update=()=>buttons.forEach(b=>{
    b.setAttribute('aria-pressed',sel.value===b.value);
    const option=[...sel.options].find(o=>o.value===b.value);
    b.disabled=!option||option.disabled;
   });
   window.jQuery(sel.form).on('woocommerce_update_variation_values reset_data found_variation change',update);
   update();
  }
 }
 const article=root.querySelector('.fe-text');
 if(article){
  const nav=root.querySelector('aside nav'),bar=root.querySelector('.fe-progress');
  const links=[...article.querySelectorAll('h2')].map((h,i)=>{
   h.id ||= 'fit-section-'+i;
   const a=document.createElement('a');a.textContent=h.textContent;a.href='#'+h.id;
   nav.append(a);return [a,h];
  });
  if(links.length)nav.insertAdjacentHTML('afterbegin','<small>TRONG BÀI VIẾT</small>');
  const tick=()=>{
   const active=links.filter(([,h])=>h.getBoundingClientRect().top<180).pop()||links[0];
   links.forEach(pair=>pair[0].classList.toggle('active',pair===active));
   bar.style.transform='scaleX('+Math.min(1,Math.max(0,scrollY/Math.max(1,article.getBoundingClientRect().bottom+scrollY-innerHeight*.55)))+')';
  };
  window.addEventListener('scroll',tick,{passive:true});tick();
  const copy=root.querySelector('.fe-copy');
  copy.hidden=false;copy.onclick=async()=>{
   try{await navigator.clipboard.writeText(location.href.split('#')[0]);copy.textContent='Đã sao chép ✓';}
   catch{window.prompt('Sao chép liên kết',location.href);}
  };
 }
});