/**
 * Communication avec l'API Laravel (dossier backend).
 * Le frontend n'accède jamais à la base : il envoie des requêtes HTTP avec fetch()
 * et reçoit des réponses JSON.
 */
const API_URL = 'http://127.0.0.1:8000/api/livres';

/**
 * Erreur renvoyée par l'API (statut HTTP + corps JSON).
 */
class ApiError extends Error {
  constructor(status, body) {
    super(body?.message || `Erreur HTTP ${status}`);
    this.status = status;
    this.errors = body?.errors || {};
  }
}

/**
 * Envoie une requête à l'API et renvoie le JSON de la réponse.
 * Lève une ApiError si le statut n'est pas 2xx.
 */
async function requeteApi(url, method = 'GET', donnees = null) {
  const options = {
    method,
    headers: { Accept: 'application/json' },
  };

  if (donnees !== null) {
    options.headers['Content-Type'] = 'application/json';
    options.body = JSON.stringify(donnees);
  }

  let reponse;
  try {
    reponse = await fetch(url, options);
  } catch {
    throw new ApiError(0, {
      message: "Impossible de contacter l'API. Vérifier que « php artisan serve » est lancé.",
    });
  }

  const corps = reponse.status === 204 ? null : await reponse.json().catch(() => null);

  if (!reponse.ok) {
    throw new ApiError(reponse.status, corps);
  }

  return corps;
}

/* Fonctions CRUD */
const LivresApi = {
  lister: () => requeteApi(API_URL),
  consulter: (id) => requeteApi(`${API_URL}/${id}`),
  ajouter: (livre) => requeteApi(API_URL, 'POST', livre),
  modifier: (id, livre) => requeteApi(`${API_URL}/${id}`, 'PUT', livre),
  modifierPartiellement: (id, champs) => requeteApi(`${API_URL}/${id}`, 'PATCH', champs),
  supprimer: (id) => requeteApi(`${API_URL}/${id}`, 'DELETE'),
};
