const $=id=>document.getElementById(id);
function cover(){
  const img=$('book').selectedOptions[0].dataset.img||'img/shelf.svg';
  $('cover').src=img; $('cover').classList.add('pop');
  setTimeout(()=>$('cover').classList.remove('pop'),400);
}
$('book').addEventListener('change',cover); cover();
$('borrowForm').addEventListener('submit',e=>{
  const days=(new Date($('to').value)-new Date($('from').value))/86400000;
  const rules=[
    ['name',$('name').value.trim().length>=3,'الاسم 3 أحرف على الأقل'],
    ['num',/^\d{5,12}$/.test($('num').value.trim()),'الرقم الجامعي من 5 إلى 12 رقمًا إنجليزيًا'],
    ['book',$('book').value!=='','اختر كتابًا'],
    ['from',$('from').value!=='','حدد تاريخ الاستعارة'],
    ['to',days>0&&days<=14,'الإرجاع بعد الاستعارة وخلال 14 يومًا']
  ];
  const errors=[];
  rules.forEach(([id,ok,msg])=>{ $(id).classList.toggle('bad',!ok); if(!ok) errors.push(msg); });
  $('err').textContent=errors.join('، ');
  if(errors.length) e.preventDefault();
});
