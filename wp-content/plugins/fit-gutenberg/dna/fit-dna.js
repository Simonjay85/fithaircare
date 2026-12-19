(()=>{for(const quiz of document.querySelectorAll('[data-fit-quiz]')){
 const app=quiz.querySelector('.fit-dna-quiz-app'), steps=[...app.querySelectorAll('[data-quiz-step]')];
 const next=app.querySelector('[data-quiz-next]'), back=app.querySelector('[data-quiz-back]'), label=app.querySelector('[data-step-label]');
 const error=app.querySelector('[data-quiz-error]'), result=app.querySelector('[data-quiz-result]');
 let i=0;
 function render(focus){
   steps.forEach((step,n)=>step.hidden=n!==i);error.hidden=true;result.hidden=i!==3;back.hidden=i===0||i===3;next.hidden=i===3;label.textContent=i===3?'Đã hoàn tất 3 bước':`Bước ${i+1} / 3`;next.textContent=i===2?'Xem gợi ý':'Tiếp tục';
   if(focus)(i===3?result.querySelector('h3'):steps[i].querySelector('legend')).focus({preventScroll:true});
 }
 next.addEventListener('click',()=>{
   if(!steps[i].querySelector(':checked')){error.hidden=false;steps[i].querySelector('input').focus();return;}
   i++;
   if(i===3){
     const where=steps[0].querySelector(':checked').nextElementSibling.textContent;
     const goal=steps[1].querySelector(':checked').value;
     const current=steps[2].querySelector(':checked').value;
     const headings=['Bắt đầu bằng bước làm sạch da đầu','Ưu tiên chăm sóc thân và ngọn tóc','Tìm hiểu bước dưỡng với Keep-Thick'];
     const introductions=['Nếu thói quen hiện tại rất đơn giản, cứ bắt đầu bằng bước gội. Không cần mua cả bộ.','Giữ bước gội nếu đang phù hợp. Nếu đã dùng dầu xả, xem lại cách dùng trước khi đổi sản phẩm.','Xem cách dùng serum trên nhãn và cân nhắc bước dưỡng riêng; không cần thay cả quy trình.'];
     const currentNotes=['Hiện bạn chủ yếu dùng dầu gội.','Bạn đã có dầu gội và dầu xả.','Bạn đang cân nhắc thêm bước dưỡng.'];
     const catalog=[
       ['Active Shampoo','Làm sạch da đầu theo hướng dẫn trên nhãn. Hương Gừng và Trầm là hai lựa chọn để cân nhắc theo sở thích.'],
       ['Active Conditioner','Dùng theo hướng dẫn trên nhãn. Đây là bước chăm sóc thân và ngọn, không phải cách xử lý nguyên nhân tóc thưa.'],
       ['Serum FIT Keep-Thick','Là bước dưỡng tùy chọn. Xem hướng dẫn trên trang sản phẩm và đối chiếu nhãn chai trước khi dùng.']
     ];
     const statuses=[['Bắt đầu','Cân nhắc sau','Tùy chọn'],['Giữ nếu phù hợp','Ưu tiên xem lại','Tùy chọn'],['Giữ nếu phù hợp','Giữ nếu phù hợp','Bước muốn tìm hiểu']];
     const g=Number(goal),c=Number(current);
     result.querySelector('[data-quiz-title]').textContent=headings[g];
     result.querySelector('[data-quiz-copy]').textContent=`Vị trí bạn chọn: ${where}. ${currentNotes[c]} ${introductions[g]}`;
     [...result.querySelectorAll('[data-quiz-card]')].forEach((card,n)=>{
       const status=n===g?statuses[g][n]:(c===1&&n<2?'Giữ nếu phù hợp':c===0&&n===1?'Có thể thêm sau':statuses[g][n]);
       card.dataset.priority=String(n===g);
       card.querySelector('[data-quiz-badge]').textContent=status;
       card.querySelector('[data-quiz-card-title]').textContent=catalog[n][0];
       card.querySelector('[data-quiz-card-copy]').textContent=catalog[n][1];
     });
     const main=result.querySelector('[data-quiz-link]');
     main.href=['/san-pham/active-shampoo/','/san-pham/active-conditioner/','/san-pham/keep-thick/'][g];
     main.textContent=['Xem dầu gội phù hợp với bước gội →','Xem cách dùng dầu xả →','Xem cách dùng Keep-Thick →'][g];
   }
   render(true);
 });
 back.addEventListener('click',()=>{if(i>0){i--;render(true);}});
 app.querySelector('[data-quiz-reset]').addEventListener('click',()=>{app.querySelectorAll('input').forEach(x=>x.checked=false);i=0;render(true);});
 app.addEventListener('change',()=>{error.hidden=true;});
 quiz.querySelector('.fit-dna-quiz-fallback').hidden=true;app.hidden=false;render(false);
}})();
document.querySelectorAll('.fit-dna-routine-items').forEach(list=>list.addEventListener('toggle',event=>{
 const current=event.target;
 if(current.open) for(const item of list.children) if(item!==current) item.open=false;
},true));
document.querySelectorAll('[data-fit-quiz]').forEach(quiz=>{
 const label=quiz.querySelector('[data-step-label]');
 const bars=[...quiz.querySelectorAll('.fit-dna-progress i')];
 const sync=()=>{const index=[...quiz.querySelectorAll('[data-quiz-step]')].findIndex(x=>!x.hidden);bars.forEach((b,i)=>b.classList.toggle('is-filled',index<0||i<=index));};
 if(label){new MutationObserver(sync).observe(label,{childList:true});sync();}
});
document.querySelectorAll('.fit-dna-home .fit-dna-routine-items').forEach((group,k)=>{
 const panels=[...group.querySelectorAll('details')], parent=group.parentElement;
 if(panels.length!==3||!parent)return;
 const nav=document.createElement('div');nav.className='fit-dna-tabs';nav.setAttribute('role','tablist');nav.setAttribute('aria-label','Ba bước chăm sóc tóc');
 const tabs=panels.map((panel,i)=>{
  const btn=document.createElement('button');btn.type='button';btn.setAttribute('role','tab');btn.textContent=panel.querySelector('summary').textContent.trim();btn.id='fit-ritual-tab-'+k+'-'+i;
  panel.id='fit-ritual-panel-'+k+'-'+i;panel.setAttribute('role','tabpanel');panel.setAttribute('aria-labelledby',btn.id);btn.setAttribute('aria-controls',panel.id);nav.append(btn);btn.addEventListener('click',()=>show(i,true));
  btn.addEventListener('keydown',e=>{let at={ArrowLeft:(i+2)%3,ArrowRight:(i+1)%3,Home:0,End:2}[e.key];if(at!==undefined){e.preventDefault();show(at,true);}});return btn;
 });
 function show(active,focus){tabs.forEach((tab,i)=>{tab.tabIndex=i===active?0:-1;tab.setAttribute('aria-selected',String(i===active));panels[i].hidden=i!==active;panels[i].open=i===active;});if(focus)tabs[active].focus({preventScroll:true});}
 parent.insertBefore(nav,group);group.dataset.fitTabs='on';show(2,false);
});
