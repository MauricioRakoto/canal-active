import { CanalModel } from '../models/canalModel.js';

export const canalController = {
    // Lister
    getAll: (req, res) => {
        const data = CanalModel.findAll();
        res.status(200).json(data);
    },

    // Ajouter
    create: (req, res) => {
        try {
            const newItem = CanalModel.create(req.body);
            res.status(201).json({ success: true, data: newItem });
        } catch (err) {
            res.status(400).json({ success: false, message: err.message });
        }
    },

    // Modifier
    update: (req, res) => {
        const updated = CanalModel.update(req.params.id, req.body);
        if (updated) {
            res.json({ success: true, data: updated });
        } else {
            res.status(404).json({ success: false, message: "Non trouvé" });
        }
    },

    // Supprimer
    remove: (req, res) => {
        const isDeleted = CanalModel.delete(req.params.id);
        if (isDeleted) {
            res.json({ success: true, message: "Supprimé" });
        } else {
            res.status(404).json({ success: false, message: "Non trouvé" });
        }
    }
};