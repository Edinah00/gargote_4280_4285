const temporisateursRecherche = new WeakMap();
const cleRechercheRetour = 'gargoteRechercheRetour';

function afficherEtatReseau() {
    let bandeau = document.getElementById('etat-reseau');
    if (!bandeau) {
        bandeau = document.createElement('div');
        bandeau.id = 'etat-reseau';
        bandeau.className = 'network-message';
        bandeau.setAttribute('role', 'status');
        bandeau.setAttribute('aria-live', 'polite');
        document.body.prepend(bandeau);
    }
    bandeau.textContent = navigator.onLine
        ? 'Connexion rétablie. Vous pouvez réessayer les envois en attente.'
        : 'Vous êtes hors connexion. Les formulaires restent ouverts et peuvent être réessayés.';
    bandeau.hidden = navigator.onLine;
}

window.addEventListener('offline', afficherEtatReseau);
window.addEventListener('online', afficherEtatReseau);
window.addEventListener('DOMContentLoaded', afficherEtatReseau);

document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() !== 'post' || form.dataset.nativeSubmit === 'true') return;
    event.preventDefault();
    const contenu = new FormData(form);
    const precedent = form.nextElementSibling;
    if (precedent && precedent.classList.contains('network-message')) precedent.remove();
    const message = document.createElement('div');
    message.className = 'network-message';
    message.setAttribute('role', 'status');
    message.setAttribute('aria-live', 'polite');
    form.insertAdjacentElement('afterend', message);

    const envoyer = async () => {
        if (!navigator.onLine) {
            message.replaceChildren(document.createTextNode('Aucune connexion. Vos saisies sont conservées dans ce formulaire. '));
            const bouton = document.createElement('button');
            bouton.type = 'button'; bouton.textContent = 'Réessayer'; bouton.disabled = true;
            message.append(bouton);
            window.addEventListener('online', function activerBouton() { bouton.disabled = false; window.removeEventListener('online', activerBouton); }, { once: true });
            bouton.addEventListener('click', envoyer, { once: true });
            return;
        }
        const boutonEnvoyer = form.querySelector('button[type="submit"]');
        if (boutonEnvoyer) boutonEnvoyer.disabled = true;
        message.textContent = 'Envoi en cours…';
        try {
            const reponse = await fetch(form.action, { method: 'POST', body: contenu, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (reponse.redirected) {
                window.location.assign(reponse.url);
                return;
            }
            if (reponse.ok) {
                window.location.assign(reponse.url || form.action);
                return;
            }
            throw new Error('Le serveur n’a pas confirmé l’envoi. Vos saisies sont conservées.');
        } catch (erreur) {
            if (boutonEnvoyer) boutonEnvoyer.disabled = false;
            message.replaceChildren(document.createTextNode((erreur.message || 'La connexion a échoué.') + ' '));
            const bouton = document.createElement('button'); bouton.type = 'button'; bouton.textContent = 'Réessayer';
            bouton.addEventListener('click', envoyer);
            message.append(bouton);
        }
    };
    envoyer();
});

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
