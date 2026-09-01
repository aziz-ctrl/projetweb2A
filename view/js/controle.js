/**
 * ============================================================
 * EQUIP RENT — Controle de Saisie JavaScript Global
 * Fichier : view/js/controle.js
 * PARTIE 12.5
 *
 * Ce fichier centralise TOUTE la validation cote navigateur.
 * La validation cote serveur PHP reste obligatoire et prioritaire.
 * JavaScript ne remplace JAMAIS la securite PHP.
 * ============================================================
 */

/* ============================================================
   1. FONCTIONS D AFFICHAGE DES ERREURS
   ============================================================ */

/**
 * Affiche un message d erreur sous un champ de formulaire.
 */
function showError(field, message) {
    clearError(field);
    field.classList.add('input-error');
    field.classList.remove('input-success');
    var span = document.createElement('span');
    span.className = 'error-message';
    span.setAttribute('role', 'alert');
    span.textContent = message;
    field.parentNode.insertBefore(span, field.nextSibling);
}

/**
 * Supprime le message d erreur d un champ.
 */
function clearError(field) {
    field.classList.remove('input-error');
    var parent = field.parentNode;
    var sibling = field.nextSibling;
    while (sibling) {
        var next = sibling.nextSibling;
        if (sibling.nodeType === 1 && sibling.classList && sibling.classList.contains('error-message')) {
            parent.removeChild(sibling);
            break;
        }
        sibling = next;
    }
}

/**
 * Supprime toutes les erreurs d un formulaire.
 */
function clearAllErrors(form) {
    var fields = form.querySelectorAll('.input-error, .input-success');
    fields.forEach(function(f) {
        f.classList.remove('input-error');
        f.classList.remove('input-success');
    });
    var messages = form.querySelectorAll('.error-message');
    messages.forEach(function(msg) {
        if (msg.parentNode) msg.parentNode.removeChild(msg);
    });
}

/**
 * Marque un champ comme valide.
 */
function markSuccess(field) {
    field.classList.remove('input-error');
    field.classList.add('input-success');
}

/* ============================================================
   2. FONCTIONS DE VALIDATION
   ============================================================ */

/** Verifie qu une valeur n est pas vide. */
function validateRequired(value) {
    return value !== null && value !== undefined && value.trim().length > 0;
}

/** Valide un nom ou prenom (lettres, accents, espaces, tirets, apostrophes). */
function validateName(value) {
    if (!validateRequired(value)) return false;
    if (value.trim().length < 2 || value.trim().length > 100) return false;
    return /^[a-zA-Z\u00C0-\u017E\s'\-]+$/.test(value.trim());
}

/** Valide une adresse email. */
function validateEmail(value) {
    if (!validateRequired(value)) return false;
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value.trim());
}

/** Valide un mot de passe (longueur minimale). */
function validatePassword(value, minLength) {
    var min = minLength || 6;
    if (!validateRequired(value)) return false;
    return value.length >= min;
}

/** Verifie que deux mots de passe sont identiques. */
function validateConfirmPassword(password, confirm) {
    return password === confirm;
}

/** Valide un numero de telephone. */
function validatePhone(value) {
    if (!validateRequired(value)) return false;
    var cleaned = value.replace(/[\s\-\(\)]/g, '');
    if (!/^[+\d]/.test(cleaned)) return false;
    var digitsOnly = cleaned.replace(/[^\d]/g, '');
    return digitsOnly.length >= 7 && digitsOnly.length <= 15;
}

/** Valide qu une valeur est un nombre valide. */
function validateNumber(value) {
    if (!validateRequired(value)) return false;
    var num = parseFloat(value.trim().replace(',', '.'));
    return !isNaN(num) && isFinite(num);
}

/** Valide qu une valeur est un entier. */
function validateInteger(value) {
    if (!validateRequired(value)) return false;
    return /^-?\d+$/.test(value.trim());
}

/** Valide qu une valeur est un nombre positif ou nul (>= 0). */
function validatePositiveNumber(value) {
    if (!validateNumber(value)) return false;
    return parseFloat(value.trim().replace(',', '.')) >= 0;
}

/** Valide qu une valeur est un entier positif ou nul (>= 0). */
function validatePositiveInteger(value) {
    if (!validateInteger(value)) return false;
    return parseInt(value.trim(), 10) >= 0;
}

/** Valide un prix : nombre >= 0, au plus 2 decimales. */
function validatePrice(value) {
    if (!validateRequired(value)) return false;
    var normalized = value.trim().replace(',', '.');
    if (!/^\d+(\.\d{1,2})?$/.test(normalized)) return false;
    return parseFloat(normalized) >= 0;
}

/** Valide qu une chaine de date est valide (YYYY-MM-DD). */
function validateDate(value) {
    if (!validateRequired(value)) return false;
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value.trim())) return false;
    var d = new Date(value.trim());
    return !isNaN(d.getTime());
}

/** Valide que la date de debut est <= a la date de fin. */
function validateDateRange(startValue, endValue) {
    if (!validateDate(startValue) || !validateDate(endValue)) return false;
    return new Date(startValue.trim()) <= new Date(endValue.trim());
}

/** Valide un texte general (non vide, longueur raisonnable). */
function validateText(value, minLen, maxLen) {
    var min = minLen || 1;
    var max = maxLen || 500;
    if (!validateRequired(value)) return false;
    var len = value.trim().length;
    return len >= min && len <= max;
}

/* ============================================================
   3. VALIDATION EN TEMPS REEL (blur / input)
   ============================================================ */

/**
 * Attache validation blur + nettoyage input sur un champ.
 */
function attachBlurValidation(field, validatorFn, errorMsg) {
    field.addEventListener('blur', function() {
        if (!validatorFn(field.value)) {
            showError(field, errorMsg);
        } else {
            clearError(field);
            markSuccess(field);
        }
    });
    field.addEventListener('input', function() {
        clearError(field);
        field.classList.remove('input-success');
    });
}

/* ============================================================
   4. INITIALISATEURS PAR FORMULAIRE
   ============================================================ */

/* ------ 4.1 Login — Sign In (Front et Back) ------ */
/**
 * initLoginForm()
 * Initialise la validation JavaScript du formulaire de connexion.
 *
 * Formulaires cibles :
 *   - FrontOffice : <form id="form-login-front">  (view/frontoffice/user/login.php)
 *   - BackOffice  : <form id="form-login-back">   (view/backoffice/user/login.php)
 *
 * La fonction cible les deux formulaires avec un OU (||) :
 *   seul l'un des deux sera present dans le DOM selon la page chargee.
 */
function initLoginForm() {

    /* ── Recherche du formulaire dans le DOM ─────────────────────────── */
    /* On cherche d'abord le formulaire FrontOffice, sinon le BackOffice. */
    var form = document.getElementById('form-login-front') ||
               document.getElementById('form-login-back');

    /* Si aucun formulaire de login n'est trouve sur cette page, on sort. */
    if (!form) return;

    /* ── Selection des champs ────────────────────────────────────────── */
    var emailField = form.querySelector('[name="email"]');        /* Champ Email / Identifiant */
    var passField  = form.querySelector('[name="mot_de_passe"]'); /* Champ Mot de passe */

    /* ── Validation en temps reel (evenement blur) ───────────────────── */
    /* Quand l'utilisateur quitte le champ Email, on verifie le format.   */
    if (emailField) attachBlurValidation(emailField, validateEmail, 'Please enter a valid email address.');

    /* Quand l'utilisateur quitte le champ Password, on verifie qu'il est non vide. */
    if (passField)  attachBlurValidation(passField,  validateRequired, 'Password is required.');

    /* ── Validation finale lors du submit ───────────────────────────── */
    form.addEventListener('submit', function(event) {

        /* On efface toutes les erreurs affichees precedemment. */
        clearAllErrors(form);
        var valid = true; /* Flag global de validite du formulaire. */

        /* -- Validation de l'email -- */
        /* Si l'email ne correspond pas au format attendu (ex: nom@domaine.com),
           on affiche un message d'erreur et on marque le formulaire invalide. */
        if (emailField && !validateEmail(emailField.value)) {
            showError(emailField, 'Please enter a valid email address.');
            valid = false;
        } else if (emailField) { markSuccess(emailField); } /* Email valide : bordure verte */

        /* -- Validation du mot de passe -- */
        /* Si le champ mot de passe est vide, on affiche une erreur. */
        if (passField && !validateRequired(passField.value)) {
            showError(passField, 'Password is required.');
            valid = false;
        } else if (passField) { markSuccess(passField); } /* Password valide : bordure verte */

        /* -- Blocage de l'envoi si invalide -- */
        /* event.preventDefault() empeche l'envoi du formulaire vers le Controller PHP.
           Le formulaire n'est envoye que si toutes les validations passent. */
        if (!valid) event.preventDefault();
    });
}


function initRegisterForm() {

    /* ── Recherche du formulaire dans le DOM ─────────────────────────── */
    var form = document.getElementById('form-register');

    /* Si le formulaire d'inscription n'est pas present sur cette page, on sort. */
    if (!form) return;

    /* ── Selection des champs ────────────────────────────────────────── */
    var prenomField  = form.querySelector('[name="prenom"]');              /* Prenom */
    var nomField     = form.querySelector('[name="nom"]');                 /* Nom de famille */
    var emailField   = form.querySelector('[name="email"]');               /* Adresse email */
    var passField    = form.querySelector('[name="mot_de_passe"]');        /* Mot de passe */
    var confirmField = form.querySelector('[name="confirm_mot_de_passe"]'); /* Confirmation du mot de passe */

    /* ── Validation en temps reel (evenement blur) ───────────────────── */
    /* Chaque champ est valide des que l'utilisateur le quitte (onblur).   */

    /* Prenom : lettres, accents, espaces et tirets autorises, min 2 car. */
    if (prenomField) attachBlurValidation(prenomField, validateName, 'Please enter a valid first name (letters only, min. 2 characters).');

    /* Nom : memes regles que prenom. */
    if (nomField)    attachBlurValidation(nomField,    validateName, 'Please enter a valid last name (letters only, min. 2 characters).');

    /* Email : doit correspondre au format standard nom@domaine.ext */
    if (emailField)  attachBlurValidation(emailField,  validateEmail, 'Please enter a valid email address.');

    /* Mot de passe : doit contenir au moins 6 caracteres. */
    if (passField)   attachBlurValidation(passField,   function(v) { return validatePassword(v, 6); }, 'Password must be at least 6 characters.');

    /* Confirmation du mot de passe : validation speciale — comparaison avec passField. */
    if (confirmField) {
        /* Sur blur : on compare les deux champs en direct. */
        confirmField.addEventListener('blur', function() {
            if (!passField) return;
            if (!validateConfirmPassword(passField.value, confirmField.value)) {
                showError(confirmField, 'Passwords do not match.');
            } else {
                clearError(confirmField);
                markSuccess(confirmField); /* Les mots de passe correspondent : bordure verte */
            }
        });
        /* Sur input : on efface l'erreur pendant que l'utilisateur tape. */
        confirmField.addEventListener('input', function() {
            clearError(confirmField);
            confirmField.classList.remove('input-success');
        });
    }

    /* ── Validation finale lors du submit ───────────────────────────── */
    form.addEventListener('submit', function(event) {

        /* On efface toutes les erreurs affichees precedemment. */
        clearAllErrors(form);
        var valid = true; /* Flag global de validite du formulaire. */

        /* -- Validation du prenom -- */
        if (prenomField && !validateName(prenomField.value)) {
            showError(prenomField, 'Please enter a valid first name (letters only, min. 2 characters).');
            valid = false;
        } else if (prenomField) { markSuccess(prenomField); }

        /* -- Validation du nom -- */
        if (nomField && !validateName(nomField.value)) {
            showError(nomField, 'Please enter a valid last name (letters only, min. 2 characters).');
            valid = false;
        } else if (nomField) { markSuccess(nomField); }

        /* -- Validation de l'email -- */
        if (emailField && !validateEmail(emailField.value)) {
            showError(emailField, 'Please enter a valid email address.');
            valid = false;
        } else if (emailField) { markSuccess(emailField); }

        /* -- Validation du mot de passe (min 6 caracteres) -- */
        if (passField && !validatePassword(passField.value, 6)) {
            showError(passField, 'Password must be at least 6 characters.');
            valid = false;
        } else if (passField) { markSuccess(passField); }

        /* -- Validation de la confirmation du mot de passe -- */
        /* Deux regles : le champ ne doit pas etre vide ET doit correspondre. */
        if (confirmField && passField) {
            if (!validateRequired(confirmField.value)) {
                /* Champ confirmation vide */
                showError(confirmField, 'Please confirm your password.');
                valid = false;
            } else if (!validateConfirmPassword(passField.value, confirmField.value)) {
                /* Les deux mots de passe ne correspondent pas */
                showError(confirmField, 'Passwords do not match.');
                valid = false;
            } else { markSuccess(confirmField); }
        }

        /* -- Blocage de l'envoi si invalide -- */
        /* Le formulaire n'est transmis au Controller PHP que si tout est valide. */
        if (!valid) event.preventDefault();
    });
}

/* ------ 4.3 Ajout Utilisateur (BackOffice) ------ */
function initUserAddForm() {
    var form = document.getElementById('form-user-add');
    if (!form) return;

    var nomField    = form.querySelector('[name="nom"]');
    var prenomField = form.querySelector('[name="prenom"]');
    var emailField  = form.querySelector('[name="email"]');
    var passField   = form.querySelector('[name="mot_de_passe"]');
    var roleField   = form.querySelector('[name="role"]');

    if (nomField)    attachBlurValidation(nomField,    validateName,  'Please enter a valid last name.');
    if (prenomField) attachBlurValidation(prenomField, validateName,  'Please enter a valid first name.');
    if (emailField)  attachBlurValidation(emailField,  validateEmail, 'Please enter a valid email address.');
    if (passField)   attachBlurValidation(passField,   function(v) { return validatePassword(v, 6); }, 'Password must be at least 6 characters.');

    form.addEventListener('submit', function(event) {
        clearAllErrors(form);
        var valid = true;

        if (nomField && !validateName(nomField.value)) {
            showError(nomField, 'Please enter a valid last name.'); valid = false;
        } else if (nomField) { markSuccess(nomField); }

        if (prenomField && !validateName(prenomField.value)) {
            showError(prenomField, 'Please enter a valid first name.'); valid = false;
        } else if (prenomField) { markSuccess(prenomField); }

        if (emailField && !validateEmail(emailField.value)) {
            showError(emailField, 'Please enter a valid email address.'); valid = false;
        } else if (emailField) { markSuccess(emailField); }

        if (passField && !validatePassword(passField.value, 6)) {
            showError(passField, 'Password must be at least 6 characters.'); valid = false;
        } else if (passField) { markSuccess(passField); }

        if (roleField && !validateRequired(roleField.value)) {
            showError(roleField, 'Please select a role.'); valid = false;
        } else if (roleField) { markSuccess(roleField); }

        if (!valid) event.preventDefault();
    });
}

/* ------ 4.4 Modification Utilisateur (BackOffice) ------ */
function initUserEditForm() {
    var form = document.getElementById('form-user-edit');
    if (!form) return;

    var nomField    = form.querySelector('[name="nom"]');
    var prenomField = form.querySelector('[name="prenom"]');
    var emailField  = form.querySelector('[name="email"]');
    var passField   = form.querySelector('[name="mot_de_passe"]');
    var roleField   = form.querySelector('[name="role"]');

    if (nomField)    attachBlurValidation(nomField,    validateName,  'Please enter a valid last name.');
    if (prenomField) attachBlurValidation(prenomField, validateName,  'Please enter a valid first name.');
    if (emailField)  attachBlurValidation(emailField,  validateEmail, 'Please enter a valid email address.');

    /* Mot de passe optionnel a l edition */
    if (passField) {
        passField.addEventListener('blur', function() {
            if (passField.value.length > 0 && !validatePassword(passField.value, 6)) {
                showError(passField, 'Password must be at least 6 characters.');
            } else {
                clearError(passField);
                if (passField.value.length >= 6) markSuccess(passField);
            }
        });
        passField.addEventListener('input', function() {
            clearError(passField);
            passField.classList.remove('input-success');
        });
    }

    form.addEventListener('submit', function(event) {
        clearAllErrors(form);
        var valid = true;

        if (nomField && !validateName(nomField.value)) {
            showError(nomField, 'Please enter a valid last name.'); valid = false;
        } else if (nomField) { markSuccess(nomField); }

        if (prenomField && !validateName(prenomField.value)) {
            showError(prenomField, 'Please enter a valid first name.'); valid = false;
        } else if (prenomField) { markSuccess(prenomField); }

        if (emailField && !validateEmail(emailField.value)) {
            showError(emailField, 'Please enter a valid email address.'); valid = false;
        } else if (emailField) { markSuccess(emailField); }

        /* Mot de passe : valider seulement s il est rempli */
        if (passField && passField.value.length > 0 && !validatePassword(passField.value, 6)) {
            showError(passField, 'Password must be at least 6 characters.'); valid = false;
        }

        if (roleField && !validateRequired(roleField.value)) {
            showError(roleField, 'Please select a role.'); valid = false;
        } else if (roleField) { markSuccess(roleField); }

        if (!valid) event.preventDefault();
    });
}

/* ------ 4.5 Equipement (Ajout et Modification) ------ */
function initEquipmentForm() {
    var form = document.getElementById('form-equipment-add') ||
               document.getElementById('form-equipment-edit');
    if (!form) return;

    var nomField       = form.querySelector('[name="nom"]');
    var categorieField = form.querySelector('[name="id_categorie"]');
    var prixField      = form.querySelector('[name="prix_journalier"]');
    var etatField      = form.querySelector('[name="etat"]');
    var stockField     = form.querySelector('[name="stock_actuel"]');
    var seuilField     = form.querySelector('[name="seuil_alerte"]');

    if (nomField)   attachBlurValidation(nomField,   function(v) { return validateText(v, 2, 200); }, 'Equipment name is required (min. 2 characters).');
    if (prixField)  attachBlurValidation(prixField,  validatePrice,           'Please enter a valid positive price (e.g. 19.99).');
    if (stockField) attachBlurValidation(stockField, validatePositiveInteger, 'Stock must be a positive integer (0 or more).');
    if (seuilField) attachBlurValidation(seuilField, validatePositiveInteger, 'Alert threshold must be a positive integer (0 or more).');

    form.addEventListener('submit', function(event) {
        clearAllErrors(form);
        var valid = true;

        if (nomField && !validateText(nomField.value, 2, 200)) {
            showError(nomField, 'Equipment name is required (min. 2 characters).'); valid = false;
        } else if (nomField) { markSuccess(nomField); }

        if (categorieField && !validateRequired(categorieField.value)) {
            showError(categorieField, 'Please select a category.'); valid = false;
        } else if (categorieField) { markSuccess(categorieField); }

        if (prixField && !validatePrice(prixField.value)) {
            showError(prixField, 'Please enter a valid positive price (e.g. 19.99).'); valid = false;
        } else if (prixField) { markSuccess(prixField); }

        if (etatField && !validateRequired(etatField.value)) {
            showError(etatField, 'Please select a status.'); valid = false;
        } else if (etatField) { markSuccess(etatField); }

        if (stockField && !validatePositiveInteger(stockField.value)) {
            showError(stockField, 'Stock must be a positive integer (0 or more).'); valid = false;
        } else if (stockField) { markSuccess(stockField); }

        if (seuilField && !validatePositiveInteger(seuilField.value)) {
            showError(seuilField, 'Alert threshold must be a positive integer (0 or more).'); valid = false;
        } else if (seuilField) { markSuccess(seuilField); }

        if (!valid) event.preventDefault();
    });
}

/* ------ 4.6 Categorie (Ajout et Modification) ------ */
function initCategoryForm() {
    var form = document.getElementById('form-category-add') ||
               document.getElementById('form-category-edit');
    if (!form) return;

    var nomField = form.querySelector('[name="nom_categorie"]');

    if (nomField) attachBlurValidation(nomField, function(v) { return validateText(v, 2, 150); }, 'Category name is required (min. 2 characters).');

    form.addEventListener('submit', function(event) {
        clearAllErrors(form);
        var valid = true;

        if (nomField && !validateText(nomField.value, 2, 150)) {
            showError(nomField, 'Category name is required (min. 2 characters).'); valid = false;
        } else if (nomField) { markSuccess(nomField); }

        if (!valid) event.preventDefault();
    });
}

/* ------ 4.7 Demande de Location (FrontOffice) ------ */
function initRentalRequestForm() {
    var form = document.getElementById('form-rental-request');
    if (!form) return;

    var equipField     = form.querySelector('[name="id_equipement"]');
    var dateDebutField = form.querySelector('[name="date_debut"]');
    var dateFinField   = form.querySelector('[name="date_fin"]');

    if (dateDebutField) attachBlurValidation(dateDebutField, validateDate, 'Please enter a valid start date.');

    if (dateFinField) {
        dateFinField.addEventListener('blur', function() {
            if (!validateDate(dateFinField.value)) {
                showError(dateFinField, 'Please enter a valid end date.');
            } else if (dateDebutField && !validateDateRange(dateDebutField.value, dateFinField.value)) {
                showError(dateFinField, 'End date must be after or equal to the start date.');
            } else {
                clearError(dateFinField);
                markSuccess(dateFinField);
            }
        });
        dateFinField.addEventListener('input', function() {
            clearError(dateFinField);
            dateFinField.classList.remove('input-success');
        });
    }

    form.addEventListener('submit', function(event) {
        clearAllErrors(form);
        var valid = true;

        if (equipField && !validateRequired(equipField.value)) {
            showError(equipField, 'Please select an equipment.'); valid = false;
        } else if (equipField) { markSuccess(equipField); }

        if (dateDebutField && !validateDate(dateDebutField.value)) {
            showError(dateDebutField, 'Please enter a valid start date.'); valid = false;
        } else if (dateDebutField) { markSuccess(dateDebutField); }

        if (dateFinField) {
            if (!validateDate(dateFinField.value)) {
                showError(dateFinField, 'Please enter a valid end date.'); valid = false;
            } else if (dateDebutField && !validateDateRange(dateDebutField.value, dateFinField.value)) {
                showError(dateFinField, 'End date must be after or equal to the start date.'); valid = false;
            } else { markSuccess(dateFinField); }
        }

        if (!valid) event.preventDefault();
    });
}

/* ------ 4.8 Retour Equipement (BackOffice) ------ */
function initReturnForm() {
    var form = document.getElementById('form-return');
    if (!form) return;

    var dateRetourField = form.querySelector('[name="date_retour"]');
    var etatRetourField = form.querySelector('[name="etat_retour"]');
    var fraisField      = form.querySelector('[name="frais_additionnels"]');

    if (dateRetourField) attachBlurValidation(dateRetourField, validateDate,            'Please enter a valid return date.');
    if (fraisField)      attachBlurValidation(fraisField,      validatePositiveNumber,  'Additional fees must be a positive number (e.g. 0.00).');

    form.addEventListener('submit', function(event) {
        clearAllErrors(form);
        var valid = true;

        if (dateRetourField && !validateDate(dateRetourField.value)) {
            showError(dateRetourField, 'Please enter a valid return date.'); valid = false;
        } else if (dateRetourField) { markSuccess(dateRetourField); }

        if (etatRetourField && !validateRequired(etatRetourField.value)) {
            showError(etatRetourField, 'Please select the equipment return status.'); valid = false;
        } else if (etatRetourField) { markSuccess(etatRetourField); }

        if (fraisField && !validatePositiveNumber(fraisField.value)) {
            showError(fraisField, 'Additional fees must be a positive number (e.g. 0.00).'); valid = false;
        } else if (fraisField) { markSuccess(fraisField); }

        if (!valid) event.preventDefault();
    });
}

/* ============================================================
   5. POINT D ENTREE — Initialisation au chargement du DOM
   ============================================================ */
document.addEventListener('DOMContentLoaded', function() {
    initLoginForm();
    initRegisterForm();
    initUserAddForm();
    initUserEditForm();
    initEquipmentForm();
    initCategoryForm();
    initRentalRequestForm();
    initReturnForm();
});