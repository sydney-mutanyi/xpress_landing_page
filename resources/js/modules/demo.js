/**
 * Hero phone demo: cycles through buying a package. Visitors can pick a step,
 * and it pauses while they point at it. It never autoplays with reduced motion.
 */
const demo = document.querySelector('[data-demo]');

if (demo) {
    const screens = Array.from(demo.querySelectorAll('[data-demo-screen]'));
    const steps = Array.from(demo.querySelectorAll('[data-demo-step]'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0;
    let timer = null;

    const show = (index) => {
        current = index;
        screens.forEach((screen, i) => screen.classList.toggle('is-active', i === index));
        steps.forEach((step, i) => step.setAttribute('aria-pressed', String(i === index)));
    };

    const stop = () => clearInterval(timer);

    const play = () => {
        stop();

        if (!reducedMotion) {
            timer = setInterval(() => show((current + 1) % screens.length), 3200);
        }
    };

    steps.forEach((step, index) => {
        step.addEventListener('click', () => {
            show(index);
            stop();
        });
    });

    demo.addEventListener('pointerenter', stop);
    demo.addEventListener('pointerleave', play);

    show(0);
    play();
}
