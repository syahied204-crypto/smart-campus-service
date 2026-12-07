const $ = s => document.querySelector(s), badge = $('#badge');
function toast(m) { const d = document.createElement('div'); d.textContent = m; $('#toasts').append(d); setTimeout(() => d.remove(), 6000); }
async function poll() {
  try {
    const d = await (await fetch('api.php')).json();
    d.notif.forEach(n => { if (!window.seen?.has(n.id)) toast(n.message); (window.seen ??= new Set()).add(n.id); });
    badge.hidden = !d.notif.length; badge.textContent = d.notif.length;
    document.querySelectorAll('[data-stat]').forEach(el => el.textContent = d.stats[el.dataset.stat] || 0);
    const max = Math.max(1, ...Object.values(d.stats).map(Number));
    if ($('#bars')) $('#bars').innerHTML = ['Diajukan','Diproses','Selesai','Ditolak'].map(s =>
      `<div class="bar"><i style="width:${(d.stats[s] || 0) / max * 100}%" class="b-${s}"></i><span>${s}</span></div>`).join('');
    d.reqs.forEach(r => { const el = document.querySelector(`[data-req="${r.id}"]`);
      if (el && el.textContent !== r.status) { el.textContent = r.status; el.className = 'st st-' + r.status; } });
  } catch (e) {}
}
$('#bell')?.addEventListener('click', async e => { e.preventDefault(); await fetch('api.php?a=read'); badge.hidden = true; });
poll(); setInterval(poll, 5000);
