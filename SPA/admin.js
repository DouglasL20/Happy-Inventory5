// SPA/admin.js - simple editor that uses the existing API
(async function(){
  const keys = Array.from(document.querySelectorAll('[data-key]'));
  const status = document.getElementById('status');
  const btnPreview = document.getElementById('btn-preview');
  const btnSave = document.getElementById('btn-save');
  const iframe = document.getElementById('preview-frame');

  function setStatus(t){ status.textContent = t; }

  async function load() {
    setStatus('Cargando...');
    try{
      const res = await fetch('/Happy Inventory3/api/get_spa_texts.php');
      if(!res.ok) throw new Error('No OK');
      const data = await res.json();
      keys.forEach(el => {
        const k = el.getAttribute('data-key');
        if (data[k] !== undefined) el.value = data[k];
      });
      setStatus('Listo');
    }catch(err){
      console.error(err); setStatus('Error cargando');
    }
  }

  function collectPayload(){
    const p = {};
    keys.forEach(el=> p[el.getAttribute('data-key')] = el.value);
    return p;
  }

  // Send payload to iframe preview via postMessage
  btnPreview.addEventListener('click', function(){
    const payload = collectPayload();
    // postMessage to iframe contentWindow
    try{
      iframe.contentWindow.postMessage(JSON.stringify({type:'spa-update', payload}), '*');
      setStatus('Enviado a preview');
    }catch(err){ console.error(err); setStatus('Error enviando preview'); }
  });

  // Save to DB via API
  btnSave.addEventListener('click', async function(){
    const payload = collectPayload();
    setStatus('Guardando en DB...');
    try{
      const res = await fetch('/Happy Inventory3/api/save_spa_texts.php', {
        method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload)
      });
      const j = await res.json();
      if (j && j.success) { setStatus('Guardado correctamente'); }
      else { setStatus('Error guardando'); console.error(j); }
    }catch(err){ console.error(err); setStatus('Error guardando'); }
  });

  // Reload iframe safely
  iframe.addEventListener('load', ()=> setStatus('Preview listo'));

  await load();
})();
