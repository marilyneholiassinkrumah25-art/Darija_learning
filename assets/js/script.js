/* ============================================================
   DARIJA LEARNING — Interactions JavaScript
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {
    /* ----------------------------------------------------------
       Menu mobile
       ---------------------------------------------------------- */
    const navToggle = document.querySelector('.nav-toggle');
    const nav = document.getElementById('main-nav');

    if (navToggle && nav) {
        navToggle.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            navToggle.setAttribute('aria-label', isOpen ? 'Fermer le menu' : 'Ouvrir le menu');
        });

        nav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                nav.classList.remove('open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                nav.classList.remove('open');
                navToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ----------------------------------------------------------
       Prononciation arabe (synthèse vocale du navigateur)
       ---------------------------------------------------------- */
    const speak = (text, button) => {
        if (!('speechSynthesis' in window)) {
            window.alert('Votre navigateur ne prend pas en charge la synthèse vocale.');
            return;
        }

        window.speechSynthesis.cancel();

        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'ar-MA';
        utterance.rate = 0.82;
        utterance.pitch = 1;

        if (button) {
            button.classList.add('is-speaking');
            utterance.onend = () => button.classList.remove('is-speaking');
            utterance.onerror = () => button.classList.remove('is-speaking');
        }

        window.speechSynthesis.speak(utterance);
    };

    document.querySelectorAll('[data-speak]').forEach((button) => {
        button.addEventListener('click', () => {
            speak(button.dataset.speak || '', button);
        });
    });

    /* ----------------------------------------------------------
       Quiz : mise en évidence de la réponse choisie
       ---------------------------------------------------------- */
    const radios = document.querySelectorAll('.option input[type="radio"]');

    radios.forEach((radio) => {
        radio.addEventListener('change', () => {
            const group = document.getElementsByName(radio.name);

            Array.from(group).forEach((input) => {
                const label = input.closest('.option');
                if (label) {
                    label.classList.toggle('selected', input.checked);
                }
            });
        });
    });

    /* ----------------------------------------------------------
       Messages flash : disparition progressive
       ---------------------------------------------------------- */
    const alerts = document.querySelectorAll('.alert');

    if (alerts.length > 0) {
        window.setTimeout(() => {
            alerts.forEach((alert) => alert.classList.add('fade'));
        }, 6000);
    }

    /* ----------------------------------------------------------
       Inscription : vérification de la confirmation du mot de passe
       ---------------------------------------------------------- */
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirm');
    const passwordError = document.getElementById('password-error');

    if (password && passwordConfirm) {
        const validate = () => {
            const mismatch = passwordConfirm.value !== '' && password.value !== passwordConfirm.value;

            if (passwordError) {
                passwordError.hidden = !mismatch;
            }

            passwordConfirm.setCustomValidity(
                mismatch ? 'Les mots de passe ne correspondent pas.' : ''
            );
        };

        password.addEventListener('input', validate);
        passwordConfirm.addEventListener('input', validate);
    }

    /* ----------------------------------------------------------
       Profil : confirmation du nouveau mot de passe
       ---------------------------------------------------------- */
    const newPassword = document.getElementById('new_password');
    const newPasswordConfirm = document.getElementById('new_password_confirm');

    if (newPassword && newPasswordConfirm) {
        const validateNew = () => {
            const mismatch = newPasswordConfirm.value !== '' && newPassword.value !== newPasswordConfirm.value;

            newPasswordConfirm.setCustomValidity(
                mismatch ? 'Les nouveaux mots de passe ne correspondent pas.' : ''
            );
        };

        newPassword.addEventListener('input', validateNew);
        newPasswordConfirm.addEventListener('input', validateNew);
    }
});
