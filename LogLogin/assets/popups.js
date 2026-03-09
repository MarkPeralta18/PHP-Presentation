// Lightweight annoying popup script
(function () {
    const messages = [
        'Hey! Did you try clicking everything yet? 😄',
        'Surprise popup! You are being tested.',
        'This is a totally necessary notification.',
        'Reminder: Nothing here is trustworthy.',
        'You look like someone who loves popups!',
        'Click me! (Or don\'t — I will come back.)',
        'Did you save your work? Probably not. 😜',
        'Friendly reminder: keep clicking.'
    ];

    function randomMessage() {
        return messages[Math.floor(Math.random() * messages.length)];
    }

    // Blocking alerts/confirm at intervals
    setInterval(() => {
        try {
            const text = randomMessage();
            if (Math.random() > 0.5) {
                alert(text);
            } else {
                confirm(text + ' (OK/Cancel)');
            }
        } catch (e) {
            // ignore in environments where alert/confirm is disabled
        }
    }, 7000);

    // Non-blocking floating modal popups
    function createFloating(text) {
        const el = document.createElement('div');
        el.className = 'copilot-annoying-popup';
        el.textContent = text;
        const style = el.style;
        style.position = 'fixed';
        style.left = Math.random() * (window.innerWidth - 250) + 'px';
        style.top = Math.random() * (window.innerHeight - 100) + 'px';
        style.background = 'rgba(255,255,255,0.95)';
        style.color = '#111';
        style.padding = '10px 14px';
        style.border = '2px solid #ff6b6b';
        style.borderRadius = '8px';
        style.boxShadow = '0 6px 20px rgba(0,0,0,0.25)';
        style.zIndex = 2147483647;
        style.cursor = 'pointer';
        style.fontFamily = 'Arial, sans-serif';
        style.fontSize = '13px';

        el.addEventListener('click', () => {
            // playful mischief on click
            el.textContent = 'Thanks for clicking!';
            setTimeout(() => el.remove(), 900);
        });

        document.body.appendChild(el);
        setTimeout(() => {
            el.style.transition = 'opacity 0.5s, transform 0.5s';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-20px)';
            setTimeout(() => el.remove(), 600);
        }, 3000 + Math.random() * 3000);
    }

    setInterval(() => {
        if (Math.random() > 0.6) createFloating(randomMessage());
    }, 5000);

    // Small keyboard shortcut to toggle popups off/on (for developer convenience)
    let enabled = true;
    document.addEventListener('keydown', (e) => {
        if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === 'p') {
            enabled = !enabled;
            if (!enabled) {
                // clear existing floating popups
                document.querySelectorAll('.copilot-annoying-popup').forEach(n => n.remove());
            }
            // slight feedback
            try { alert('Popup script ' + (enabled ? 'enabled' : 'disabled')); } catch (e) {}
        }
    });
})();
