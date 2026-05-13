// scale.js - simple button-only scaling widget
(function(){
    const STORAGE_KEY = 'site_scale_v1';
    const MIN = 0.6, MAX = 1.6, STEP = 0.05;

    function clamp(v){ return Math.min(MAX, Math.max(MIN, v)); }
    function getStored(){ try{ const v = parseFloat(localStorage.getItem(STORAGE_KEY)); return isNaN(v) ? 1 : v; } catch(e){ return 1; } }
    function setStored(v){ try{ localStorage.setItem(STORAGE_KEY, String(v)); } catch(e){} }

    function applyScale(v){
        v = clamp(v);
        document.documentElement.style.fontSize = (v * 100) + '%';
        const lbl = document.querySelector('.site-scale-widget .scale-label');
        if (lbl) lbl.textContent = Math.round(v * 100) + '%';
        setStored(v);
    }

    function buildWidget(start){
        if (document.querySelector('.site-scale-widget')) return;

        const w = document.createElement('div');
        w.className = 'site-scale-widget';
        w.innerHTML = `
            <button class="scale-btn" data-action="dec" title="Kurangkan saiz (Ctrl+-)">−</button>
            <div class="scale-label">${Math.round(start * 100)}%</div>
            <button class="scale-btn" data-action="inc" title="Tambah saiz (Ctrl++)">+</button>
            <button class="scale-btn reset" data-action="reset" title="Set semula (Ctrl+0)">R</button>
        `;
        document.body.appendChild(w);

        w.addEventListener('click', function(e){
            const btn = e.target.closest('.scale-btn');
            if (!btn) return;
            const action = btn.getAttribute('data-action');
            let v = getStored();
            if (action === 'inc') v = clamp(v + STEP);
            if (action === 'dec') v = clamp(v - STEP);
            if (action === 'reset') v = 1;
            applyScale(v);
        });
    }

    function init(){
        const start = getStored();
        buildWidget(start);
        applyScale(start);

        // Keyboard shortcuts: Ctrl +/-, Ctrl+0
        window.addEventListener('keydown', function(e){
            if (!e.ctrlKey) return;
            if (e.key === '+' || e.key === '=') { applyScale(clamp(getStored() + STEP)); e.preventDefault(); }
            if (e.key === '-') { applyScale(clamp(getStored() - STEP)); e.preventDefault(); }
            if (e.key === '0') { applyScale(1); e.preventDefault(); }
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();