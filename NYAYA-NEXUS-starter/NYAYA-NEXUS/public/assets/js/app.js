const API = '../api';
let csrfToken = '';
async function getCsrf(){const r=await fetch(`${API}/auth.php?action=csrf`);const d=await r.json();csrfToken=d.token;}
async function apiGet(path){const r=await fetch(`${API}/${path}`,{credentials:'same-origin'});const d=await r.json();if(!r.ok)throw new Error(d.message||'Request failed');return d;}
async function apiPost(path,data){const r=await fetch(`${API}/${path}`,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-Token':csrfToken},body:JSON.stringify(data)});const d=await r.json();if(!r.ok)throw new Error(d.message||'Request failed');return d;}
function esc(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function moneyDate(v){return v?new Date(v+'T00:00:00').toLocaleDateString():'—';}
function statusPill(s){return `<span class="pill ${s==='Disposed'?'green':s==='In Progress'?'blue':'amber'}">${esc(s)}</span>`;}
async function logout(){try{await apiPost('auth.php?action=logout',{});}finally{location.href='login.php';}}
document.addEventListener('DOMContentLoaded',async()=>{try{await getCsrf();const b=document.getElementById('logoutBtn');if(b)b.addEventListener('click',logout);const chip=document.getElementById('userChip');if(chip){const d=await apiGet('auth.php?action=me');if(d.user)chip.textContent=d.user.full_name;}}catch(e){console.error(e);}});
