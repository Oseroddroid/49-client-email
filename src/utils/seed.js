// Données de démonstration : 5 éléments créés au premier lancement.
import { writeItems } from '../config/db.js';

const donnees = [
  {
    auteur: "Lina",
    message: "Premier message de la communauté.",
    date: "2026-11-20"
  },
  {
    auteur: "Marc",
    message: "Bonjour à tous !",
    date: "2026-11-21"
  },
  {
    auteur: "Aya",
    message: "Je partage une ressource utile.",
    date: "2026-11-22"
  },
  {
    auteur: "Tom",
    message: "Merci pour ce projet.",
    date: "2026-11-23"
  },
  {
    auteur: "Eva",
    message: "À bientôt !",
    date: "2026-11-24"
  }
];

export function seed() {
  const items = donnees.map((d, i) => ({
    _id: 'seed' + String(i + 1).padStart(21, '0'),
    creeLe: new Date().toISOString(),
    ...d
  }));
  writeItems(items);
  console.log('Seed terminé : ' + items.length + ' éléments.');
}

if (process.argv[1] && process.argv[1].endsWith('seed.js')) seed();
