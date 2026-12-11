const books=document.querySelectorAll('.book');
function filter(){
  const q=document.getElementById('search').value.trim().toLowerCase();
  let n=0;
  books.forEach(b=>{
    const ok=b.dataset.title.toLowerCase().includes(q);
    b.classList.toggle('hide',!ok); if(ok) n++;
  });
  document.getElementById('count').textContent = n ? 'عدد النتائج: '+n : 'لا يوجد كتاب بهذا الاسم، جرّب كلمة أخرى.';
}
document.getElementById('search').addEventListener('input',filter);
filter();
