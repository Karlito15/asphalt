(function(){
    var loader = document.getElementById('loader');
    var fill = document.getElementById('fill');
    var pct = document.getElementById('pct');
    var MIN_TIME = 2200;            // durée minimale d'affichage (ms)
    var start, value = 0, pageReady = false, finished = false;

    function render(v){
        pct.textContent = Math.round(v);
        fill.style.transform = 'translateY(' + (100 - v) + '%)';
    }

    function tick(now){
        if(finished) return;
        start = start || now;
        var elapsed = now - start;
        // progression simulée : ralentit vers 90 % tant que la page charge
        var target = pageReady ? 100 : Math.min(90, (elapsed / MIN_TIME) * 90);
        if(pageReady && elapsed < MIN_TIME) target = Math.min(100, (elapsed / MIN_TIME) * 100);
        value += (target - value) * 0.12;
        if(target === 100 && value > 99.4) value = 100;
        render(value);
        if(value >= 100 && elapsed >= MIN_TIME){ finish(); return; }
        requestAnimationFrame(tick);
    }

    function finish(){
        finished = true;
        loader.classList.add('done');
        document.body.style.overflow = '';
    }

    function run(){
        finished = false; value = 0; start = 0; pageReady = false;
        render(0);
        loader.classList.remove('done');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(tick);
        if(document.readyState === 'complete') pageReady = true;
        else window.addEventListener('load', function(){ pageReady = true; }, { once:true });
    }

    run();
})();
