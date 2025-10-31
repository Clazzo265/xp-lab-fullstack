// js/xp-tracker-frontend.js
async function jsonFetch(url, opts){ const r = await fetch(url, opts); return await r.json(); }
async function refreshXP(){
  try {
    const res = await jsonFetch('api/get_xp_summary.php');
    if (res.ok) {
      document.getElementById('totalXp').innerText = `XP: ${res.total}`;
      document.getElementById('level').innerText = `Level: ${Math.floor(Math.sqrt(res.total/50))+1}`;
      const ctx = document.getElementById('xpChart').getContext('2d');
      const labels = res.recent.map(r=>new Date(r.created_at).toLocaleString()).reverse();
      const data = res.recent.map(r=>r.amount).reverse();
      window.xpChart && window.xpChart.destroy();
      window.xpChart = new Chart(ctx, { type:'line', data:{labels, datasets:[{label:'XP', data, fill:true, backgroundColor:'rgba(56,189,248,0.12)', borderColor:'rgba(56,189,248,1)'}]}});
      return;
    }
  } catch(e){ console.warn('server xp fetch failed'); }
  // fallback localStorage
  const log = JSON.parse(localStorage.getItem('xp_lab_log_v1')||'[]');
  const total = log.reduce((s,e)=>s+e.amount,0);
  document.getElementById('totalXp').innerText = `XP: ${total}`;
  document.getElementById('level').innerText = `Level: ${Math.floor(Math.sqrt(total/50))+1}`;
}
document.addEventListener('DOMContentLoaded', ()=> {
  document.querySelectorAll('.earn-btn').forEach(btn => btn.addEventListener('click', async ()=>{
    const xp = Number(btn.dataset.xp||0);
    try {
      const res = await fetch('api/record_xp.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:btn.dataset.reason||'manual',amount:xp,reason:btn.innerText})});
      const j = await res.json(); if (j.ok){ refreshXP(); return; }
    } catch(e){}
    const key='xp_lab_log_v1'; const log = JSON.parse(localStorage.getItem(key)||'[]'); log.push({amount:xp,time:Date.now(),reason:btn.innerText}); localStorage.setItem(key, JSON.stringify(log)); refreshXP();
  }));
  refreshXP();
});
