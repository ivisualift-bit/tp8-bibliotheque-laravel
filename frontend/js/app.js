/**
 * Interface de gestion du catalogue : affichage, ajout, modification, suppression.
 * Toutes les données passent par l'API (voir api.js).
 */

// Éléments de la page
const tableLivres = document.getElementById('table-livres');
const compteur = document.getElementById('compteur');
const recherche = document.getElementById('recherche');
const zoneMessages = document.getElementById('messages');
const form = document.getElementById('form-livre');
const champId = document.getElementById('livre-id');
const formTitre = document.getElementById('form-titre');
const formBadge = document.getElementById('form-badge');
const btnEnregistrer = document.getElementById('btn-enregistrer');
const btnAnnuler = document.getElementById('btn-annuler');
const modalSuppression = new bootstrap.Modal(document.getElementById('modal-suppression'));
const suppressionTitre = document.getElementById('suppression-titre');
const btnConfirmerSuppression = document.getElementById('btn-confirmer-suppression');

const CHAMPS = ['titre', 'auteur', 'prix', 'quantite'];

let livres = [];            // dernière liste reçue de l'API
let livreASupprimer = null; // livre sélectionné pour la suppression

document.getElementById('api-url').textContent = API_URL;

/* ---------- Messages ---------- */

function afficherMessage(texte, type = 'success') {
  const alerte = document.createElement('div');
  alerte.className = `alert alert-${type} alert-dismissible fade show`;
  alerte.setAttribute('role', 'alert');
  alerte.textContent = texte;

  const fermer = document.createElement('button');
  fermer.type = 'button';
  fermer.className = 'btn-close';
  fermer.setAttribute('data-bs-dismiss', 'alert');
  fermer.setAttribute('aria-label', 'Fermer');
  alerte.appendChild(fermer);

  zoneMessages.replaceChildren(alerte);

  if (type === 'success') {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(alerte).close(), 4000);
  }
}

/* ---------- Catalogue (tableau dynamique) ---------- */

const formatPrix = new Intl.NumberFormat('fr-MA', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

function cellule(texte, classe = '') {
  const td = document.createElement('td');
  td.textContent = texte; // textContent : pas d'injection HTML
  if (classe) td.className = classe;
  return td;
}

function bouton(classe, icone, titre, action) {
  const b = document.createElement('button');
  b.type = 'button';
  b.className = `btn btn-sm ${classe}`;
  b.title = titre;
  b.innerHTML = `<i class="bi ${icone}"></i>`;
  b.addEventListener('click', action);
  return b;
}

function afficherLivres() {
  const filtre = recherche.value.trim().toLowerCase();
  const visibles = livres.filter((l) =>
    `${l.titre} ${l.auteur}`.toLowerCase().includes(filtre)
  );

  compteur.textContent = livres.length;
  tableLivres.replaceChildren();

  if (visibles.length === 0) {
    const tr = document.createElement('tr');
    const td = cellule(livres.length === 0 ? 'Aucun livre dans le catalogue.' : 'Aucun résultat.', 'text-center text-muted py-4');
    td.colSpan = 6;
    tr.appendChild(td);
    tableLivres.appendChild(tr);
    return;
  }

  for (const livre of visibles) {
    const tr = document.createElement('tr');
    if (String(livre.id) === champId.value) tr.classList.add('en-edition');

    tr.appendChild(cellule(livre.id));
    tr.appendChild(cellule(livre.titre, 'fw-semibold'));
    tr.appendChild(cellule(livre.auteur));
    tr.appendChild(cellule(`${formatPrix.format(livre.prix)} DH`, 'text-end'));
    tr.appendChild(cellule(livre.quantite, livre.quantite === 0 ? 'text-end quantite-zero' : 'text-end'));

    const actions = cellule('', 'text-end actions');
    actions.appendChild(bouton('btn-outline-primary me-1', 'bi-pencil', 'Modifier', () => passerEnModification(livre)));
    actions.appendChild(bouton('btn-outline-danger', 'bi-trash', 'Supprimer', () => demanderSuppression(livre)));
    tr.appendChild(actions);

    tableLivres.appendChild(tr);
  }
}

async function chargerLivres() {
  try {
    const reponse = await LivresApi.lister();
    livres = reponse.data;
    afficherLivres();
  } catch (e) {
    livres = [];
    afficherLivres();
    afficherMessage(e.message, 'danger');
  }
}

/* ---------- Formulaire ---------- */

function effacerErreurs() {
  for (const champ of CHAMPS) {
    form.elements[champ].classList.remove('is-invalid');
    form.querySelector(`[data-erreur="${champ}"]`).textContent = '';
  }
}

function afficherErreurs(erreurs) {
  for (const [champ, messages] of Object.entries(erreurs)) {
    const zone = form.querySelector(`[data-erreur="${champ}"]`);
    if (!zone) continue;
    form.elements[champ].classList.add('is-invalid');
    zone.textContent = messages.join(' ');
  }
}

/**
 * Lit le formulaire. Les nombres sont convertis ; un champ vide est envoyé
 * tel quel ('') pour que l'API le signale comme obligatoire.
 */
function lireFormulaire() {
  const nombre = (valeur) => (valeur.trim() === '' ? '' : Number(valeur));
  return {
    titre: form.elements.titre.value,
    auteur: form.elements.auteur.value,
    prix: nombre(form.elements.prix.value),
    quantite: nombre(form.elements.quantite.value),
  };
}

function passerEnAjout() {
  form.reset();
  champId.value = '';
  effacerErreurs();
  formTitre.textContent = 'Ajouter un livre';
  formBadge.classList.add('d-none');
  btnEnregistrer.innerHTML = '<i class="bi bi-plus-lg me-1"></i>Ajouter';
  btnEnregistrer.className = 'btn btn-primary flex-grow-1';
  btnAnnuler.classList.add('d-none');
  afficherLivres();
}

async function passerEnModification(livre) {
  try {
    // On recharge le livre depuis l'API pour avoir ses données à jour.
    const { data } = await LivresApi.consulter(livre.id);
    effacerErreurs();
    champId.value = data.id;
    for (const champ of CHAMPS) form.elements[champ].value = data[champ];

    formTitre.textContent = `Modifier le livre #${data.id}`;
    formBadge.classList.remove('d-none');
    btnEnregistrer.innerHTML = '<i class="bi bi-check-lg me-1"></i>Enregistrer';
    btnEnregistrer.className = 'btn btn-warning flex-grow-1';
    btnAnnuler.classList.remove('d-none');
    afficherLivres();
    form.elements.titre.focus();
  } catch (e) {
    afficherMessage(e.message, 'danger');
    chargerLivres();
  }
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  effacerErreurs();

  const donnees = lireFormulaire();
  const id = champId.value;
  btnEnregistrer.disabled = true;

  try {
    const reponse = id
      ? await LivresApi.modifier(id, donnees)   // PUT : modification complète
      : await LivresApi.ajouter(donnees);      // POST : ajout
    afficherMessage(reponse.message, 'success');
    passerEnAjout();
    await chargerLivres();
  } catch (e) {
    if (e.status === 422) {
      afficherErreurs(e.errors);
      afficherMessage('Saisie invalide : corriger les champs indiqués.', 'warning');
    } else {
      afficherMessage(e.message, 'danger');
      if (e.status === 404) {
        passerEnAjout();
        chargerLivres();
      }
    }
  } finally {
    btnEnregistrer.disabled = false;
  }
});

btnAnnuler.addEventListener('click', passerEnAjout);

/* ---------- Suppression avec confirmation ---------- */

function demanderSuppression(livre) {
  livreASupprimer = livre;
  suppressionTitre.textContent = `« ${livre.titre} »`;
  modalSuppression.show();
}

btnConfirmerSuppression.addEventListener('click', async () => {
  if (!livreASupprimer) return;
  btnConfirmerSuppression.disabled = true;

  try {
    const reponse = await LivresApi.supprimer(livreASupprimer.id);
    afficherMessage(reponse?.message || 'Livre supprimé.', 'success');
    if (String(livreASupprimer.id) === champId.value) passerEnAjout();
  } catch (e) {
    afficherMessage(e.message, 'danger');
  } finally {
    modalSuppression.hide();
    btnConfirmerSuppression.disabled = false;
    livreASupprimer = null;
    await chargerLivres();
  }
});

/* ---------- Démarrage ---------- */

recherche.addEventListener('input', afficherLivres);
document.getElementById('btn-actualiser').addEventListener('click', chargerLivres);

chargerLivres();
