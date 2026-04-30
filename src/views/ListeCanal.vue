<script setup>
import { ref, onMounted, reactive, computed } from 'vue'
import axios from 'axios'

// --- ÉTATS ---
const activations = ref([])
const isLoading = ref(true)
const searchQuery = ref('')

const getTodayDate = () => {
  const today = new Date()
  return today.toISOString().split('T')[0]
}
const searchDate = ref(getTodayDate())

// États pour le Modal
const showEditModal = ref(false)
const isUpdating = ref(false)
const editFormData = reactive({
  id: null, nom: '', prenom: '', tel: '', montant: 0, after: '', option: ''
})

// --- RÉCUPÉRATION ---
const fetchActivations = async () => {
  isLoading.value = true
  try {
    const response = await axios.get('http://localhost:5000/api/activations')
    activations.value = response.data.sort((a, b) => new Date(a.dateActivation) - new Date(b.dateActivation))
  } catch (err) {
    console.error("Erreur:", err)
  } finally {
    isLoading.value = false
  }
}

// Mise à jour automatique du prix dans le modal
const updatePriceOnSelection = () => {
  const prices = { 'Access': 36000, 'Evasion': 60000, 'Access +': 80000, 'Tout Canal': 120000 }
  if (prices[editFormData.after]) {
    editFormData.montant = prices[editFormData.after]
  }
}

const getLabelMontant = (item) => {
  const prices = { 'Access': "36 000", 'Evasion': "60 000", 'Access +': "80 000", 'Tout Canal': "120 000" }
  return prices[item.after] || (item.montant ? item.montant.toLocaleString() : "0")
}

// --- FILTRE ---
const filteredActivations = computed(() => {
  return activations.value.filter(item => {
    let matchDate = true
    if (searchDate.value) {
      const dateObj = new Date(item.dateActivation)
      const formattedItemDate = dateObj.toISOString().split('T')[0]
      matchDate = formattedItemDate === searchDate.value
    }
    const search = searchQuery.value.toLowerCase()
    const matchText = (item.nom || '').toLowerCase().includes(search) ||
        (item.prenom || '').toLowerCase().includes(search) ||
        (item.tel || '').includes(search)
    return matchDate && matchText
  })
})

// --- ACTIONS ---
const openEditModal = (item) => {
  Object.assign(editFormData, { ...item }) // Clone pour éviter de modifier la ligne directemenet
  showEditModal.value = true
}

const updateActivation = async () => {
  isUpdating.value = true
  try {
    await axios.put(`http://localhost:5000/api/activations/${editFormData.id}`, editFormData)
    showEditModal.value = false
    await fetchActivations()
  } catch (err) {
    alert("Erreur lors de la mise à jour")
  } finally {
    isUpdating.value = false
  }
}

const handleDelete = async (id) => {
  if (confirm("🚨 Supprimer définitivement ?")) {
    try {
      await axios.delete(`http://localhost:5000/api/activations/${id}`)
      await fetchActivations()
    } catch (err) {
      alert("Erreur suppression")
    }
  }
}

const formatTime = (dateStr) => new Date(dateStr).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })

onMounted(fetchActivations)

const printList = () => {
  window.print()
}
</script>

<template>
  <div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-6xl mx-auto">

      <!-- HEADER FIXE (Masqué à l'impression via 'print:hidden') -->
      <div class="sticky top-0 z-30 bg-gray-50/95 backdrop-blur-sm pb-6 print:hidden">
        <div class="flex flex-col md:flex-row gap-4 items-center justify-between bg-white p-6 rounded-[2rem] shadow-xl border border-purple-50">
          <div>
            <h1 class="text-2xl font-black text-purple-950 uppercase italic tracking-tighter">Archives Flux</h1>
            <p class="text-[10px] font-bold text-purple-400 uppercase tracking-widest">Gestion des activations</p>
          </div>

          <div class="flex gap-3 w-full md:w-auto">
            <input v-model="searchQuery" type="text" placeholder="Rechercher..."
                   class="flex-1 md:w-64 pl-4 pr-4 py-3 bg-purple-50/50 border-2 border-transparent rounded-2xl focus:border-purple-500 focus:bg-white outline-none font-bold transition-all" />

            <input v-model="searchDate" type="date"
                   class="p-3 bg-purple-50/50 border-2 border-transparent rounded-2xl focus:border-purple-600 focus:bg-white outline-none font-bold text-purple-900" />

            <!-- BOUTON IMPRIMER -->
            <button @click="printList" class="flex items-center gap-2 px-5 py-3 bg-purple-950 text-white rounded-2xl font-black hover:bg-purple-800 transition-all shadow-lg active:scale-95">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
              </svg>
              <span class="hidden md:inline text-xs uppercase tracking-widest">Imprimer</span>
            </button>
          </div>
        </div>
      </div>

      <!-- TITRE D'IMPRESSION (Visible uniquement sur papier) -->
      <div class="hidden print:block text-center mb-8">
        <h1 class="text-2xl font-bold uppercase">Rapport d'Activations - {{ searchDate }}</h1>
        <p>Généré le {{ new Date().toLocaleString() }}</p>
      </div>


      <!-- TABLEAU -->
      <div class="bg-white rounded-[2.5rem] shadow-2xl border border-purple-50 overflow-hidden mt-4">
        <table class="w-full text-left">
          <thead>
          <tr class="bg-purple-950 text-white text-[10px] font-black uppercase tracking-widest">
            <th class="p-6 text-center">N°</th>
            <th class="p-6">Heure</th>
            <th class="p-6">Client</th>
            <th class="p-6">Téléphone</th>
            <th class="p-6 text-center">Offre</th>
            <th class="p-6 text-right">Montant</th>
            <th class="p-6 text-center">Actions</th>
          </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
          <tr v-for="(item, index) in filteredActivations" :key="item.id" class="hover:bg-purple-50/50 transition-all">
            <td class="p-6 text-center">
              <span class="px-3 py-1 bg-purple-900 text-white text-xs font-black rounded-lg">{{ index + 1 }}</span>
            </td>
            <td class="p-6 text-sm font-black text-purple-950">{{ formatTime(item.dateActivation) }}</td>
            <td class="p-6 font-black text-purple-950 uppercase text-sm">{{ item.nom }} {{ item.prenom }}</td>
            <td class="p-6 text-sm font-bold text-purple-800">{{ item.tel }}</td>
            <td class="p-6 text-center">
                <span class="text-[10px] text-purple-600 bg-purple-50 px-3 py-1 rounded-full font-black border border-purple-100 uppercase">
                  {{ item.after }}
                </span>
            </td>
            <td class="p-6 text-right font-black text-purple-950 text-lg">
              {{ getLabelMontant(item) }} <span class="text-[10px] text-purple-300 italic text-sm">Ar</span>
            </td>
            <td class="p-6">
              <div class="flex justify-center gap-2">
                <button @click="openEditModal(item)" class="w-9 h-9 flex items-center justify-center bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm">

                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>

                </button>
                <button @click="handleDelete(item.id)" class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition-all">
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

      <!-- MODAL DE MODIFICATION -->
      <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-purple-950/40 backdrop-blur-md" @click="showEditModal = false"></div>

        <!-- Formulaire Modal -->
        <div class="relative bg-white w-full max-w-lg rounded-[3rem] shadow-2xl border border-purple-100 overflow-hidden animate-in fade-in zoom-in duration-300">
          <div class="bg-purple-950 p-8 text-white">
            <h2 class="text-2xl font-black uppercase italic tracking-tighter text-center">Modifier Activation</h2>
          </div>

          <form @submit.prevent="updateActivation" class="p-8 space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="text-[10px] font-black text-purple-400 uppercase ml-2">Nom</label>
                <input v-model="editFormData.nom" type="text" class="w-full p-3 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-purple-500 outline-none font-bold" />
              </div>
              <div>
                <label class="text-[10px] font-black text-purple-400 uppercase ml-2">Prénom</label>
                <input v-model="editFormData.prenom" type="text" class="w-full p-3 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-purple-500 outline-none font-bold" />
              </div>
            </div>

            <div>
              <label class="text-[10px] font-black text-purple-400 uppercase ml-2">Téléphone</label>
              <input v-model="editFormData.tel" type="text" class="w-full p-3 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-purple-500 outline-none font-bold" />
            </div>

            <div>
              <label class="text-[10px] font-black text-purple-400 uppercase ml-2">Nouvelle Offre</label>
              <select v-model="editFormData.after" @change="updatePriceOnSelection" class="w-full p-3 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-purple-500 outline-none font-bold">
                <option value="Access">Access</option>
                <option value="Evasion">Evasion</option>
                <option value="Access +">Access +</option>
                <option value="Tout Canal">Tout Canal</option>
              </select>
            </div>

            <div>
              <label class="text-[10px] font-black text-purple-400 uppercase ml-2 font-bold italic">Montant à régler (Ar)</label>
              <input v-model.number="editFormData.montant" type="number" class="w-full p-3 bg-purple-50 text-purple-900 border-2 border-transparent rounded-2xl focus:border-purple-500 outline-none font-black text-xl" />
            </div>

            <div class="flex gap-3 pt-4">
              <button type="button" @click="showEditModal = false" class="flex-1 py-4 bg-gray-100 text-gray-500 font-black rounded-2xl uppercase text-xs hover:bg-gray-200 transition-all">
                Annuler
              </button>
              <button type="submit" :disabled="isUpdating" class="flex-1 py-4 bg-purple-600 text-white font-black rounded-2xl uppercase text-xs hover:bg-purple-700 shadow-lg shadow-purple-200 transition-all">
                {{ isUpdating ? 'Mise à jour...' : 'Confirmer' }}
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</template>

<style scoped>
.sticky { transition: all 0.3s ease; }
/* Animations simples pour le modal */
.animate-in {
  animation: modalShow 0.3s ease-out;
}
@keyframes modalShow {
  from { opacity: 0; transform: scale(0.95) translateY(10px); }
  to { opacity: 1; transform: scale(1) translateY(0); }
}

@media print {
  /* Supprime les marges du navigateur */
  @page { margin: 1cm; }

  /* Masque tout ce qui contient 'print:hidden' */
  .print\:hidden { display: none !important; }

  /* Enlève les ombres et arrondis pour le papier */
  .print\:shadow-none { shadow: none !important; }
  .print\:border-none { border: none !important; }
  .print\:rounded-none { border-radius: 0 !important; }

  /* Assure que le texte est bien noir (économise l'encre et augmente le contraste) */
  .print\:text-black { color: #000 !important; }
}

</style>