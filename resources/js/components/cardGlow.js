// Pointer light on cards: keeps --glow-x/--glow-y (px) on each [data-glow] at the pointer, for
// the hover styles in components/_package-card.scss.
const cardGlow = () => {
    const cards = document.querySelectorAll('[data-glow]');

    if (!cards.length || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    cards.forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--glow-x', `${(event.clientX - rect.left).toFixed(1)}px`);
            card.style.setProperty('--glow-y', `${(event.clientY - rect.top).toFixed(1)}px`);
        }, { passive: true });
    });
};

export default cardGlow;
