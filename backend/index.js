import express from 'express';
import cors from 'cors';
import canalRoutes from './routes/canalRoutes.js';

const app = express();

// Middlewares
app.use(cors()); // Très important pour Vue.js
app.use(express.json()); // Pour lire le JSON envoyé par Axios

// Utilisation des routes avec le préfixe /api/activations
app.use('/api/activations', canalRoutes);

const PORT = 5000;
app.listen(PORT, () => {
    console.log(`🚀 Serveur MVC démarré sur http://localhost:${PORT}`);
    console.log(`📡 Route principale : http://localhost:${PORT}/api/activations`);
});