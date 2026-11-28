// Point d'entrée : prépare le fichier JSON, le remplit si besoin, puis démarre Express.
import dotenv from 'dotenv';
import { app } from './src/app.js';
import { ensureData, readItems } from './src/config/db.js';
import { seed } from './src/utils/seed.js';

dotenv.config();
ensureData();
if (readItems().length === 0) seed();

const PORT = Number(process.env.PORT) || 6049;
app.listen(PORT, () => {
  console.log('Client e-mail : API prête sur http://localhost:' + PORT);
  console.log('Documentation : README.md et docs/GUIDE.md');
});
