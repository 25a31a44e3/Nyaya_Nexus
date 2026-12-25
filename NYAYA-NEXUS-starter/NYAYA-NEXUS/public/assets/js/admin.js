let adminCases=[];
document.addEventListener('DOMContentLoaded',async()=>{
try{
const [dash,cases,analytics,logs]=await Promise.all([apiGet('dashboard.php'),apiGet('cases.php'),apiGet('admin.php'),apiGet('admin.php?action=logs')]);
document.getElementById('totalCases').textContent=dash.stats.total;document.getElementById('pendingCases').textContent=dash.stats.pending;document.getElementById('progressCases').textContent=dash.stats.in_progress;document.getElementById('disposedCases').textContent=dash.stats.disposed;
adminCases=cases.cases;renderAdminCases();
document.getElementById('adminSearch').oninput=renderAdminCases;
document.getElementById('auditRows').innerHTML=logs.logs.length?logs.logs.map(x=>`<tr><td>${esc(x.full_name||'System')}</td><td>${esc(x.action)}</td><td>${esc(x.details)}</td><td>${esc(x.created_at)}</td></tr>`).join(''):'<tr><td colspan="4">No activity yet.</td></tr>';
const labels=analytics.by_status.map(x=>x.status),values=analytics.by_status.map(x=>Number(x.total));
if(window.Chart)new Chart(document.getElementById('statusChart'),{type:'doughnut',data:{labels,datasets:[{data:values,backgroundColor:['#d6a85e','#477bb7','#399b78']}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}}}});
const max=Math.max(1,...analytics.by_court.map(x=>Number(x.total)));
document.getElementById('courtBars').innerHTML=analytics.by_court.map(x=>`<div class="bar-row"><span>${esc(x.court_name)}</span><div class="bar-track"><i style="width:${Number(x.total)/max*100}%"></i></div><b>${x.total}</b></div>`).join('')||'No court records yet.';
}catch(e){alert(e.message);}
});
function renderAdminCases(){const q=(document.getElementById('adminSearch').value||'').toLowerCase();const rows=adminCases.filter(c=>[c.case_number,c.title,c.court_name,c.advocate_name].some(v=>String(v).toLowerCase().includes(q)));document.getElementById('adminCaseRows').innerHTML=rows.length?rows.map(c=>`<tr><td>${esc(c.case_number)}</td><td>${esc(c.title)}</td><td>${esc(c.court_name)}</td><td>${esc(c.advocate_name)}</td><td>${statusPill(c.status)}</td><td>${moneyDate(c.next_hearing)}</td></tr>`).join(''):'<tr><td colspan="6">No records found.</td></tr>';}
