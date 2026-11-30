// assets/slider.js
import noUiSlider from 'nouislider';
import '../vendor/nouislider/dist/nouislider.min.css';

/* 1st Version */
// document.querySelectorAll('[data-slider-target="input"]').forEach((input) => {
//     const min  = Number(input.dataset.min);
//     const max  = Number(input.dataset.max);
//     const step = Number(input.dataset.step);
//
//     const el = document.getElementById(input.id + '-slider') ?? document.getElementById('speed-slider');
//
//     noUiSlider.create(el, {
//         start: [Number(input.value) || min],
//         step: step,
//         connect: [true, false],
//         range: { min, max },
//         tooltips: [{ to: (v) => Math.round(v) }],
//         pips: {
//             mode: 'steps',     // une graduation par pas
//             density: 5,        // petits traits intermédiaires
//             stepped: true,
//         },
//     });
//
//     el.noUiSlider.on('update', (values) => {
//         input.value = Math.round(values[0]);
//     });
// });


/* 2nd Version */
function initSliders() {
    // On récupère tous les blocs slider de la page
    document.querySelectorAll('[data-slider]').forEach((wrapper) => {
        const track = wrapper.querySelector('.slider-track');
        const input = wrapper.querySelector('input');

        // Si ce slider est déjà initialisé, on passe
        if (track.noUiSlider) {
            return;
        }

        // Réglages lus depuis les attributs data-min, data-max, data-step
        const min = Number(wrapper.dataset.min ?? 0);
        const max = Number(wrapper.dataset.max ?? 36);
        const step = Number(wrapper.dataset.step ?? 1);

        // Valeur de départ : celle du champ, sinon le minimum
        const initial = input.value !== '' ? Number(input.value) : min;

        noUiSlider.create(track, {
            start: [initial],
            step: step,
            connect: [true, false],
            range: { min, max },
            tooltips: [{ to: (v) => Math.round(v) }],
            pips: {
                mode: 'steps',
                density: 15,
                stepped: true
            },
        });

        input.value = initial;

        // À chaque déplacement, on copie la valeur dans le champ caché
        track.noUiSlider.on('update', (values) => {
            input.value = Math.round(values[0]);
        });
    });
}

initSliders();
