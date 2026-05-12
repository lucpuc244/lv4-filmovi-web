(function(){
  const boot = document.getElementById('vhsBoot');
  const stat = document.getElementById('vhsStatic');
  const soundBtn = document.getElementById('vhsSound');
  const cmd = document.getElementById('terminalCommand');

  document.documentElement.classList.add('vhs-loading');
  window.addEventListener('load', () => {
    setTimeout(() => {
      if (boot) boot.classList.add('hide');
      document.documentElement.classList.remove('vhs-loading');
    }, 950);
    if (stat) {
      stat.classList.add('burst');
      setTimeout(() => stat.classList.remove('burst'), 650);
    }
  });

  const commands = [
    'SCAN_MOVIES --OK_',
    'DB CONNECTED_',
    'FETCH_POSTERS.EXE_',
    'TRACKING ADJUSTED_',
    'WATCHLIST ONLINE_',
    'GALLERY CACHE READY_',
    'CRT MODE ENABLED_'
  ];
  let i = 0;
  setInterval(() => {
    if (!cmd) return;
    i = (i + 1) % commands.length;
    cmd.textContent = commands[i];
  }, 2600);

  document.querySelectorAll('.poster-thumb, .poster-card-lv4 img, .poster-card img, .preview-card img').forEach((img) => {
    img.addEventListener('mouseenter', () => {
      img.classList.add('poster-glitch');
      setTimeout(() => img.classList.remove('poster-glitch'), 450);
    });
  });

  let hoverAudioEnabled = false;
  let sharedCtx = null;
  function beep(freq=880, duration=0.035){
    try{
      const AudioCtx = window.AudioContext || window.webkitAudioContext;
      if(!AudioCtx) return;
      sharedCtx = sharedCtx || new AudioCtx();
      const now = sharedCtx.currentTime;
      const osc = sharedCtx.createOscillator();
      const gain = sharedCtx.createGain();
      osc.type = 'square';
      osc.frequency.setValueAtTime(freq, now);
      gain.gain.setValueAtTime(0.0001, now);
      gain.gain.exponentialRampToValueAtTime(0.025, now + 0.006);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
      osc.connect(gain); gain.connect(sharedCtx.destination);
      osc.start(now); osc.stop(now + duration);
    }catch(e){}
  }

  function playStartupSound(){
    try{
      const AudioCtx = window.AudioContext || window.webkitAudioContext;
      if(!AudioCtx) return;
      const ctx = sharedCtx || new AudioCtx();
      sharedCtx = ctx;
      const now = ctx.currentTime;
      const notes = [220, 330, 440, 660];
      notes.forEach((freq, idx) => {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = idx % 2 ? 'square' : 'sawtooth';
        osc.frequency.setValueAtTime(freq, now + idx * 0.09);
        gain.gain.setValueAtTime(0.0001, now + idx * 0.09);
        gain.gain.exponentialRampToValueAtTime(0.035, now + idx * 0.09 + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * 0.09 + 0.18);
        osc.connect(gain); gain.connect(ctx.destination);
        osc.start(now + idx * 0.09);
        osc.stop(now + idx * 0.09 + 0.2);
      });
      hoverAudioEnabled = true;
      if(soundBtn) soundBtn.textContent = 'SOUND: ON';
    }catch(e){ if(soundBtn) soundBtn.textContent = 'SOUND: BLOCKED'; }
  }
  if(soundBtn){
    soundBtn.addEventListener('click', playStartupSound, { once:true });
  }
  document.querySelectorAll('a, button, .bar-item, [data-genre]').forEach(el => {
    el.addEventListener('mouseenter', () => { if(hoverAudioEnabled) beep(760, 0.03); });
  });
})();
