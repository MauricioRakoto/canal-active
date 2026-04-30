<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

// --- ÉTATS ---
const activations = ref([])
const isLoading = ref(true)

// --- RÉCUPÉRATION DES DONNÉES ---
const fetchData = async () => {
  isLoading.value = true
  try {
    const response = await axios.get('http://localhost:5000/api/activations')
    activations.value = response.data
  } catch (err) {
    console.error("Erreur de récupération:", err)
  } finally {
    isLoading.value = false
  }
}

// --- FILTRE : ACTIVATIONS D'AUJOURD'HUI ---
const todayActivations = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  return activations.value.filter(item => {
    if (!item.dateActivation) return false
    return item.dateActivation.startsWith(today)
  })
})

// --- CALCUL : TOTAL DU JOUR ---
const totalJournalier = computed(() => {
  return todayActivations.value.reduce((sum, item) => sum + (item.montant || 0), 0)
})

// --- DATE FORMATÉE POUR L'AFFICHAGE ---
const todayFormatted = new Date().toLocaleDateString('fr-FR', {
  weekday: 'long',
  day: 'numeric',
  month: 'long'
})

onMounted(fetchData)
</script>

<template>
  <div class="max-w-6xl mx-auto p-6">
    <!-- HEADER -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-end gap-4">
      <div>
        <h1 class="text-4xl font-black text-purple-950 italic uppercase tracking-tighter">Tableau de Bord</h1>
        <p class="text-purple-600 font-bold mt-1 uppercase text-xs tracking-widest flex items-center">
          <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
          {{ todayFormatted }}
        </p>
      </div>

      <!-- CARTE TOTAL DÉPLACÉE EN HAUT POUR VISIBILITÉ -->
      <div class="bg-gradient-to-br from-purple-900 to-purple-800 px-8 py-4 rounded-3xl shadow-xl border-b-4 border-purple-950 flex items-center gap-6">
        <div class="text-left">
          <label class="text-[10px] font-black text-purple-300 uppercase tracking-widest block">Recette Totale</label>
          <span class="text-3xl font-black text-white tracking-tighter">{{ totalJournalier.toLocaleString() }} Ar</span>
        </div>
        <div class="bg-white/10 w-12 h-12 rounded-2xl flex items-center justify-center">
          <i class="fa-solid fa-wallet text-white text-xl"></i>
        </div>
      </div>
    </div>

    <!-- GRILLE DE STATS RAPIDE -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-purple-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
          <i class="fa-solid fa-users"></i>
        </div>
        <div>
          <p class="text-2xl font-black text-purple-950">{{ todayActivations.length }}</p>
          <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Clients du jour</p>
        </div>
      </div>
      <!-- Vous pouvez ajouter d'autres stats ici -->
    </div>

    <!-- TABLEAU DES DONNÉES -->
    <div class="bg-white rounded-[2.5rem] shadow-2xl border border-purple-50 overflow-hidden">
      <div class="p-6 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-black text-purple-900 uppercase text-sm tracking-widest flex items-center gap-2">
          <i class="fa-solid fa-list-check text-purple-500"></i>
          Détails des Canaux Aujourd'hui
        </h3>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
          <tr class="bg-purple-950 text-white text-[10px] font-black uppercase tracking-[0.2em]">
            <th class="p-5">Heure</th>
            <th class="p-5">Client</th>
            <th class="p-5">Option</th>
            <th class="p-5">Forfait</th>
            <th class="p-5 text-right">Montant</th>
          </tr>
          </thead>
          <tbody v-if="todayActivations.length > 0">
          <tr v-for="item in todayActivations" :key="item.id"
              class="border-b border-gray-50 hover:bg-purple-50/50 transition-colors group">
            <td class="p-5">
                <span class="text-xs font-bold text-gray-400 italic">
                  {{ new Date(item.dateActivation).toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}) }}
                </span>
            </td>
            <td class="p-5">
              <div class="font-black text-purple-950 uppercase text-sm">{{ item.nom }} {{ item.prenom }}</div>
              <div class="text-[10px] text-purple-400 font-bold">{{ item.tel }}</div>
            </td>
            <td class="p-5">
                <span class="px-3 py-1 bg-purple-50 text-purple-600 rounded-lg text-[10px] font-black uppercase border border-purple-100">
                  {{ item.option }}
                </span>
            </td>
            <td class="p-5">
              <div class="flex items-center gap-2">
                <span class="text-[10px] text-gray-400 font-bold line-through">{{ item.before || '---' }}</span>
                <i class="fa-solid fa-arrow-right text-[10px] text-purple-300"></i>
                <span class="text-sm font-black text-purple-800 uppercase">{{ item.after }}</span>
              </div>
            </td>
            <td class="p-5 text-right">
              <span class="font-black text-purple-950 text-lg">{{ item.montant.toLocaleString() }}</span>
              <span class="text-[10px] font-bold text-purple-400 ml-1">Ar</span>
            </td>
          </tr>
          </tbody>
          <!-- ÉTAT VIDE -->
          <tbody v-else>
          <tr>
            <td colspan="5" class="p-24 text-center">
              <div class="flex flex-col items-center opacity-20">
                <i class="fa-solid fa-box-open text-6xl mb-4 text-purple-900"></i>
                <p class="font-black uppercase tracking-widest text-xs">Aucune donnée pour aujourd'hui</p>
              </div>
            </td>
          </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Pour une scrollbar plus jolie si le tableau déborde */
.overflow-x-auto::-webkit-scrollbar {
  height: 6px;
}
.overflow-x-auto::-webkit-scrollbar-track {
  background: #f3f4f6;
}
.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #d1d5db;
  border-radius: 10px;
}
</style>