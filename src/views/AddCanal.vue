<script setup>
import { reactive, ref, computed } from 'vue'
import axios from 'axios'

// --- ÉTATS DU COMPOSANT ---
const isManual = ref(false)
const isLoading = ref(false)
const showModal = ref(false)
const isDstv = ref(false) // État pour le bouton DSTV

// --- MODÈLE DE DONNÉES ---
const formData = reactive({
  nom: '',
  prenom: '',
  tel: '',
  option: 'Abonnement',
  dateFin: '',
  montant: 0,
  before: '',
  after: 'Access',
  dateActivation: '',
  heureActivation: ''
})

// --- CALCUL DYNAMIQUE DU PRIX (BASE + DSTV) ---
const netAPayer = computed(() => {
  const tarifsBase = {
    'Access': 36000,
    'Evasion': 60000,
    'Access +': 80000,
    'Tout Canal': 130000
  }

  const fraisDstv = {
    'Access': 3000,
    'Evasion': 25000,
    'Access +': 15000,
    'Tout Canal': 15000
  }

  const base = tarifsBase[formData.after] || 0
  const supplement = isDstv.value ? (fraisDstv[formData.after] || 0) : 0

  const total = base + supplement
  formData.montant = total // Mise à jour pour l'envoi Express
  return total
})

// --- LOGIQUE D'ENVOI VERS EXPRESS ---
const submitForm = async () => {
  isLoading.value = true
  try {
    const response = await axios.post('http://localhost:5000/api/activations', {
      ...formData,
      isManual: isManual.value,
      dstvEnabled: isDstv.value // Information optionnelle pour le backend
    })

    if (response.data.success) {
      showModal.value = true
      resetForm()
    }
  } catch (error) {
    alert("Erreur serveur : " + (error.response?.data?.message || "Connexion impossible"))
  } finally {
    isLoading.value = false
  }
}

// --- RÉINITIALISATION ---
const resetForm = () => {
  formData.nom = ''
  formData.prenom = ''
  formData.tel = ''
  formData.dateFin = ''
  formData.dateActivation = ''
  formData.heureActivation = ''
  isDstv.value = false // On reset aussi le bouton DSTV
}
</script>

<template>
  <div class="max-w-2xl mx-auto p-4">
    <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl border border-purple-100 relative overflow-hidden">

      <!-- Titre -->
      <h2 class="text-3xl font-black text-purple-950 mb-8 flex items-center gap-3 italic">
        <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600">
          <i class="fa-solid fa-plus"></i>
        </div>
        Nouvelle Activation
      </h2>

      <!-- Sélecteur de mode (Auto/Manuel) -->
      <div class="flex p-1.5 bg-purple-50 rounded-2xl mb-8 border border-purple-100">
        <button @click="isManual = false" type="button"
                :class="!isManual ? 'bg-purple-700 text-white shadow-lg' : 'text-purple-700 hover:bg-purple-100'"
                class="flex-1 py-3 rounded-xl font-black transition-all duration-300 uppercase text-xs tracking-widest">
          <i class="fa-solid fa-bolt-lightning mr-2"></i> Auto
        </button>
        <button @click="isManual = true" type="button"
                :class="isManual ? 'bg-purple-700 text-white shadow-lg' : 'text-purple-700 hover:bg-purple-100'"
                class="flex-1 py-3 rounded-xl font-black transition-all duration-300 uppercase text-xs tracking-widest">
          <i class="fa-solid fa-clock mr-2"></i> Manuel
        </button>
      </div>

      <form @submit.prevent="submitForm" class="space-y-6">
        <!-- Nom & Prénom -->
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase tracking-widest ml-2 mb-1">Nom</label>
            <input v-model="formData.nom" type="text" class="p-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-purple-500 focus:bg-white outline-none transition-all font-bold" required />
          </div>
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase tracking-widest ml-2 mb-1">Prénom</label>
            <input v-model="formData.prenom" type="text" class="p-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-purple-500 focus:bg-white outline-none transition-all font-bold" required />
          </div>
        </div>

        <!-- Téléphone & Type -->
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase tracking-widest ml-2 mb-1">Téléphone</label>
            <input v-model="formData.tel" type="tel" class="p-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:border-purple-500 outline-none font-bold" required />
          </div>
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase tracking-widest ml-2 mb-1">Type Action</label>
            <select v-model="formData.option" class="p-4 bg-gray-50 border-2 border-transparent rounded-2xl outline-none font-bold">
              <option>Abonnement</option>
              <option>Réabonnement</option>
              <option>Vente</option>
            </select>
          </div>
        </div>

        <!-- Mode Manuel -->
        <transition name="fade">
          <div v-if="isManual" class="grid grid-cols-2 gap-4 p-5 bg-blue-50 rounded-2xl border-2 border-dashed border-blue-200">
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-blue-600 uppercase mb-1">Date</label>
              <input v-model="formData.dateActivation" type="date" class="p-3 bg-white rounded-xl border-none font-bold" required />
            </div>
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-blue-600 uppercase mb-1">Heure</label>
              <input v-model="formData.heureActivation" type="time" class="p-3 bg-white rounded-xl border-none font-bold" required />
            </div>
          </div>
        </transition>

        <!-- Canal Avant / Après -->
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase tracking-widest ml-2 mb-1">Ancien Canal</label>
            <select v-model="formData.before" class="p-4 bg-gray-50 rounded-2xl outline-none font-bold">
              <option value="">Aucun</option>
              <option>Access</option>
              <option>Access +</option>
              <option>Evasion</option>
              <option>Tout Canal</option>
            </select>
          </div>
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase tracking-widest ml-2 mb-1">Nouveau Canal</label>
            <select v-model="formData.after" class="p-4 bg-purple-100 border-2 border-purple-200 rounded-2xl outline-none font-black text-purple-900">
              <option>Access</option>
              <option>Access +</option>
              <option>Evasion</option>
              <option>Tout Canal</option>
            </select>
          </div>
        </div>

        <!-- OPTIONS SUPPLÉMENTAIRES (DSTV) -->
        <div class="flex flex-col">
          <label class="text-[10px] font-black text-purple-500 uppercase tracking-widest ml-2 mb-1">Services</label>
          <button type="button"
                  @click="isDstv = !isDstv"
                  :class="isDstv ? 'bg-blue-600 text-white shadow-xl scale-[1.02]' : 'bg-gray-100 text-gray-500'"
                  class="w-full p-4 rounded-2xl font-black transition-all duration-300 flex items-center justify-center gap-3 border-2 border-transparent">
            <i class="fa-solid fa-satellite-dish"></i>
            DSTV
            <span v-if="isDstv" class="bg-white/20 px-2 py-0.5 rounded-lg text-[10px]">ACTIF</span>
          </button>
        </div>

        <!-- FIN ABONNEMENT -->
        <div class="flex flex-col">
          <label class="text-[10px] font-black text-purple-500 uppercase tracking-widest ml-2 mb-1">Fin Abonnement</label>
          <input v-model="formData.dateFin" type="date" class="p-4 bg-gray-50 rounded-2xl font-bold" required />
        </div>

        <!-- AFFICHAGE DU PRIX CALCULÉ -->
        <div class="bg-gradient-to-br from-purple-900 to-purple-800 p-6 rounded-[2rem] shadow-xl relative overflow-hidden group">
          <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4 group-hover:rotate-12 transition-transform duration-700">
            <i class="fa-solid fa-money-bill-trend-up text-8xl"></i>
          </div>
          <label class="text-[10px] font-black text-purple-300 uppercase tracking-widest mb-1 block">Net à payer</label>
          <div class="flex items-baseline gap-2">
            <span class="text-4xl font-black text-white tracking-tighter">{{ netAPayer.toLocaleString() }}</span>
            <span class="text-purple-300 font-bold uppercase">Ar</span>
          </div>
          <p v-if="isDstv" class="text-[10px] text-blue-300 mt-2 font-bold italic animate-pulse">
            * Inclut les frais DSTV pour {{ formData.after }}
          </p>
        </div>

        <!-- Bouton Submit -->
        <button type="submit" :disabled="isLoading"
                class="w-full py-5 bg-purple-700 hover:bg-purple-600 text-white font-black text-lg rounded-[2rem] shadow-2xl transition-all active:scale-95 disabled:bg-gray-200">
          <span v-if="!isLoading" class="flex items-center justify-center gap-3">
            ENREGISTRER L'ACTIVATION
          </span>
          <i v-else class="fa-solid fa-circle-notch animate-spin text-2xl"></i>
        </button>
      </form>
    </div>

    <!-- MODAL DE SUCCÈS -->
    <transition name="modal">
      <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-purple-950/60 backdrop-blur-md">
        <div class="bg-white rounded-[3rem] p-10 max-w-sm w-full shadow-2xl text-center">
          <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-check text-4xl"></i>
          </div>
          <h3 class="text-2xl font-black text-purple-900 mb-2">Succès !</h3>
          <p class="text-gray-500 mb-8 font-medium">L'abonnement a été archivé.</p>
          <button @click="showModal = false" class="w-full py-4 bg-purple-900 text-white font-black rounded-2xl hover:bg-black transition-all">
            OK
          </button>
        </div>
      </div>
    </transition>
  </div>
</template>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: all 0.4s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; transform: scale(0.9); }
.fade-enter-active, .fade-leave-active { transition: all 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(-10px); }
</style>