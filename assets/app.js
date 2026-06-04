(function () {
    const desktopMotion = window.matchMedia('(hover: hover) and (pointer: fine) and (min-width: 820px)').matches
        && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (desktopMotion) {
        document.documentElement.classList.add('motion-ready');
    }

    const menuButton = document.querySelector('[data-menu-button]');
    const nav = document.querySelector('[data-site-nav]');

    if (menuButton && nav) {
        menuButton.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('is-open');
            document.body.classList.toggle('menu-open', isOpen);
            menuButton.setAttribute('aria-expanded', String(isOpen));
        });

        nav.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                nav.classList.remove('is-open');
                document.body.classList.remove('menu-open');
                menuButton.setAttribute('aria-expanded', 'false');
            }
        });
    }

    const symptomRoot = document.querySelector('[data-symptoms]');
    if (symptomRoot) {
        const tabs = Array.from(symptomRoot.querySelectorAll('[data-symptom-tab]'));
        const panels = Array.from(symptomRoot.querySelectorAll('[data-symptom-panel]'));

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const key = tab.getAttribute('data-symptom-tab');

                tabs.forEach((item) => {
                    const active = item === tab;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-selected', String(active));
                });

                panels.forEach((panel) => {
                    const active = panel.getAttribute('data-symptom-panel') === key;
                    panel.classList.toggle('is-active', active);
                    panel.hidden = !active;
                });
            });
        });
    }

    const staticPagesHost = window.location.hostname.endsWith('github.io');
    const forms = document.querySelectorAll('form');
    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (staticPagesHost) {
                event.preventDefault();

                const existing = form.querySelector('.form-success');
                const message = existing || document.createElement('div');
                message.className = 'form-success';
                message.setAttribute('role', 'status');
                message.textContent = 'На GitHub Pages форма открыта как демо. Для записи позвоните мастеру по номеру +7 (964) 781-59-79.';

                if (!existing) {
                    form.insertBefore(message, form.firstElementChild);
                }

                message.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            const button = form.querySelector('[type="submit"]');
            if (button) {
                button.setAttribute('aria-busy', 'true');
            }
        });
    });
}());
