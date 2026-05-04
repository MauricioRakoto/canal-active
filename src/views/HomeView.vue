<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

// --- ÉTATS ---
const clients = ref([])
const isLoading = ref(true)

// --- RÉCUPÉRATION DES DONNÉES ---
const fetchData = async () => {
  isLoading.value = true
  try {
    const response = await axios.get('http://localhost:8000/api/clients')
    clients.value = response.data.data
  } catch (err) {
    console.error("Erreur de récupération:", err)
  } finally {
    isLoading.value = false
  }
}

// --- FILTRE : CLIENTS AJOUTÉS AUJOURD'HUI ---
const todayClients = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  return clients.value.filter(item => {
    if (!item.created_at) return false
    return item.created_at.startsWith(today)
  })
})

// --- CLIENTS ACTIFS (date_expirer pas encore passée) ---
const clientsActifs = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  return clients.value.filter(item => {
    if (!item.date_expirer) return false
    return item.date_expirer >= today
  })
})

// --- CLIENTS EXPIRÉS ---
const clientsExpires = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  return clients.value.filter(item => {
    if (!item.date_expirer) return false
    return item.date_expirer < today
  })
})

// --- DATE FORMATÉE ---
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
        <h1 class="text-4xl font-black text-purple-950 italic uppercase tracking-tighter">
          Tableau de Bord
        </h1>
        <p class="text-purple-600 font-bold mt-1 uppercase text-xs tracking-widest flex items-center">
          <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
          {{ todayFormatted }}
        </p>
      </div>

      <!-- CARTE TOTAL -->
      <div class="bg-gradient-to-br from-purple-900 to-purple-800 px-8 py-4 rounded-3xl shadow-xl border-b-4 border-purple-950 flex items-center gap-6">
        <div class="text-left">
          <label class="text-[10px] font-black text-purple-300 uppercase tracking-widest block">
            Total Clients
          </label>
          <span class="text-3xl font-black text-white tracking-tighter">
            {{ clients.length }}
          </span>
        </div>
        <div class="bg-white/10 w-12 h-12 rounded-2xl flex items-center justify-center">
          <i class="fa-solid fa-users text-white text-xl"></i>
        </div>
      </div>
    </div>

    <!-- GRILLE DE STATS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

      <!-- Clients du jour -->
      <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-purple-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
          <i class="fa-solid fa-user-plus"></i>
        </div>
        <div>
          <p class="text-2xl font-black text-purple-950">{{ todayClients.length }}</p>
          <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Ajoutés aujourd'hui</p>
        </div>
      </div>

      <!-- Clients actifs -->
      <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-green-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
          <i class="fa-solid fa-circle-check"></i>
        </div>
        <div>
          <p class="text-2xl font-black text-green-700">{{ clientsActifs.length }}</p>
          <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Clients actifs</p>
        </div>
      </div>

      <!-- Clients expirés -->
      <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-red-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-red-100 text-red-500 rounded-xl flex items-center justify-center text-xl shadow-inner">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
          <p class="text-2xl font-black text-red-500">{{ clientsExpires.length }}</p>
          <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Expirés</p>
        </div>
      </div>

    </div>

    <!-- LOADING -->
    <div v-if="isLoading" class="flex justify-center items-center py-24">
      <div class="w-10 h-10 border-4 border-purple-200 border-t-purple-700 rounded-full animate-spin"></div>
    </div>

    <!-- TABLEAU -->
    <div v-else class="bg-white rounded-[2.5rem] shadow-2xl border border-purple-50 overflow-hidden">
      <div class="p-6 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-black text-purple-900 uppercase text-sm tracking-widest flex items-center gap-2">
          <i class="fa-solid fa-list-check text-purple-500"></i>
          Liste des clients
        </h3>
        <router-link
            to="/listes"
            class="text-xs font-bold text-purple-500 hover:text-purple-800 transition-colors uppercase tracking-widest"
        >
          Voir tout →
        </router-link>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
          <tr class="bg-purple-950 text-white text-[10px] font-black uppercase tracking-[0.2em]">
            <th class="p-5">Client</th>
            <th class="p-5">Téléphone</th>
            <th class="p-5">Type</th>
            <th class="p-5">Période</th>
            <th class="p-5">Statut</th>
          </tr>
          </thead>

          <!-- DONNÉES -->
          <tbody v-if="clients.length > 0">
          <tr
              v-for="item in clients.slice(0, 10)"
              :key="item.client_id"
              class="border-b border-gray-50 hover:bg-purple-50/50 transition-colors"
          >
            <!-- Client -->
            <td class="p-5">
              <div class="font-black text-purple-950 uppercase text-sm">
                {{ item.nom_client }} {{ item.prenom_client }}
              </div>
            </td>

            <!-- Téléphone -->
            <td class="p-5">
              <div class="text-xs font-bold text-purple-400">{{ item.tel || '---' }}</div>
            </td>

            <!-- Type -->
            <td class="p-5">
                <span class="px-3 py-1 bg-purple-50 text-purple-600 rounded-lg text-[10px] font-black uppercase border border-purple-100">
                  {{ item.type || '---' }}
                </span>
            </td>

            <!-- Période before → after -->
            <td class="p-5">
              <div class="flex items-center gap-2">
                  <span class="text-[10px] text-gray-400 font-bold line-through">
                    {{ item.before || '---' }}
                  </span>
                <i class="fa-solid fa-arrow-right text-[10px] text-purple-300"></i>
                <span class="text-sm font-black text-purple-800 uppercase">
                    {{ item.after || '---' }}
                  </span>
              </div>
            </td>

            <!-- Statut expiration -->
            <td class="p-5">
                <span
                    v-if="item.date_expirer && item.date_expirer >= new Date().toISOString().split('T')[0]"
                    class="px-3 py-1 bg-green-50 text-green-600 rounded-lg text-[10px] font-black uppercase border border-green-100"
                >
                  Actif
                </span>
              <span
                  v-else
                  class="px-3 py-1 bg-red-50 text-red-500 rounded-lg text-[10px] font-black uppercase border border-red-100"
              >
                  Expiré
                </span>
            </td>

          </tr>
          </tbody>

          <!-- ÉTAT VIDE -->
          <tbody v-else>
          <tr>
            <td colspan="5" class="p-24 text-center">
              <div class="flex flex-col items-center opacity-20">
                <i class="fa-solid fa-box-open text-6xl mb-4 text-purple-900"></i>
                <p class="font-black uppercase tracking-widest text-xs">
                  Aucun client enregistré
                </p>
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
.overflow-x-auto::-webkit-scrollbar { height: 6px; }
.overflow-x-auto::-webkit-scrollbar-track { background: #f3f4f6; }
.overflow-x-auto::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
</style>