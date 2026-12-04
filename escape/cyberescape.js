// cyberescape.js : interface du Cyber Escape Challenge.
// Difficulté, énigmes (aléatoires) et solutions viennent / restent côté serveur.
const CyberEscape = (() => {
  const API = 'api.php'; // adapte le chemin si tu intègres le jeu dans un sous-dossier
  let racine, rappels = {}, fini = false;

  async function appel(params) {
    try {
      const rep = await fetch(API, { method: 'POST', body: new URLSearchParams(params) });
      return await rep.json();
    } catch (err) {
      console.error('Cyber Escape : réponse invalide de ' + API, err);
      return { erreur: true };
    }
  }

  function html(contenu) { racine.querySelector('.ce-corps').innerHTML = contenu; }

  function afficherErreur() {
    html(`
      <h2>⚠ Connexion au serveur impossible</h2>
      <p>Vérifie que le site tourne bien sur un serveur PHP (Docker ou <code>php -S localhost:8000</code>) et que <b>api.php</b> est dans le même dossier que index.php.</p>
      <div class="ce-boutons"><button id="ce-reessayer">Réessayer</button></div>
    `);
    racine.querySelector('#ce-reessayer').onclick = retourChoix;
  }

  function afficher(data, temps) {
    fini = false;
    if (data.erreur) return afficherErreur();
    if (data.choix) return afficherChoix();
    data.termine ? afficherFin(data.difficulte, temps) : afficherEnigme(data.enigme, data.difficulte);
  }

  function afficherChoix() {
    html(`
      <h2>Choisis ton niveau de difficulté</h2>
      <div class="ce-niveaux">
        <button data-niv="facile">🟢 Facile<small>3 énigmes, indices généreux</small></button>
        <button data-niv="moyen">🟠 Moyen<small>3 énigmes, indices classiques</small></button>
        <button data-niv="difficile">🔴 Difficile<small>4 énigmes, indices minimaux</small></button>
      </div>
    `);
    racine.querySelectorAll('.ce-niveaux button').forEach(b => {
      b.onclick = async () => afficher(await appel({ action: 'start', difficulte: b.dataset.niv }));
    });
  }

  function afficherEnigme(e, difficulte) {
    html(`
      <p class="ce-progress">Énigme ${e.numero} / ${e.total} · Difficulté : ${difficulte}</p>
      <h2>${e.titre}</h2>
      <p>${e.enonce}</p>
      <input id="ce-reponse" type="text" placeholder="${e.placeholder}" autocomplete="off">
      <div class="ce-boutons">
        <button id="ce-valider">Valider</button>
        <button id="ce-indice" class="ce-secondaire">Indice</button>
        <button id="ce-nouvelle" class="ce-secondaire">Changer de niveau</button>
      </div>
      <p id="ce-message" class="ce-message"></p>
    `);
    const champ = racine.querySelector('#ce-reponse');
    const msg = racine.querySelector('#ce-message');
    champ.focus();
    champ.addEventListener('keydown', ev => { if (ev.key === 'Enter') valider(e.numero, champ, msg); });
    racine.querySelector('#ce-valider').onclick = () => valider(e.numero, champ, msg);
    racine.querySelector('#ce-indice').onclick = () => { msg.className = 'ce-message'; msg.innerHTML = '💡 ' + e.indice; };
    racine.querySelector('#ce-nouvelle').onclick = retourChoix;
  }

  async function valider(id, champ, msg) {
    const data = await appel({ action: 'answer', id, reponse: champ.value });
    if (data.ok) {
      afficher(data, data.temps);
    } else {
      msg.className = 'ce-message ce-erreur';
      msg.textContent = '❌ ' + (data.message || 'Erreur');
    }
  }

  async function retourChoix() {
    afficher(await appel({ action: 'reset' }));
  }

  function afficherFin(difficulte, temps) {
    fini = true;
    html(`
      <h2>✅ Musée réactivé !</h2>
      <p>Le système de sécurité est de nouveau en ligne (difficulté : <b>${difficulte}</b>). Les inventions de toutes les époques sont sauvées.</p>
      ${temps != null ? `<p>Temps total : <b>${Math.floor(temps / 60)} min ${temps % 60} s</b></p>` : ''}
      <div class="ce-boutons">
        <button id="ce-rejouer">Rejouer</button>
        <button id="ce-retour" class="ce-secondaire">Retour au musée</button>
      </div>
    `);
    racine.querySelector('#ce-rejouer').onclick = retourChoix;
    racine.querySelector('#ce-retour').onclick = fermer;
  }

  // Ferme la fenêtre ; le site hôte est prévenu (onFermer) et sait si le jeu a été réussi.
  function fermer() {
    if (!racine || racine.hidden) return;
    racine.hidden = true;
    if (rappels.onFermer) rappels.onFermer(fini);
  }

  // Options : { conteneur: élément où afficher la fenêtre (sinon toute la page),
  //             nouvelle: repartir de zéro si la partie précédente est terminée,
  //             onFermer(reussi): appelé à la fermeture }
  async function ouvrir(opts = {}) {
    rappels = opts;
    if (!racine) {
      racine = document.createElement('div');
      racine.className = 'ce-overlay';
      racine.innerHTML = `<div class="ce-fenetre">
        <button class="ce-fermer" aria-label="Fermer">×</button>
        <p class="ce-intro">⚠ ALERTE : cyberattaque sur le système du musée</p>
        <div class="ce-corps"></div></div>`;
      racine.querySelector('.ce-fermer').onclick = fermer;
    }
    const parent = opts.conteneur || document.body;
    racine.classList.toggle('ce-integre', !!opts.conteneur);
    if (racine.parentNode !== parent) parent.appendChild(racine);
    racine.hidden = false;
    let data = await appel({ action: 'state' });
    if (opts.nouvelle && data.termine) data = await appel({ action: 'reset' });
    afficher(data);
  }

  return { ouvrir, fermer };
})();