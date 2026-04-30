<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const fetchActivations = async () => {
  try {
    const response = await axios.get('http://localhost:3000/api/activations')
    activations.value = response.data
  } catch (error) {
    console.error("Erreur de chargement", error)
  }
}




</script>

<template>
  <div class="canal-container">
    <h2>Gestion des Activations Canal+</h2>

    <div class="form-section">
      <input v-model="nouveauNumero" placeholder="Numéro de carte" />
      <select v-model="nouvelleFormule">
        <option value="Access">Access</option>
        <option value="Evasion">Evasion</option>
        <option value="Tout Canal">Tout Canal</option>
      </select>
      <button @click="enregistrerActivation">Enregistrer</button>
    </div>

    <table class="data-table">
      <thead>
      <tr>
        <th>Carte</th>
        <th>Formule</th>
        <th>Date</th>
      </tr>
      </thead>
      <tbody>

      </tbody>
    </table>
  </div>
</template>

<style scoped>
.canal-container { padding: 20px; }
.form-section { margin-bottom: 30px; display: flex; gap: 10px; }
.data-table { width: 100%; border-collapse: collapse; }
th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
th { background-color: #f4f4f4; }
button { background: #e5121f; color: white; border: none; padding: 10px 20px; cursor: pointer; }
</style>