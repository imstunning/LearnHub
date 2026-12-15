'use strict';
// Development-only visual demo. No answers, requests or persistence.
document.addEventListener('DOMContentLoaded',()=>{
 const status=document.getElementById('lh-demo-status');
 document.getElementById('lh-demo-action')?.addEventListener('click',()=>{status.textContent='Tombol berhasil ditekan (demo lokal).'});
 document.getElementById('lh-demo-reset')?.addEventListener('click',()=>{status.textContent='Contoh respons lokal.';document.getElementById('lh-demo-input').value='';});
 const choices=[...document.querySelectorAll('.lh-choice')];
 choices.forEach(b=>b.addEventListener('click',()=>{choices.forEach(c=>c.setAttribute('aria-pressed',String(c===b)));document.getElementById('lh-choice-status').textContent='Pilihan: '+b.getAttribute('aria-label');}));
});
