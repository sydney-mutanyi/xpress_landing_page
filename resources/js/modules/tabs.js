/**
 * Accessible product showcase tabs.
 */
document.querySelectorAll('[data-tabs]').forEach((tablist) => {
    const buttons = Array.from(tablist.querySelectorAll('[role="tab"]'));
    const panels = buttons
        .map((button) => document.getElementById(button.getAttribute('aria-controls')))
        .filter(Boolean);

    if (buttons.length === 0) {
        return;
    }

    const activate = (button, moveFocus = false) => {
        buttons.forEach((candidate) => {
            const selected = candidate === button;
            candidate.setAttribute('aria-selected', String(selected));
            candidate.setAttribute('tabindex', selected ? '0' : '-1');
        });

        panels.forEach((panel) => {
            panel.hidden = panel.id !== button.getAttribute('aria-controls');
        });

        if (moveFocus) {
            button.focus();
        }
    };

    buttons.forEach((button, index) => {
        button.addEventListener('click', () => activate(button));

        button.addEventListener('keydown', (event) => {
            const keys = ['ArrowRight', 'ArrowLeft', 'Home', 'End'];

            if (!keys.includes(event.key)) {
                return;
            }

            event.preventDefault();

            let nextIndex = index;

            if (event.key === 'ArrowRight') {
                nextIndex = (index + 1) % buttons.length;
            } else if (event.key === 'ArrowLeft') {
                nextIndex = (index - 1 + buttons.length) % buttons.length;
            } else if (event.key === 'Home') {
                nextIndex = 0;
            } else if (event.key === 'End') {
                nextIndex = buttons.length - 1;
            }

            activate(buttons[nextIndex], true);
        });
    });

    const initial = buttons.find((button) => button.getAttribute('aria-selected') === 'true') ?? buttons[0];
    activate(initial);
});
