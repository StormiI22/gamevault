let jeuxData = [];

async function chargerJeux() {
  const resp = await fetch('/api/jeux');
  jeuxData = await resp.json();
  afficherJeux(jeuxData);
}
chargerJeux();

function afficherJeux(liste) {
  const section = document.getElementById('collection');
  section.innerHTML = '';
  liste.forEach(jeu => {
    const card = document.createElement('div');
    card.className = 'card';
    card.innerHTML = jeu.nom + ' — ' + jeu.genre + ' ' + jeu.note + '/10';
    section.appendChild(card);
  });
}

document.getElementById('recherche').addEventListener('input', function() {
  const terme = this.value.toLowerCase();
  const resultat = jeuxData.filter(j => j.nom.toLowerCase().includes(terme));
  afficherJeux(resultat);
});

document.getElementById('trierr').addEventListener('click', function () {
  const tries = [...jeuxData].sort((a, b) => b.note - a.note);
  afficherJeux(tries);
});

document.addEventListener("DOMContentLoaded", () => {
    const button = document.getElementById("toggleButton");
    const image = document.getElementById("myImage");
    const sound = new Audio("NikoMeow.mp3");

    button.addEventListener("click", () => {
        if (image.style.display === "block") {
            image.style.display = "none";
        } else {
            image.style.display = "block";
            sound.currentTime = 0;
            sound.play();
        }
    });
});

document.getElementById('casse').addEventListener('click', function () {
  this.classList.toggle('zoom-out');
});

async function chercherJeu() {
  const id = document.getElementById("rechercheNUM").value;
  const url = 'https://jsonplaceholder.typicode.com/todos/' + id;
  try {
    const response = await fetch(url);
    const data = await response.json();
    const result = document.getElementById("result");
    result.innerHTML = `
      <h3>${data.title}</h3>
      <p>Users : ${data.userId}</p>
      <p>ID : ${data.id}</p>`;
    if (!id) {
      document.getElementById("result").style.display = "none";
      return;
    }
    result.style.display = "block";
  } catch (error) {
    console.error("Error fetching data:", error);
  }
}

const jeuform = document.getElementById('jeuform');
if (jeuform) {
  jeuform.addEventListener('submit', async function(e) {
    e.preventDefault();
    const jeu = {
      nom: document.getElementById('nom').value,
      genre: document.getElementById('genre').value,
      note: document.getElementById('note').value,
      annee: document.getElementById('annee').value,
    };
    const resp = await fetch('/api/jeux', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(jeu),
    });
    if (resp.ok) {
      alert('Jeu ajouté !');
      jeuform.reset();
    } else {
      alert('Erreur lors de l\'ajout.');
    }
  });
}
