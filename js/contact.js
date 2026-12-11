const box=document.getElementById('message');
box.addEventListener('input',()=>document.getElementById('chars').textContent=box.value.length+' / 500');
