<script setup>
import { ref, onMounted, reactive } from 'vue'
import axios from 'axios'

// --- ÉTATS ---
const activations = ref([])
const filteredActivations = ref([])
const isLoading = ref(true)
const searchDate = ref('')

// États pour le Modal de modification
const showEditModal = ref(false)
const isUpdating = ref(false)
const editFormData = reactive({
  id: null, // Très important : sera utilisé pour l'URL PUT
  nom: '',
  prenom: '',
  tel: '',
  montant: 0,
  after: '',
  option: ''
})

// --- RÉCUPÉRATION DES DONNÉES (Express Port 5000) ---
const fetchActivations = async () => {
  isLoading.value = true
  try {
    const response = await axios.get('http://localhost:5000/api/activations')
    activations.value = response.data
    applyFilter()
  } catch (err) {
    console.error("Erreur de synchronisation backend:", err)
  } finally {
    isLoading.value = false
  }
}

// --- LOGIQUE DE RECHERCHE ---
const applyFilter = () => {
  if (!searchDate.value) {
    filteredActivations.value = activations.value
    return
  }
  filteredActivations.value = activations.value.filter(item => {
    if (!item.dateActivation) return false
    const dateObj = new Date(item.dateActivation)
    const formattedItemDate = `${dateObj.getFullYear()}-${String(dateObj.getMonth() + 1).padStart(2, '0')}-${String(dateObj.getDate()).padStart(2, '0')}`
    return formattedItemDate === searchDate.value
  })
}

// --- ACTIONS : MODIFIER ---
const openEditModal = (item) => {
  // On remplit le formulaire réactif avec les données de la ligne
  editFormData.id = item.id
  editFormData.nom = item.nom
  editFormData.prenom = item.prenom
  editFormData.tel = item.tel
  editFormData.montant = item.montant
  editFormData.after = item.after
  editFormData.option = item.option
  showEditModal.value = true
}

const updateActivation = async () => {
  isUpdating.value = true
  try {
    // Appel de la nouvelle méthode UPDATE de votre controller
    await axios.put(`http://localhost:5000/api/activations/${editFormData.id}`, editFormData)
    showEditModal.value = false
    await fetchActivations() // Rafraîchissement automatique
  } catch (err) {
    alert("Erreur lors de la mise à jour")
  } finally {
    isUpdating.value = false
  }
}

// --- ACTIONS : SUPPRIMER ---
const handleDelete = async (id) => {
  if (confirm("🚨 Supprimer définitivement cet enregistrement ?")) {
    try {
      // Appel de la nouvelle méthode DELETE de votre controller
      await axios.delete(`http://localhost:5000/api/activations/${id}`)
      await fetchActivations()
    } catch (err) {
      alert("Erreur lors de la suppression")
    }
  }
}

const handleSearch = async () => { await fetchActivations() }
const resetSearch = () => { searchDate.value = ''; filteredActivations.value = activations.value }
const formatDate = (dateStr) => new Date(dateStr).toLocaleDateString('fr-FR')

onMounted(fetchActivations)
</script>

<template>
  <div class="max-w-6xl mx-auto p-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl border border-purple-100 overflow-hidden relative">

      <div class="p-8 bg-gradient-to-r from-purple-50 to-white border-b border-purple-100 flex flex-col lg:flex-row justify-between items-center gap-6">
        <div>
          <h2 class="text-3xl font-black text-purple-950 italic">AKO PLUS Archives</h2>
          <p class="text-purple-600 font-medium">Synchronisé avec Express (Port 5000)</p>
        </div>
        <div class="flex gap-3">
          <input v-model="searchDate" type="date" class="p-3.5 border-2 border-purple-100 rounded-2xl outline-none focus:border-purple-600 font-bold text-purple-900" />
          <button @click="handleSearch" class="px-6 py-3.5 bg-purple-700 text-white font-black rounded-2xl hover:bg-purple-800 transition-all">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>
        </div>
      </div>

      <div v-if="filteredActivations.length > 0 && !isLoading" class="overflow-x-auto">
        <table class="w-full text-left">
          <thead class="bg-purple-900 text-white uppercase text-[10px] font-black tracking-widest">
          <tr>
            <th class="p-6">Abonné</th>
            <th class="p-6 text-center">Montant</th>
            <th class="p-6 text-center">Date</th>
            <th class="p-6 text-center">Actions</th>
          </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
          <tr v-for="item in filteredActivations" :key="item.id" class="hover:bg-purple-50/40 transition-all">
            <td class="p-6">
              <div class="text-purple-950 font-black text-lg">{{ item.nom }} {{ item.prenom }}</div>
              <div class="text-[10px] text-gray-400 font-bold tracking-widest">{{ item.tel }}</div>
            </td>
            <td class="p-6 text-center font-black text-green-700">{{ item.montant.toLocaleString() }} Ar</td>
            <td class="p-6 text-center text-gray-400 text-sm italic">{{ formatDate(item.dateActivation) }}</td>
            <td class="p-6">
              <div class="flex justify-center gap-2">
                <button @click="openEditModal(item)" class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
                <button @click="handleDelete(item.id)" class="w-10 h-10 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm">
                  <i class="fa-solid fa-trash-can"></i>
                </button>
              </div>
            </td>
          </tr>
          </tbody>
        </table>
      </div>

      <div v-else-if="!isLoading" class="p-32 text-center text-gray-300">
        <i class="fa-solid fa-database text-6xl mb-4 opacity-10"></i>
        <h3 class="text-xl font-black uppercase tracking-widest opacity-20">Base de données vide</h3>
      </div>
    </div>

    <transition name="modal">
      <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-purple-950/60 backdrop-blur-sm">
        <div class="bg-white rounded-[2.5rem] p-10 max-w-lg w-full shadow-2xl">
          <h3 class="text-2xl font-black text-purple-900 mb-8 flex items-center gap-3">
            <i class="fa-solid fa-user-pen text-blue-500"></i> Modifier l'entrée
          </h3>

          <form @submit.prevent="updateActivation" class="space-y-5">
            <div class="grid grid-cols-2 gap-4">
              <div class="flex flex-col">
                <label class="text-[10px] font-black text-blue-600 uppercase tracking-widest ml-2 mb-1">Nom</label>
                <input v-model="editFormData.nom" type="text" class="p-4 bg-gray-50 border-2 border-gray-100 rounded-2xl outline-none focus:border-blue-500 font-bold" required />
              </div>
              <div class="flex flex-col">
                <label class="text-[10px] font-black text-blue-600 uppercase tracking-widest ml-2 mb-1">Prénom</label>
                <input v-model="editFormData.prenom" type="text" class="p-4 bg-gray-50 border-2 border-gray-100 rounded-2xl outline-none focus:border-blue-500 font-bold" required />
              </div>
            </div>

            <div class="flex flex-col">
              <label class="text-[10px] font-black text-blue-600 uppercase tracking-widest ml-2 mb-1">Téléphone</label>
              <input v-model="editFormData.tel" type="tel" class="p-4 bg-gray-50 border-2 border-gray-100 rounded-2xl outline-none focus:border-blue-500 font-bold" required />
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div class="flex flex-col">
                <label class="text-[10px] font-black text-blue-600 uppercase tracking-widest ml-2 mb-1">Montant (Ar)</label>
                <input v-model.number="editFormData.montant" type="number" class="p-4 bg-gray-50 border-2 border-gray-100 rounded-2xl font-black text-green-600" required />
              </div>
              <div class="flex flex-col">
                <label class="text-[10px] font-black text-blue-600 uppercase tracking-widest ml-2 mb-1">Forfait</label>
                <select v-model="editFormData.after" class="p-4 bg-gray-50 border-2 border-gray-100 rounded-2xl outline-none focus:border-blue-500 font-bold appearance-none">
                  <option>Access</option>
                  <option>Evasion</option>
                  <option>Tout Canal</option>
                </select>
              </div>
            </div>

            <div class="flex gap-4 pt-6">
              <button type="button" @click="showEditModal = false" class="flex-1 py-4 bg-gray-100 text-gray-500 font-black rounded-2xl uppercase text-[10px] tracking-widest">Annuler</button>
              <button type="submit" :disabled="isUpdating" class="flex-[2] py-4 bg-blue-600 text-white font-black rounded-2xl shadow-xl hover:bg-blue-700 transition-all uppercase text-[10px] tracking-widest">
                <span v-if="!isUpdating">Sauvegarder</span>
                <i v-else class="fa-solid fa-spinner animate-spin"></i>
              </button>
            </div>
          </form>
        </div>
      </div>
    </transition>
  </div>
</template>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: all 0.3s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; transform: scale(0.9); }
</style>