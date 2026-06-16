const jeux = [
  { id: 1, nom: 'The Legend of Zelda: TotK', genre: 'Action-Aventure', note: 4, annee: 2023 },
  { id: 2, nom: "Baldur's Gate 3",           genre: 'RPG',             note: 5, annee: 2023 },
  { id: 3, nom: 'FIFA 25',                    genre: 'Sport',           note: 6,  annee: 2024 },
];
function afficherJeux(liste) {
  const section = document.getElementById('collection');
  section.innerHTML = '';
  liste.forEach(jeu => {
    const card = document.createElement('div');
    card.className = 'card';
    card.innerHTML = jeu.nom + ' — ' + jeu.note + '/10';
    section.appendChild(card);
  });
}
afficherJeux(jeux);
document.getElementById('recherche').addEventListener('input', function() {
  const terme = this.value.toLowerCase();
  const resultat = jeux.filter(j => j.nom.toLowerCase().includes(terme));
  afficherJeux(resultat);
});
document.getElementById('trierr').addEventListener('click', function () {
  const tries = jeux.sort((a, b) => b.note - a.note);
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
