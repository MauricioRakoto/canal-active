let activations = [];

export const CanalModel = {
    create: (data) => {
        const newRecord = {
            id: Date.now(),
            ...data,
            dateActivation: data.dateActivation ? new Date(data.dateActivation) : new Date(),
            createdAt: new Date()
        };
        activations.push(newRecord);
        return newRecord;
    },

    findAll: () => {
        return [...activations].sort((a, b) =>
            new Date(b.dateActivation).getTime() - new Date(a.dateActivation).getTime()
        );
    },

    update: (id, updateData) => {
        const index = activations.findIndex(item => String(item.id) === String(id));
        if (index !== -1) {
            activations[index] = { ...activations[index], ...updateData, id: activations[index].id };
            return activations[index];
        }
        return null;
    },

    delete: (id) => {
        const initialLength = activations.length;
        activations = activations.filter(item => String(item.id) !== String(id));
        return activations.length !== initialLength;
    }
};