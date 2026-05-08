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
const isPromo = ref(false) // <--- État pour la promotion

// --- MODÈLE DE DONNÉES ---
const formData = reactive({
  nom_client: '',
  prenom_client: '',
  tel: '',
  type: 'Abonnement',
  before: '',
  after: 'Access',
  heure_active: '',
  date_fin: '',
  date_expirer: '',
})

// --- CALCUL DYNAMIQUE DU PRIX ---
const tarifsBase = {'Access': 36000, 'Evasion': 60000, 'Access +': 80000, 'Tout Canal': 130000}
const fraisDstv = {'Access': 3000, 'Evasion': 25000, 'Access +': 15000, 'Tout Canal': 15000}

const netAPayer = computed(() => {
  const base = tarifsBase[formData.after] || 0
  const supplement = isDstv.value ? (fraisDstv[formData.after] || 0) : 0
  const promo = isPromo.value ? 10000 : 0 // <--- Ajout des 10 000 Ar
  return base + supplement + promo
})

// --- ENVOI VERS L'API ---
const submitForm = async () => {
  isLoading.value = true
  if (!isManual.value) {
    formData.heure_active = new Date().toLocaleTimeString('it-IT')
  }
  try {
    const response = await axios.post('http://localhost:8000/api/clients', formData)
    if (response.status === 201) {
      showModal.value = true
      resetForm()
    }
  } catch (error) {
    console.error("Erreur:", error.response?.data)
    alert("Erreur lors de l'enregistrement")
  } finally {
    isLoading.value = false
  }
}

const resetForm = () => {
  Object.assign(formData, {
    nom_client: '', prenom_client: '', tel: '',
    type: 'Abonnement', before: '', after: 'Access',
    heure_active: '', date_fin: '', date_expirer: '',
  })
  isDstv.value = false
  isPromo.value = false
  isManual.value = false
}

const closeModal = () => {
  showModal.value = false
  router.push('/listes')
}
</script>

<template>
  <div class="max-w-3xl mx-auto p-8">
    <div class="bg-white p-10 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden">

      <h2 style="margin-bottom: 20px" class="text-4xl font-black text-black mb-10 flex items-center gap-4 italic uppercase tracking-tighter">
         Nouvelle Activation

      </h2>

      <div style="margin-bottom: 20px" class="flex p-1 bg-gray-100 rounded-lg mb-10 border border-gray-200">
        <button @click="isManual = false" type="button"
                :class="!isManual ? 'bg-black text-white shadow-lg' : 'text-gray-500'"
                class="flex-1 py-3.5 rounded-md font-black transition-all duration-300 uppercase text-[10px] tracking-widest">
          <i class="fa-solid fa-bolt-lightning mr-2"></i> Mode Automatique
        </button>
        <button @click="isManual = true" type="button"
                :class="isManual ? 'bg-black text-white shadow-lg' : 'text-gray-500'"
                class="flex-1 py-3.5 rounded-md font-black transition-all duration-300 uppercase text-[10px] tracking-widest">
          <i class="fa-solid fa-clock mr-2"></i> Archivage Manuel
        </button>
      </div>

      <form @submit.prevent="submitForm" class="space-y-8">

        <div style="margin-bottom: 20px" class="grid grid-cols-2 gap-8 mb-4">
          <div class="flex flex-col">
            <label style="margin-bottom: 10px" class="text-[11px] font-black text-black uppercase tracking-widest mb-3 ml-1">Nom du Client</label>
            <input v-model="formData.nom_client" type="text"
                   class="p-4 bg-white border-2 border-gray-100 rounded-lg focus:border-black outline-none font-black text-black uppercase text-sm"
                   placeholder="NOM" required/>
          </div>
          <div class="flex flex-col">
            <label style="margin-bottom: 10px" class="text-[11px] font-black text-black uppercase tracking-widest mb-3 ml-1">Prénom</label>
            <input v-model="formData.prenom_client" type="text"
                   class="p-4 bg-white border-2 border-gray-100 rounded-lg focus:border-black outline-none font-black text-black uppercase text-sm"
                   placeholder="PRÉNOM" required/>
          </div>
        </div>

        <div style="margin-bottom: 20px" class="grid grid-cols-2 gap-8 mb-4">
          <div style="margin-bottom: 10px" class="flex flex-col">
            <label class="text-[11px] font-black text-black uppercase tracking-widest mb-3 ml-1">Contact (Tél)</label>
            <input v-model="formData.tel" type="tel"
                   class="p-4 bg-white border-2 border-gray-100 rounded-lg focus:border-black outline-none font-black text-black text-sm"
                   placeholder="034 -- --- --" required/>
          </div>
          <div class="flex flex-col">
            <label style="margin-bottom: 10px" class="text-[11px] font-black text-black uppercase tracking-widest mb-3 ml-1">Type
              d'Opération</label>
            <select v-model="formData.type"
                    class="p-4 bg-white border-2 border-gray-100 rounded-lg outline-none font-black text-black uppercase text-sm">
              <option>Abonnement</option>
              <option>Réabonnement</option>
              <option>Vente</option>
              <option>Modification</option>
            </select>
          </div>
        </div>

        <transition name="fade">
          <div v-if="isManual" class="grid grid-cols-2 gap-6 p-6 bg-gray-50 border-l-4 border-black rounded-r-lg mb-4">
            <div style="margin-bottom: 10px" class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase mb-2">Heure Précise</label>
              <input v-model="formData.heure_active" type="time" class="p-3 border border-gray-200 rounded font-black"/>
            </div>
            <div class="flex flex-col">
              <label class="text-[11px] font-black text-black uppercase mb-2">Date Fin</label>
              <input v-model="formData.date_fin" type="date" class="p-3 border border-gray-200 rounded font-black"/>
            </div>
          </div>
        </transition>

        <div style="margin-bottom: 20px" class="flex flex-col mb-4">
          <label style="margin-bottom: 10px" class="text-[11px] font-black text-black uppercase tracking-widest mb-3 ml-1">Date d'Expiration du
            Bouquet</label>
          <input v-model="formData.date_expirer" type="date"
                 class="p-4 bg-white border-2 border-gray-100 rounded-lg focus:border-black outline-none font-black text-black"/>
        </div>

        <div style="margin-bottom: 20px" class="grid grid-cols-2 gap-8 mb-6">
          <div style="margin-bottom: 10px" class="flex flex-col">
            <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3 ml-1">Ancienne
              Formule</label>
            <select v-model="formData.before"
                    class="p-4 bg-gray-50 rounded-lg outline-none font-black text-black uppercase text-sm">
              <option value="">Aucun</option>
              <option>Access</option>
              <option>Evasion</option>
              <option>Access +</option>
              <option>Tout Canal</option>
            </select>
          </div>
          <div class="flex flex-col">
            <label style="margin-bottom: 10px" class="text-[11px] font-black text-black uppercase tracking-widest mb-3 ml-1 italic">Nouvelle
              Formule</label>
            <select v-model="formData.after"
                    class="p-4 bg-black text-white rounded-lg outline-none font-black uppercase text-sm tracking-widest">
              <option>Access</option>
              <option>Access +</option>
              <option>Evasion</option>
              <option>Tout Canal</option>
            </select>
          </div>
        </div>

        <div style="margin-bottom: 20px" class="flex items-center justify-center gap-6 mb-8">
          <button type="button" @click="isDstv = !isDstv"
                  :class="isDstv ? 'bg-black text-white border-black shadow-xl' : 'bg-white text-gray-400 border-gray-200'"
                  class="flex-1 p-5 rounded-lg font-black transition-all border-2 uppercase text-[10px] tracking-[0.2em]">
            <i class="fa-solid fa-satellite-dish mr-2"></i>
            DSTV : {{ isDstv ? 'OUI' : 'NON' }}
          </button>

          <button type="button" @click="isPromo = !isPromo"
                  :class="isPromo ? 'bg-black text-white border-black shadow-xl' : 'bg-white text-gray-400 border-gray-200'"
                  class="flex-1 p-5 rounded-lg font-black transition-all border-2 uppercase text-[10px] tracking-[0.2em]">
            <i class="fa-solid fa-tag mr-2"></i>
            Promotion : {{ isPromo ? '+ 10 000 Ar' : 'OFF' }}
          </button>
        </div>

        <div style="margin-bottom: 20px" class="bg-gray-50 p-8 rounded-xl border border-gray-100 mb-10">
          <label style="margin-bottom: 10px" class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] block mb-3">Montant net à
            percevoir</label>
          <div class="flex items-baseline gap-3">
            <span class="text-6xl font-black text-black tracking-tighter">{{ netAPayer.toLocaleString() }}</span>
            <span class="text-xl font-black text-black uppercase italic">Ar</span>
          </div>
        </div>

        <div style="margin-bottom: 20px" class="grid grid-cols-2 gap-6">
          <button type="button" @click="router.push('/listes')"
                  class="py-5 bg-white border-2 border-gray-100 text-gray-400 font-black text-[11px] uppercase tracking-widest rounded-lg hover:border-black hover:text-black transition-all">
            Annuler
          </button>
          <button type="submit" :disabled="isLoading"
                  class="py-5 bg-black text-white font-black text-[11px] uppercase tracking-[0.2em] rounded-lg shadow-xl hover:bg-gray-900 transition-all disabled:opacity-50">
            <span v-if="!isLoading">Confirmer l'enregistrement</span>
            <i v-else class="fa-solid fa-circle-notch animate-spin text-xl"></i>
          </button>
        </div>

      </form>
    </div>

    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm p-4">
      <div class="bg-white rounded-lg p-12 max-w-sm w-full text-center shadow-2xl">
        <div class="w-16 h-16 bg-black text-white rounded-full flex items-center justify-center mx-auto mb-6">
          <i class="fa-solid fa-check text-3xl"></i>
        </div>
        <h3 class="text-2xl font-black text-black uppercase italic mb-8">Client Enregistré</h3>
        <div class="flex flex-col gap-3">
          <button @click="showModal = false" class="py-4 bg-black text-white font-black uppercase text-[10px] rounded">
            Nouveau
          </button>
          <button @click="closeModal" class="py-4 bg-gray-100 text-gray-500 font-black uppercase text-[10px] rounded">
            Voir la liste
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: all 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>