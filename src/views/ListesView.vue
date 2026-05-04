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

const printList = () => window.print()

onMounted(fetchClients)
</script>

<template>
  <div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="bg-white p-6 rounded-[2rem] shadow-xl mb-6 flex flex-col md:flex-row justify-between items-center gap-4 print:hidden">
      <div>
        <h1 class="text-2xl font-black text-purple-950 italic">LISTE DES CLIENTS</h1>
        <p class="text-[10px] font-bold text-purple-400 uppercase tracking-widest">
          {{ filteredClients.length }} client(s) trouvé(s)
        </p>
      </div>

      <div class="flex flex-wrap gap-2">
        <!-- Recherche texte -->
        <input
            v-model="searchQuery"
            type="text"
            placeholder="Rechercher..."
            class="p-3 bg-gray-100 rounded-2xl outline-none font-bold text-sm focus:ring-2 ring-purple-300"
        />
        <!-- Filtre par date -->
        <input
            v-model="searchDate"
            type="date"
            class="p-3 bg-gray-100 rounded-2xl outline-none font-bold text-sm"
        />
        <!-- Imprimer -->
        <button @click="printList"
                class="p-3 bg-purple-950 text-white rounded-2xl hover:bg-purple-800 transition-all">
          <i class="fa-solid fa-print"></i>
        </button>
        <!-- Ajouter -->
        <button @click="router.push('/new')"
                class="p-3 bg-green-600 text-white rounded-2xl hover:bg-green-500 transition-all font-black text-sm px-5">
          <i class="fa-solid fa-plus mr-2"></i>Nouveau
        </button>
      </div>
    </div>

    <!-- TABLEAU -->
    <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-purple-50">
      <div class="overflow-x-auto">
        <table class="w-full text-left">
          <thead>
          <tr class="bg-purple-950 text-white text-[10px] font-black uppercase tracking-widest">
            <th class="p-5 text-center w-16">ID</th>
            <th class="p-5">Client</th>
            <th class="p-5">Téléphone</th>
            <th class="p-5">Type</th>
            <th class="p-5">Période</th>
            <th class="p-5">Expiration</th>
            <th class="p-5 text-center">Statut</th>
            <th class="p-5 text-center print:hidden">Actions</th>
          </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">

          <!-- CHARGEMENT -->
          <tr v-if="isLoading">
            <td colspan="8" class="p-20 text-center text-purple-300 font-bold animate-pulse">
              Chargement des données...
            </td>
          </tr>

          <!-- DONNÉES -->
          <tr
              v-else
              v-for="item in filteredClients"
              :key="item.client_id"
              class="hover:bg-purple-50/50 transition-all"
          >
            <!-- ID -->
            <td class="p-5 text-center font-bold text-gray-400">#{{ item.client_id }}</td>

            <!-- Client -->
            <td class="p-5">
              <div class="font-black text-purple-950 uppercase text-sm">
                {{ item.nom_client }} {{ item.prenom_client }}
              </div>
              <div class="text-[10px] text-gray-400 font-bold">
                {{ item.heure_active ? item.heure_active.substring(0, 5) : '--:--' }}
              </div>
            </td>

            <!-- Téléphone -->
            <td class="p-5 text-sm font-bold text-gray-600">{{ item.tel || '---' }}</td>

            <!-- Type -->
            <td class="p-5">
                <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-[10px] font-black uppercase border border-purple-200">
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

            <!-- Date expiration -->
            <td class="p-5 text-sm font-bold text-gray-600">
              {{ item.date_expirer || '---' }}
            </td>

            <!-- Statut -->
            <td class="p-5 text-center">
                <span
                    v-if="getStatut(item.date_expirer) === 'actif'"
                    class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-[10px] font-black uppercase border border-green-200"
                >
                  Actif
                </span>
              <span
                  v-else-if="getStatut(item.date_expirer) === 'expiré'"
                  class="px-3 py-1 bg-red-50 text-red-500 rounded-full text-[10px] font-black uppercase border border-red-200"
              >
                  Expiré
                </span>
              <span v-else
                    class="px-3 py-1 bg-gray-50 text-gray-400 rounded-full text-[10px] font-black uppercase border border-gray-200"
              >
                  Inconnu
                </span>
            </td>

            <!-- Actions -->
            <td class="p-5 print:hidden">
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
            </td>
          </tr>

          </tbody>
        </table>
      </div>

      <!-- VIDE -->
      <div v-if="filteredClients.length === 0 && !isLoading"
           class="p-20 text-center">
        <div class="flex flex-col items-center opacity-20">
          <i class="fa-solid fa-box-open text-6xl mb-4 text-purple-900"></i>
          <p class="font-black uppercase tracking-widest text-xs">Aucun client trouvé</p>
        </div>
      </div>
    </div>

    <!-- MODAL ÉDITION -->
    <div v-if="showEditModal"
         class="fixed inset-0 z-50 flex items-center justify-center bg-purple-950/60 backdrop-blur-sm p-4">
      <div class="bg-white rounded-[2.5rem] p-8 max-w-lg w-full shadow-2xl">

        <h3 class="text-xl font-black text-purple-900 mb-6 flex items-center gap-3">
          <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-pen"></i>
          </div>
          Modifier le client
        </h3>

        <div class="space-y-4">

          <!-- Nom / Prénom -->
          <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-purple-500 uppercase mb-1">Nom</label>
              <input v-model="editFormData.nom_client" type="text"
                     class="p-3 bg-gray-50 rounded-2xl outline-none font-bold focus:ring-2 ring-purple-200" />
            </div>
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-purple-500 uppercase mb-1">Prénom</label>
              <input v-model="editFormData.prenom_client" type="text"
                     class="p-3 bg-gray-50 rounded-2xl outline-none font-bold focus:ring-2 ring-purple-200" />
            </div>
          </div>

          <!-- Téléphone / Type -->
          <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-purple-500 uppercase mb-1">Téléphone</label>
              <input v-model="editFormData.tel" type="tel"
                     class="p-3 bg-gray-50 rounded-2xl outline-none font-bold focus:ring-2 ring-purple-200" />
            </div>
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-purple-500 uppercase mb-1">Type</label>
              <select v-model="editFormData.type"
                      class="p-3 bg-gray-50 rounded-2xl outline-none font-bold">
                <option>Abonnement</option>
                <option>Réabonnement</option>
                <option>Vente</option>
              </select>
            </div>
          </div>

          <!-- Before / After -->
          <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-purple-500 uppercase mb-1">Before</label>
              <select v-model="editFormData.before"
                      class="p-3 bg-gray-50 rounded-2xl outline-none font-bold">
                <option value="">Aucun</option>
                <option>Access</option>
                <option>Access +</option>
                <option>Evasion</option>
                <option>Tout Canal</option>
              </select>
            </div>
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-purple-500 uppercase mb-1">After</label>
              <select v-model="editFormData.after"
                      class="p-3 bg-purple-50 rounded-2xl outline-none font-bold text-purple-900">
                <option>Access</option>
                <option>Access +</option>
                <option>Evasion</option>
                <option>Tout Canal</option>
              </select>
            </div>
          </div>

          <!-- Date fin / Date expiration -->
          <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-purple-500 uppercase mb-1">Date fin</label>
              <input v-model="editFormData.date_fin" type="date"
                     class="p-3 bg-gray-50 rounded-2xl outline-none font-bold" />
            </div>
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-purple-500 uppercase mb-1">Date expiration</label>
              <input v-model="editFormData.date_expirer" type="date"
                     class="p-3 bg-gray-50 rounded-2xl outline-none font-bold" />
            </div>
          </div>

        </div>

        <!-- Boutons modal -->
        <div class="grid grid-cols-2 gap-4 mt-6">
          <button @click="showEditModal = false"
                  class="py-4 bg-gray-100 text-gray-600 font-black rounded-2xl hover:bg-gray-200 transition-all">
            Annuler
          </button>
          <button @click="updateClient" :disabled="isUpdating"
                  class="py-4 bg-purple-900 text-white font-black rounded-2xl hover:bg-purple-800 transition-all disabled:opacity-50">
            <span v-if="!isUpdating">
              <i class="fa-solid fa-floppy-disk mr-2"></i>Enregistrer
            </span>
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