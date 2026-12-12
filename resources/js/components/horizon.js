// Home hero horizon. Scrolling brightens the glow and lifts the arc (--scroll,
// 0 to 1, on the stage); a light follows the pointer along the rim while it is near it (--spot,
// 0 to 1, at --spot-x/--spot-y on the arc).
const horizon = () => {
    const stage = document.querySelector('[data-horizon]');
    const arc = document.querySelector('[data-horizon-arc]');

    if (!stage || !arc) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!reduceMotion) {
        let scrollQueued = false;

        // Measured on the stage, which doesn't move, so the lift doesn't feed back into it.
        const updateScroll = () => {
            scrollQueued = false;
            const { top } = stage.getBoundingClientRect();
            const progress = (window.innerHeight - top) / (window.innerHeight * 0.7);
            stage.style.setProperty('--scroll', Math.min(Math.max(progress, 0), 1).toFixed(3));
        };

        window.addEventListener('scroll', () => {
            if (!scrollQueued) {
                scrollQueued = true;
                requestAnimationFrame(updateScroll);
            }
        }, { passive: true });
        window.addEventListener('resize', updateScroll, { passive: true });
        updateScroll();
    }

    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    // How far from the rim (px) the pointer starts lighting it up.
    const reach = 240;
    let pointer = null;
    let pointerQueued = false;

    const updateSpot = () => {
        pointerQueued = false;
        const rect = arc.getBoundingClientRect();
        const radius = rect.width / 2;
        const dx = pointer.x - (rect.left + radius);
        const dy = pointer.y - (rect.top + radius);
        const nearness = 1 - Math.min(Math.abs(Math.hypot(dx, dy) - radius) / reach, 1);
        const angle = Math.atan2(dy, dx);

        arc.style.setProperty('--spot', nearness.toFixed(3));
        arc.style.setProperty('--spot-x', `${(radius + radius * Math.cos(angle)).toFixed(1)}px`);
        arc.style.setProperty('--spot-y', `${(radius + radius * Math.sin(angle)).toFixed(1)}px`);
    };

    document.addEventListener('pointermove', (event) => {
        pointer = { x: event.clientX, y: event.clientY };

        if (!pointerQueued) {
            pointerQueued = true;
            requestAnimationFrame(updateSpot);
        }
    }, { passive: true });

    document.documentElement.addEventListener('pointerleave', () => arc.style.setProperty('--spot', 0));
};

export default horizon;
