<script setup>
import { reactive, ref, computed } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

// --- ÉTATS ---
const isManual = ref(false)
const isLoading = ref(false)
const showModal = ref(false)
const isDstv = ref(false)

// --- MODÈLE DE DONNÉES (aligné sur votre table clients Laravel) ---
const formData = reactive({
  nom_client:    '',
  prenom_client: '',
  tel:           '',
  type:          'Abonnement',
  before:        '',
  after:         'Access',
  heure_active:  '',
  date_fin:      '',
  date_expirer:  '',
})

// --- CALCUL DYNAMIQUE DU PRIX ---
const tarifsBase = { 'Access': 36000, 'Evasion': 60000, 'Access +': 80000, 'Tout Canal': 130000 }
const fraisDstv  = { 'Access': 3000,  'Evasion': 25000, 'Access +': 15000, 'Tout Canal': 15000 }

const netAPayer = computed(() => {
  const base      = tarifsBase[formData.after] || 0
  const supplement = isDstv.value ? (fraisDstv[formData.after] || 0) : 0
  return base + supplement
})

// --- ENVOI VERS L'API LARAVEL ---
const submitForm = async () => {
  isLoading.value = true

  // Si mode Auto → heure automatique
  if (!isManual.value) {
    const now = new Date()
    formData.heure_active = now.toLocaleTimeString('it-IT')
  }

  try {
    const response = await axios.post('http://localhost:8000/api/clients', formData)

    if (response.status === 201) {
      showModal.value = true
      resetForm()
    }
  } catch (error) {
    console.error("Status:", error.response?.status)
    console.error("Erreur détaillée:", error.response?.data)
    alert(JSON.stringify(error.response?.data))
  } finally {
    isLoading.value = false
  }
}

// --- RESET ---
const resetForm = () => {
  Object.assign(formData, {
    nom_client: '', prenom_client: '', tel: '',
    type: 'Abonnement', before: '', after: 'Access',
    heure_active: '', date_fin: '', date_expirer: '',
  })
  isDstv.value = false
  isManual.value = false
}

// --- FERMER MODAL ET ALLER VERS LA LISTE ---
const closeModal = () => {
  showModal.value = false
  router.push('/listes')
}
</script>

<template>
  <div class="max-w-2xl mx-auto p-4">
    <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl border border-purple-100 relative overflow-hidden">

      <!-- TITRE -->
      <h2 class="text-3xl font-black text-purple-950 mb-8 flex items-center gap-3 italic">
        <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600">
          <i class="fa-solid fa-plus"></i>
        </div>
        Nouvelle Activation
      </h2>

      <!-- SÉLECTEUR AUTO / MANUEL -->
      <div class="flex p-1.5 bg-purple-50 rounded-2xl mb-8 border border-purple-100">
        <button @click="isManual = false" type="button"
                :class="!isManual ? 'bg-purple-700 text-white shadow-lg' : 'text-purple-700'"
                class="flex-1 py-3 rounded-xl font-black transition-all duration-300 uppercase text-xs">
          <i class="fa-solid fa-bolt-lightning mr-2"></i> Auto (Maintenant)
        </button>
        <button @click="isManual = true" type="button"
                :class="isManual ? 'bg-purple-700 text-white shadow-lg' : 'text-purple-700'"
                class="flex-1 py-3 rounded-xl font-black transition-all duration-300 uppercase text-xs">
          <i class="fa-solid fa-clock mr-2"></i> Manuel (Archives)
        </button>
      </div>

      <form @submit.prevent="submitForm" class="space-y-6">

        <!-- IDENTITÉ -->
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase ml-2 mb-1">Nom</label>
            <input v-model="formData.nom_client" type="text"
                   class="p-4 bg-gray-50 rounded-2xl focus:ring-2 ring-purple-200 outline-none font-bold"
                   placeholder="Ex: Rakoto" required />
          </div>
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase ml-2 mb-1">Prénom</label>
            <input v-model="formData.prenom_client" type="text"
                   class="p-4 bg-gray-50 rounded-2xl focus:ring-2 ring-purple-200 outline-none font-bold"
                   placeholder="Ex: Jean" required />
          </div>
        </div>

        <!-- TÉLÉPHONE + TYPE -->
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase ml-2 mb-1">Téléphone</label>
            <input v-model="formData.tel" type="tel"
                   class="p-4 bg-gray-50 rounded-2xl focus:ring-2 ring-purple-200 outline-none font-bold"
                   placeholder="Ex: 034 12 345 67" required />
          </div>
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase ml-2 mb-1">Type Action</label>
            <select v-model="formData.type"
                    class="p-4 bg-gray-50 rounded-2xl outline-none font-bold">
              <option>Abonnement</option>
              <option>Réabonnement</option>
              <option>Vente</option>
            </select>
          </div>
        </div>

        <!-- INPUTS MANUELS (Date/Heure) -->
        <transition name="fade">
          <div v-if="isManual"
               class="grid grid-cols-2 gap-4 p-5 bg-blue-50 rounded-2xl border-2 border-dashed border-blue-200">
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-blue-600 uppercase mb-1">Heure d'activation</label>
              <input v-model="formData.heure_active" type="time"
                     class="p-3 bg-white rounded-xl font-bold" :required="isManual" />
            </div>
            <div class="flex flex-col">
              <label class="text-[10px] font-black text-blue-600 uppercase mb-1">Date fin</label>
              <input v-model="formData.date_fin" type="date"
                     class="p-3 bg-white rounded-xl font-bold" />
            </div>
          </div>
        </transition>

        <!-- DATE EXPIRATION -->
        <div class="flex flex-col">
          <label class="text-[10px] font-black text-purple-500 uppercase ml-2 mb-1">Date d'expiration</label>
          <input v-model="formData.date_expirer" type="date"
                 class="p-4 bg-gray-50 rounded-2xl focus:ring-2 ring-purple-200 outline-none font-bold" />
        </div>

        <!-- CANAUX BEFORE / AFTER -->
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase ml-2 mb-1">De (Before)</label>
            <select v-model="formData.before"
                    class="p-4 bg-gray-50 rounded-2xl outline-none font-bold">
              <option value="">Aucun</option>
              <option>Access</option>
              <option>Access +</option>
              <option>Evasion</option>
              <option>Tout Canal</option>
            </select>
          </div>
          <div class="flex flex-col">
            <label class="text-[10px] font-black text-purple-500 uppercase ml-2 mb-1">Vers (After)</label>
            <select v-model="formData.after"
                    class="p-4 bg-purple-100 border-2 border-purple-200 rounded-2xl outline-none font-black text-purple-900">
              <option>Access</option>
              <option>Access +</option>
              <option>Evasion</option>
              <option>Tout Canal</option>
            </select>
          </div>
        </div>

        <!-- SERVICE DSTV -->
        <button type="button" @click="isDstv = !isDstv"
                :class="isDstv ? 'bg-blue-600 text-white shadow-xl border-blue-600' : 'bg-gray-100 text-gray-500 border-transparent'"
                class="w-full p-4 rounded-2xl font-black transition-all flex items-center justify-center gap-3 border-2">
          <i class="fa-solid fa-satellite-dish"></i>
          SERVICE DSTV {{ isDstv ? 'ACTIVÉ' : 'DÉSACTIVÉ' }}
        </button>

        <!-- AFFICHAGE PRIX -->
        <div class="bg-purple-900 p-6 rounded-[2rem] text-white shadow-xl">
          <label class="text-[10px] font-black text-purple-300 uppercase block mb-1">
            Montant estimé
          </label>
          <div class="flex items-baseline gap-2">
            <span class="text-4xl font-black">{{ netAPayer.toLocaleString() }}</span>
            <span class="text-purple-300 font-bold uppercase">Ar</span>
          </div>
        </div>

        <!-- BOUTONS -->
        <div class="grid grid-cols-2 gap-4">
          <button type="button" @click="router.push('/listes')"
                  class="py-5 bg-gray-100 hover:bg-gray-200 text-gray-600 font-black text-sm rounded-[2rem] transition-all">
            <i class="fa-solid fa-arrow-left mr-2"></i> Annuler
          </button>
          <button type="submit" :disabled="isLoading"
                  class="py-5 bg-purple-700 hover:bg-purple-600 text-white font-black text-sm rounded-[2rem] shadow-2xl transition-all disabled:opacity-50">
            <span v-if="!isLoading">
              <i class="fa-solid fa-floppy-disk mr-2"></i> ENREGISTRER
            </span>
            <i v-else class="fa-solid fa-circle-notch animate-spin text-2xl"></i>
          </button>
        </div>

      </form>
    </div>

    <!-- MODAL SUCCÈS -->
    <div v-if="showModal"
         class="fixed inset-0 z-50 flex items-center justify-center bg-purple-950/60 backdrop-blur-sm p-4">
      <div class="bg-white rounded-[3rem] p-10 max-w-sm w-full text-center shadow-2xl">
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
          <i class="fa-solid fa-check text-4xl"></i>
        </div>
        <h3 class="text-2xl font-black text-purple-900">Enregistré !</h3>
        <p class="text-gray-500 my-4">Le client est maintenant dans la base MySQL.</p>
        <div class="grid grid-cols-2 gap-3">
          <button @click="showModal = false"
                  class="py-4 bg-gray-100 text-gray-600 font-black rounded-2xl hover:bg-gray-200 transition-all">
            NOUVEAU
          </button>
          <button @click="closeModal"
                  class="py-4 bg-purple-900 text-white font-black rounded-2xl hover:bg-purple-800 transition-all">
            VOIR LISTE
          </button>
        </div>
      </div>
    </div>

  </div>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: all 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(-10px); }
</style>