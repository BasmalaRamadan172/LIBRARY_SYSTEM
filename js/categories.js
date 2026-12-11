function mark(){
  document.querySelectorAll('section').forEach(s=>s.classList.toggle('active','#'+s.id===location.hash));
}
addEventListener('hashchange',mark); mark();
document.getElementById('up').onclick=()=>scrollTo({top:0,behavior:'smooth'});
