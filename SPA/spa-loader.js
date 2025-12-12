// SPA/spa-loader.js
// Carga textos desde `/api/get_spa_texts.php` y los aplica al DOM
(async function(){
    try {
        const res = await fetch('/Happy Inventory3/api/get_spa_texts.php');
        if (!res.ok) return;
        const texts = await res.json();

        // Map keys to selectors
        const mapping = {
            'spa.title': '.TituloPrincipal',
            'spa.hero_title': '.TituloAnimado',
            'spa.hero_span': '.TextoNeon',
            'spa.intro.h3_1': '.IntroTexto h3:nth-of-type(1)',
            'spa.intro.p_1': '.IntroTexto p:nth-of-type(1)',
            'spa.intro.h3_2': '.IntroTexto h3:nth-of-type(2)',
            'spa.intro.p_2': '.IntroTexto p:nth-of-type(2)',
            'spa.button_demo': '.BotonAccionAnimado',
            'spa.feature_1.title': '.GridTarjetas article:nth-of-type(1) h3',
            'spa.feature_1.desc': '.GridTarjetas article:nth-of-type(1) p',
            'spa.feature_2.title': '.GridTarjetas article:nth-of-type(2) h3',
            'spa.feature_2.desc': '.GridTarjetas article:nth-of-type(2) p',
            'spa.feature_3.title': '.GridTarjetas article:nth-of-type(3) h3',
            'spa.feature_3.desc': '.GridTarjetas article:nth-of-type(3) p',
            'spa.feature_4.title': '.GridTarjetas article:nth-of-type(4) h3',
            'spa.feature_4.desc': '.GridTarjetas article:nth-of-type(4) p',
            'spa.demo.title': '.ContenedorFormulario h2',
            'spa.demo.desc': '.ContenedorFormulario .DescripcionDemo',
            'spa.demo.button': '.ContenedorFormulario .BotonNeon',
            'spa.login.title': '.ContenedorLoginSimple h3',
            'spa.login.desc': '.ContenedorLoginSimple .DescripcionLogin',
            'spa.login.button': '.ContenedorLoginSimple .BotonNeonAzulGrande',
            'spa.footer.title': '.ContenidoFooter .TituloFooter',
            'spa.footer.company': '.ContenidoFooter p',
            'spa.footer.copyright': '.ContenidoFooter .Copyright'
        };

        Object.keys(mapping).forEach(key => {
            if (texts[key] !== undefined) {
                const el = document.querySelector(mapping[key]);
                if (el) el.textContent = texts[key];
            }
        });
        // Listen for live updates from admin preview (postMessage)
        window.addEventListener('message', function(e){
            // only accept messages from same origin or from parent
            try {
                const msg = (typeof e.data === 'string') ? JSON.parse(e.data) : e.data;
                if (!msg || !msg.type) return;
                if (msg.type === 'spa-update' && msg.payload) {
                    Object.keys(msg.payload).forEach(k => {
                        const sel = mapping[k];
                        if (!sel) return;
                        const el = document.querySelector(sel);
                        if (el) el.textContent = msg.payload[k];
                    });
                }
            } catch (err) {
                // ignore
            }
        }, false);

    } catch (err) {
        console.error('Error loading SPA texts', err);
    }
})();
