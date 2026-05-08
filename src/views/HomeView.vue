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
  <div class="max-w-7xl mx-auto p-8">

    <div class="mb-12 flex flex-col md:flex-row justify-between items-end gap-6 border-b border-gray-100 pb-8">
      <div class="mb-2">
        <h1 style="margin-bottom: 10px" class="text-5xl font-black text-black italic uppercase tracking-tighter mb-3">
          Tableau de Bord
        </h1>
        <p class="text-black font-bold uppercase text-xs tracking-[0.2em] flex items-center">
          <span class="w-2.5 h-2.5 bg-green-500 rounded-full mr-3 animate-pulse"></span>
          {{ todayFormatted }}
        </p>
      </div>

      <div class="bg-black px-10 py-6 rounded-2xl shadow-2xl flex items-center gap-8 mb-2">
        <div class="text-left">
          <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest block mb-1">
            Total Clients
          </label>
          <span class="text-4xl font-black text-white tracking-tighter">
            {{ clients.length }}
          </span>
        </div>
        <div class="bg-white/10 w-14 h-14 rounded-xl flex items-center justify-center">
          <i class="fa-solid fa-users text-white text-2xl"></i>
        </div>
      </div>
    </div>

    <div style="margin-bottom: 20px" class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">

      <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 flex items-center gap-6 group hover:border-black transition-all">
        <div class="w-14 h-14 bg-gray-50 text-black rounded-lg flex items-center justify-center text-2xl border border-gray-100">
          <i class="fa-solid fa-user-plus"></i>
        </div>
        <div>
          <p class="text-3xl font-black text-black mb-1">{{ todayClients.length }}</p>
          <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest">Ajoutés aujourd'hui</p>
        </div>
      </div>

      <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 flex items-center gap-6 group hover:border-green-500 transition-all">
        <div class="w-14 h-14 bg-green-50 text-green-600 rounded-lg flex items-center justify-center text-2xl border border-green-100">
          <i class="fa-solid fa-circle-check"></i>
        </div>
        <div>
          <p class="text-3xl font-black text-black mb-1">{{ clientsActifs.length }}</p>
          <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest">Clients actifs</p>
        </div>
      </div>

      <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 flex items-center gap-6 group hover:border-red-500 transition-all">
        <div class="w-14 h-14 bg-red-50 text-red-500 rounded-lg flex items-center justify-center text-2xl border border-red-100">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
          <p class="text-3xl font-black text-black mb-1">{{ clientsExpires.length }}</p>
          <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest">Expirés</p>
        </div>
      </div>

    </div>

    <div v-if="isLoading" class="flex justify-center items-center py-32">
      <div class="w-12 h-12 border-[3px] border-gray-100 border-t-black rounded-full animate-spin"></div>
    </div>

    <div v-else class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-white">
        <h3 class="font-black text-black uppercase text-sm tracking-[0.2em] flex items-center gap-3">
          <span class="w-1 h-5 bg-black"></span>
          Liste des clients
        </h3>
        <router-link to="/listes"
                     class="text-[10px] font-black text-gray-400 hover:text-black transition-colors uppercase tracking-widest border-b-2 border-transparent hover:border-black pb-1">
          Voir tout l'annuaire →
        </router-link>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
          <tr class="bg-black text-white text-[10px] font-black uppercase tracking-[0.2em]">
            <th class="px-8 py-6">Client</th>
            <th class="px-8 py-6">Coordonnées</th>
            <th class="px-8 py-6">Offre</th>
            <th class="px-8 py-6">Validité</th>
            <th class="px-8 py-6 text-right">Statut</th>
          </tr>
          </thead>

          <tbody v-if="clients.length > 0" class="divide-y divide-gray-50">
          <tr v-for="item in clients.slice(0, 10)" :key="item.client_id"
              class="hover:bg-gray-50/80 transition-colors group">

            <td class="px-8 py-6">
              <div class="font-black text-black uppercase text-[15px] mb-0.5">
                {{ item.nom_client }} {{ item.prenom_client }}
              </div>
              <div class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">ID: #{{ item.client_id }}</div>
            </td>

            <td class="px-8 py-6">
              <div class="text-sm font-bold text-black mb-1">{{ item.tel || '---' }}</div>
              <div class="text-[10px] text-gray-400 uppercase font-black">Téléphone</div>
            </td>

            <td class="px-8 py-6">
                <span class="px-3 py-1.5 bg-black text-white rounded-sm text-[10px] font-black uppercase tracking-widest">
                  {{ item.type || '---' }}
                </span>
            </td>

            <td class="px-8 py-6">
              <div class="flex items-center gap-3 mb-1">
                <span class="text-sm font-black text-black uppercase">
                    {{ item.after || '---' }}
                </span>
              </div>
              <div class="text-[10px] text-gray-400 uppercase font-black tracking-tighter italic">Date d'échéance</div>
            </td>

            <td class="px-8 py-6 text-right">
                <span
                    v-if="item.date_expirer && item.date_expirer >= new Date().toISOString().split('T')[0]"
                    class="inline-block px-4 py-1 border-2 border-black text-black text-[10px] font-black uppercase tracking-widest">
                  Actif
                </span>
              <span v-else
                    class="inline-block px-4 py-1 border-2 border-red-500 text-red-500 text-[10px] font-black uppercase tracking-widest">
                  Expiré
                </span>
            </td>

          </tr>
          </tbody>

          <tbody v-else>
          <tr>
            <td colspan="5" class="p-32 text-center">
              <div class="flex flex-col items-center">
                <i class="fa-solid fa-fingerprint text-5xl mb-6 text-black opacity-10"></i>
                <p class="font-black uppercase tracking-[0.3em] text-[10px] text-gray-400">Base de données vide</p>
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