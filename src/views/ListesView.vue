<script setup>
import { ref, onMounted, reactive, computed } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

// --- ÉTATS ---
const clients = ref([])
const isLoading = ref(true)
const searchQuery = ref('')
const searchDate = ref('')
const showEditModal = ref(false)
const isUpdating = ref(false)

const editFormData = reactive({
  client_id:     null,
  nom_client:    '',
  prenom_client: '',
  tel:           '',
  type:          '',
  before:        '',
  after:         '',
  heure_active:  '',
  date_fin:      '',
  date_expirer:  '',
})

// --- RÉCUPÉRATION DES DONNÉES ---
const fetchClients = async () => {
  isLoading.value = true
  try {
    const response = await axios.get('http://localhost:8000/api/clients')
    clients.value = response.data.data.map(item => ({
      client_id:     item.client_id,
      nom_client:    item.nom_client    || '',
      prenom_client: item.prenom_client || '',
      tel:           item.tel           || '',
      type:          item.type          || '',
      before:        item.before        || '',
      after:         item.after         || '',
      heure_active:  item.heure_active  || '00:00:00',
      date_fin:      item.date_fin      || '',
      date_expirer:  item.date_expirer  || '',
      created_at:    item.created_at    ? item.created_at.split('T')[0] : '',
    })).sort((a, b) => b.created_at.localeCompare(a.created_at))

  } catch (err) {
    console.error("Erreur Backend Laravel:", err)
    alert("Impossible de charger les données. Vérifiez que l'API Laravel est lancée.")
  } finally {
    isLoading.value = false
  }
}

// --- FILTRE DYNAMIQUE ---
const filteredClients = computed(() => {
  return clients.value.filter(item => {
    // Filtre par date
    let matchDate = true
    if (searchDate.value) {
      matchDate = item.created_at === searchDate.value
    }
    // Filtre par texte
    const search = searchQuery.value.toLowerCase()
    const matchText =
        item.nom_client.toLowerCase().includes(search)    ||
        item.prenom_client.toLowerCase().includes(search) ||
        item.tel.includes(search)                          ||
        item.type.toLowerCase().includes(search)
    return matchDate && matchText
  })
})

// --- STATUT EXPIRATION ---
const getStatut = (date_expirer) => {
  if (!date_expirer) return 'inconnu'
  const today = new Date().toISOString().split('T')[0]
  return date_expirer >= today ? 'actif' : 'expiré'
}

// --- OUVRIR MODAL ÉDITION ---
const openEditModal = (item) => {
  Object.assign(editFormData, { ...item })
  showEditModal.value = true
}

// --- MISE À JOUR ---
const updateClient = async () => {
  isUpdating.value = true
  try {
    await axios.put(
        `http://localhost:8000/api/clients/${editFormData.client_id}`,
        editFormData
    )
    showEditModal.value = false
    await fetchClients()
  } catch (err) {
    alert("Erreur lors de la mise à jour.")
    console.error(err)
  } finally {
    isUpdating.value = false
  }
}

// --- SUPPRESSION ---
const handleDelete = async (id) => {
  if (confirm("Supprimer définitivement ce client ?")) {
    try {
      await axios.delete(`http://localhost:8000/api/clients/${id}`)
      await fetchClients()
    } catch (err) {
      alert("Erreur lors de la suppression.")
    }
  }
}


// --- FORMATAGE DE DATE ---
const formatDate = (dateString) => {
  if (!dateString) return '---'
  const date = new Date(dateString)
  if (isNaN(date)) return dateString // Sécurité si le format est déjà différent
  return date.toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}

const printList = () => window.print()

onMounted(fetchClients)
</script>

<template>
  <div  class="max-w-6xl mx-auto p-4 mb-10">
    <div style="margin-bottom: 20px" class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row justify-between items-center gap-6 print:hidden">
    <div >
      <h1 style="margin-bottom: 10px" class="text-4xl font-black text-black italic uppercase tracking-tighter flex items-center gap-3">
        <span class="w-1.5 h-8 bg-black"></span>
        Liste des Clients
      </h1>
      <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mt-2">
        {{ filteredClients.length }} Enregistrement(s) au total
      </p>
    </div>

    <div class="flex flex-wrap gap-3">
      <div class="flex flex-col">
        <input v-model="searchQuery" type="text" placeholder="Nom, Tel..."
               class="p-3 bg-gray-50 border border-gray-200 rounded-lg outline-none font-bold text-sm focus:border-black transition-all w-48" />
      </div>
      <div class="flex flex-col">
        <input v-model="searchDate" type="date"
               class="p-3 bg-gray-50 border border-gray-200 rounded-lg outline-none font-bold text-sm focus:border-black" />
      </div>
      <div class="flex items-end gap-2">
        <button @click="printList"
                class="p-3 bg-gray-50 border border-gray-200 rounded-lg outline-none font-bold text-sm focus:border-black">
          <i class="fa-solid fa-print">Imprimer</i>
        </button>
        <button @click="router.push('/new')"
                class="p-3.5 bg-black text-white rounded-lg hover:bg-gray-900 transition-all font-black text-[10px] uppercase tracking-widest px-6 shadow-lg">
          <i class="fa-solid fa-plus mr-2"></i>Nouveau
        </button>
      </div>
    </div>
  </div>

    <div style="margin-bottom: 10px" class="bg-white rounded-xl shadow-2xl overflow-hidden border border-gray-100">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
          <tr class="bg-black text-white text-[10px] font-black uppercase tracking-[0.2em]">
            <th class="p-6 text-center w-20">ID</th>
            <th class="p-6">Identité Client</th>
            <th class="p-6">Contact</th>
            <th class="p-6">Type</th>
            <th class="p-6">Flux Offre</th>
            <th class="p-6">Échéance</th>
            <th class="p-6 text-center">État</th>
            <th class="p-6 text-center print:hidden">Gestion</th>
          </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">

          <tr v-if="isLoading">
            <td colspan="8" class="p-24 text-center">
              <div class="flex flex-col items-center gap-4">
                <i class="fa-solid fa-circle-notch animate-spin text-4xl text-black"></i>
                <span class="text-[10px] font-black text-black uppercase tracking-widest">Synchronisation...</span>
              </div>
            </td>
          </tr>

          <tr v-else v-for="item in filteredClients" :key="item.client_id"
              class="hover:bg-gray-50 transition-all group">

            <td class="p-6 text-center font-black text-gray-300 group-hover:text-black">#{{ item.client_id }}</td>

            <td class="p-6">
              <div class="font-black text-black uppercase text-sm tracking-tight">
                {{ item.nom_client }} {{ item.prenom_client }}
              </div>
              <div class="text-[9px] text-gray-400 font-black uppercase mt-1">
                Activé à : {{ item.heure_active ? item.heure_active.substring(0, 5) : '--:--' }}
              </div>
            </td>

            <td class="p-6 text-sm font-black text-black italic">{{ item.tel || '---' }}</td>

            <td class="p-6">
                <span class="px-3 py-1.5 bg-gray-100 text-black rounded text-[9px] font-black uppercase border border-gray-200">
                  {{ item.type || '---' }}
                </span>
            </td>

            <td class="p-6">
              <div class="flex items-center gap-3">

                <i class="fa-solid fa-chevron-right text-[10px] text-black"></i>
                <span class="text-xs font-black text-black uppercase tracking-tighter bg-gray-100 px-2 py-1 rounded">
                    {{ item.after || '---' }}
                  </span>
              </div>
            </td>

            <td class="p-6 text-sm font-black text-black">
              {{ formatDate(item.date_expirer) }}
            </td>

            <td class="p-6 text-center">
                <span v-if="getStatut(item.date_expirer) === 'actif'"
                      class="px-4 py-1.5 bg-black text-white rounded-full text-[9px] font-black uppercase tracking-widest">
                  Actif
                </span>
              <span v-else
                    class="px-4 py-1.5 bg-white text-gray-300 border border-gray-200 rounded-full text-[9px] font-black uppercase tracking-widest">
                  Expiré
                </span>
            </td>

            <td class="p-6 print:hidden">
              <div class="flex justify-center gap-3">
                <div class="flex justify-center gap-2">

                  <button @click="openEditModal(item)"

                          class="p-2 text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-600 hover:text-white transition-all">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />

                    </svg>

                  </button>

                  <button @click="handleDelete(item.client_id)"

                          class="p-2 text-rose-600 bg-rose-50 rounded-xl hover:bg-rose-600 hover:text-white transition-all">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />

                    </svg>

                  </button>

                </div>
              </div>
            </td>
          </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-if="showEditModal"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm p-4">
      <div class="bg-white rounded-xl p-10 max-w-lg w-full shadow-2xl border border-gray-200">

        <h3 class="text-3xl font-black text-black mb-8 flex items-center gap-4 italic uppercase tracking-tighter">
          <span class="w-1.5 h-6 bg-black"></span>
          Édition Client
        </h3>

        <div class="space-y-6">
          <div class="grid grid-cols-2 gap-6">
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase tracking-widest mb-2">Nom de famille</label>
              <input v-model="editFormData.nom_client" type="text"
                     class="p-4 bg-white border-2 border-gray-100 rounded-lg focus:border-black outline-none font-black text-black uppercase text-sm transition-all" />
            </div>
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase tracking-widest mb-2">Prénom</label>
              <input v-model="editFormData.prenom_client" type="text"
                     class="p-4 bg-white border-2 border-gray-100 rounded-lg focus:border-black outline-none font-black text-black uppercase text-sm transition-all" />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-6">
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase tracking-widest mb-2">Téléphone</label>
              <input v-model="editFormData.tel" type="tel"
                     class="p-4 bg-white border-2 border-gray-100 rounded-lg focus:border-black outline-none font-black text-black text-sm transition-all" />
            </div>
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase tracking-widest mb-2">Type Action</label>
              <select v-model="editFormData.type" class="p-4 bg-white border-2 border-gray-100 rounded-lg outline-none font-black text-black text-sm uppercase">
                <option>Abonnement</option>
                <option>Réabonnement</option>
                <option>Vente</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-6">
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase tracking-widest mb-2">Ancienne Offre</label>
              <select v-model="editFormData.before" class="p-4 bg-gray-50 border border-gray-200 rounded-lg outline-none font-black text-black text-sm">
                <option value="">Aucun</option>
                <option>Access</option>
                <option>Access +</option>
                <option>Evasion</option>
                <option>Tout Canal</option>
              </select>
            </div>
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase tracking-widest mb-2">Nouvelle Offre</label>
              <select v-model="editFormData.after"
                      class="p-4 bg-black text-white rounded-lg outline-none font-black text-sm uppercase tracking-widest">
                <option>Access</option>
                <option>Access +</option>
                <option>Evasion</option>
                <option>Tout Canal</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-6">
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase tracking-widest mb-2">Date Fin</label>
              <input v-model="editFormData.date_fin" type="date"
                     class="p-4 bg-white border-2 border-gray-100 rounded-lg outline-none font-black text-black" />
            </div>
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase tracking-widest mb-2">Expiration</label>
              <input v-model="editFormData.date_expirer" type="date"
                     class="p-4 bg-white border-2 border-gray-100 rounded-lg outline-none font-black text-black" />
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-10">
          <button @click="showEditModal = false"
                  class="py-5 bg-white border-2 border-gray-100 text-gray-400 font-black uppercase text-[10px] tracking-widest rounded-lg hover:border-black hover:text-black transition-all">
            Fermer
          </button>
          <button @click="updateClient" :disabled="isUpdating"
                  class="py-5 bg-black text-white font-black uppercase text-[10px] tracking-widest rounded-lg hover:bg-gray-900 transition-all disabled:opacity-50 shadow-xl">
            <span v-if="!isUpdating">Mettre à jour</span>
            <i v-else class="fa-solid fa-circle-notch animate-spin text-xl"></i>
          </button>
        </div>
      </div>
    </div>

  </div>
</template>

<style scoped>
.overflow-x-auto::-webkit-scrollbar { height: 6px; }
.overflow-x-auto::-webkit-scrollbar-track { background: #f3f4f6; }
.overflow-x-auto::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
</style>