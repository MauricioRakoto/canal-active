import express from 'express';
import { canalController } from '../controllers/canalController.js';

const router = express.Router();

router.get('/', canalController.getAll);       // GET /api/activations
router.post('/', canalController.create);     // POST /api/activations
router.put('/:id', canalController.update);   // PUT /api/activations/12345
router.delete('/:id', canalController.remove); // DELETE /api/activations/12345

export default router;