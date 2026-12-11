const temporisateursRecherche = new WeakMap();
const cleRechercheRetour = 'gargoteRechercheRetour';

document.addEventListener('input', function (event) {
    const champ = event.target;
    if (!(champ instanceof HTMLInputElement) || !champ.matches('[data-recherche-auto]')) return;
    const formulaire = champ.form;
    if (!formulaire || formulaire.method.toLowerCase() !== 'get') return;

    window.clearTimeout(temporisateursRecherche.get(champ));
    temporisateursRecherche.set(champ, window.setTimeout(function () {
        try {
            sessionStorage.setItem(cleRechercheRetour, JSON.stringify({
                chemin: window.location.pathname,
                nom: champ.name,
                debut: champ.selectionStart,
                fin: champ.selectionEnd
            }));
        } catch (erreur) {
            // La recherche reste utilisable même si le stockage de session est indisponible.
        }
        if (typeof formulaire.requestSubmit === 'function') formulaire.requestSubmit();
        else formulaire.submit();
    }, 400));
});

document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    form.querySelectorAll('[data-recherche-auto]').forEach(function (champ) {
        window.clearTimeout(temporisateursRecherche.get(champ));
    });

    window.setTimeout(function () {
        if (event.defaultPrevented) return;

        const bouton = form.querySelector('button[type="submit"], input[type="submit"]');
        if (bouton) {
            bouton.dataset.envoiEnCours = 'true';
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
    document.querySelectorAll('[data-envoi-en-cours="true"]').forEach(function (bouton) {
        bouton.disabled = false;
        if (bouton instanceof HTMLButtonElement && bouton.dataset.texteInitial !== undefined) {
            bouton.textContent = bouton.dataset.texteInitial;
            delete bouton.dataset.texteInitial;
        } else if (bouton instanceof HTMLInputElement && bouton.dataset.texteInitial !== undefined) {
            bouton.value = bouton.dataset.texteInitial;
            delete bouton.dataset.texteInitial;
        }
        delete bouton.dataset.envoiEnCours;
    });

    try {
        const retour = JSON.parse(sessionStorage.getItem(cleRechercheRetour) || 'null');
        if (!retour) return;
        sessionStorage.removeItem(cleRechercheRetour);
        if (retour.chemin !== window.location.pathname) return;
        const champ = Array.from(document.querySelectorAll('[data-recherche-auto]')).find(function (element) {
            return element.name === retour.nom;
        });
        if (!champ) return;
        champ.focus();
        if (typeof champ.setSelectionRange === 'function') {
            const longueur = champ.value.length;
            champ.setSelectionRange(Math.min(retour.debut ?? longueur, longueur), Math.min(retour.fin ?? longueur, longueur));
        }
    } catch (erreur) {
        // Le stockage peut être désactivé par le navigateur.
    }
});
