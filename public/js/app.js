document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    window.setTimeout(function () {
        if (event.defaultPrevented) return;

        const bouton = form.querySelector('button[type="submit"], input[type="submit"]');
        if (bouton) {
            if (bouton instanceof HTMLButtonElement) {
                bouton.dataset.texteInitial = bouton.textContent;
                bouton.textContent = 'Envoi en cours…';
            } else {
                bouton.dataset.texteInitial = bouton.value;
                bouton.value = 'Envoi en cours…';
            }
            bouton.disabled = true;
        }
        form.setAttribute('aria-busy', 'true');
    }, 0);
});

window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[aria-busy="true"]').forEach(function (form) {
        form.removeAttribute('aria-busy');
    });
    document.querySelectorAll('button:disabled, input[type="submit"]:disabled').forEach(function (bouton) {
        bouton.disabled = false;
        if (bouton instanceof HTMLButtonElement && bouton.dataset.texteInitial !== undefined) {
            bouton.textContent = bouton.dataset.texteInitial;
            delete bouton.dataset.texteInitial;
        } else if (bouton instanceof HTMLInputElement && bouton.dataset.texteInitial !== undefined) {
            bouton.value = bouton.dataset.texteInitial;
            delete bouton.dataset.texteInitial;
        }
    });
});
