document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    if (!body) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const ambient = document.createElement('div');
    ambient.className = 'occult-ambient';
    body.appendChild(ambient);

    const spark = document.createElement('div');
    spark.className = 'occult-spark';
    body.appendChild(spark);

    const cursorGlow = document.createElement('div');
    cursorGlow.className = 'cursor-glow';
    body.appendChild(cursorGlow);

    const particleLayer = document.createElement('div');
    particleLayer.className = 'particle-layer';
    body.appendChild(particleLayer);

    const setMouseGlow = function (event) {
        const x = (event.clientX / window.innerWidth) * 100;
        const y = (event.clientY / window.innerHeight) * 100;
        document.documentElement.style.setProperty('--mouse-x', x + '%');
        document.documentElement.style.setProperty('--mouse-y', y + '%');
        cursorGlow.style.left = event.clientX + 'px';
        cursorGlow.style.top = event.clientY + 'px';
        cursorGlow.style.opacity = '0.7';
        spark.style.left = event.clientX + 'px';
        spark.style.top = event.clientY + 'px';
        spark.style.opacity = '0.75';
    };

    document.addEventListener('mousemove', setMouseGlow);
    document.addEventListener('mouseleave', function () {
        document.documentElement.style.setProperty('--mouse-x', '50%');
        document.documentElement.style.setProperty('--mouse-y', '50%');
        cursorGlow.style.opacity = '0';
        spark.style.opacity = '0';
    });

    if (!prefersReducedMotion) {
        for (let i = 0; i < 22; i++) {
            const particle = document.createElement('span');
            particle.className = 'ambient-particle';
            particle.style.setProperty('--size', (10 + Math.random() * 8) + 'px');
            particle.style.setProperty('--x', Math.random() * 100 + '%');
            particle.style.setProperty('--y', Math.random() * 100 + '%');
            particle.style.setProperty('--delay', Math.random() * 8 + 's');
            particle.style.setProperty('--drift', (Math.random() * 30 - 15) + 'px');
            particleLayer.appendChild(particle);
        }
    }

    document.querySelectorAll('input, textarea, select').forEach(function (field) {
        field.addEventListener('focus', function () {
            body.classList.add('ritual-active');
        });
        field.addEventListener('blur', function () {
            body.classList.remove('ritual-active');
        });
    });

    document.querySelectorAll('[data-card]').forEach(function (card) {
        card.addEventListener('mousemove', function (event) {
            const rect = card.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width;
            const y = (event.clientY - rect.top) / rect.height;
            const rotateY = (x - 0.5) * 8;
            const rotateX = (0.5 - y) * 8;
            card.style.setProperty('--tilt-y', rotateY + 'deg');
            card.style.setProperty('--tilt-x', rotateX + 'deg');
        });
        card.addEventListener('mouseleave', function () {
            card.style.setProperty('--tilt-y', '0deg');
            card.style.setProperty('--tilt-x', '0deg');
        });
    });

    document.querySelectorAll('button').forEach(function (button) {
        button.addEventListener('mousedown', function (event) {
            button.classList.add('is-pressed');
            const ripple = document.createElement('span');
            ripple.className = 'button-ripple';
            ripple.style.left = (event.offsetX || 0) + 'px';
            ripple.style.top = (event.offsetY || 0) + 'px';
            button.appendChild(ripple);
            setTimeout(function () {
                ripple.remove();
            }, 650);
        });
        button.addEventListener('mouseup', function () {
            button.classList.remove('is-pressed');
        });
        button.addEventListener('mouseleave', function () {
            button.classList.remove('is-pressed');
        });
    });

    const pulseTargets = document.querySelectorAll(
        '.container, .card-registro, .topo-pesquisa, .novo-registro, .registros-antigos, button, input, textarea'
    );

    if (!prefersReducedMotion) {
        setInterval(function () {
            const elements = Array.from(pulseTargets);
            if (!elements.length) return;
            const random = elements[Math.floor(Math.random() * elements.length)];
            if (!random || random.matches(':hover')) return;
            random.classList.remove('flicker-once');
            void random.offsetWidth;
            random.classList.add('flicker-once');
            setTimeout(function () {
                random.classList.remove('flicker-once');
            }, 450);
        }, 3000);
    }
});
