document.addEventListener('DOMContentLoaded',()=>{
const login=document.getElementById('loginForm');
if(login)login.addEventListener('submit',async e=>{e.preventDefault();const msg=document.getElementById('formMessage');try{const d=await apiPost('auth.php?action=login',Object.fromEntries(new FormData(login)));location.href=d.user.role==='admin'?'admin.php':'advocate.php';}catch(err){msg.textContent=err.message;msg.className='message error';}});
const reg=document.getElementById('registerForm');
if(reg)reg.addEventListener('submit',async e=>{e.preventDefault();const msg=document.getElementById('formMessage');const data=Object.fromEntries(new FormData(reg));data.role='advocate';try{await apiPost('auth.php?action=register',data);location.href='advocate.php';}catch(err){msg.textContent=err.message;msg.className='message error';}});
});