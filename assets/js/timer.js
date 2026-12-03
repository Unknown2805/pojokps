// Realtime Digital Timer Engine
function updateTimers() {
    const elements = document.querySelectorAll('.timer-ticker');
    const now = Math.floor(Date.now() / 1000);

    elements.forEach(el => {
        const startTime = parseInt(el.getAttribute('data-start'));
        const jedaDetik = parseInt(el.getAttribute('data-jeda'));
        const isJeda = parseInt(el.getAttribute('data-isjeda'));
        const jedaStart = parseInt(el.getAttribute('data-jedastart'));

        let currentPauseSecs = 0;
        if (isJeda && jedaStart > 0) {
            currentPauseSecs = now - jedaStart;
        }

        const effectiveSecs = Math.max(0, now - startTime - jedaDetik - currentPauseSecs);

        const hrs = Math.floor(effectiveSecs / 3600).toString().padStart(2, '0');
        const mins = Math.floor((effectiveSecs % 3600) / 60).toString().padStart(2, '0');
        const secs = (effectiveSecs % 60).toString().padStart(2, '0');

        el.textContent = `${hrs}:${mins}:${secs}`;
    });
}

setInterval(updateTimers, 1000);
