<script setup>
import { reactive, ref } from 'vue'
import axios from 'axios'

// --- ÉTATS DU COMPOSANT ---
const isManual = ref(false)     // Basculer entre Auto et Manuel
const isLoading = ref(false)    // État de chargement pendant l'envoi
const showModal = ref(false)    // Affichage du modal de succès

// --- MODÈLE DE DONNÉES (Les 6 champs + activation) ---
const formData = reactive({
  nom: '',
  prenom: '',
  tel: '',
  option: 'Abonnement',
  dateFin: '',
  montant: 0,
  before: 'Access',
  after: 'Evasion',
  dateActivation: '',
  heureActivation: ''
})

// --- LOGIQUE D'ENVOI VERS EXPRESS ---
const submitForm = async () => {
  isLoading.value = true
  try {
    // Appel à l'API Express MVC
    const response = await axios.post('http://localhost:5000/api/activations', {
      ...formData,
      isManual: isManual.value
    })

    if (response.data.success) {
      showModal.value = true // Déclenche l'apparition du modal "Terminé"
      resetForm()
    }
  } catch (error) {
    alert("Erreur serveur : " + (error.response?.data?.message || "Connexion impossible"))
  } finally {
    isLoading.value = false
  }
}

// --- RÉINITIALISATION DU FORMULAIRE ---
const resetForm = () => {
  formData.nom = ''
  formData.prenom = ''
  formData.tel = ''
  formData.option = ''
  formData.dateFin = ''
  formData.montant = 0
  formData.dateActivation = ''
  formData.heureActivation = ''
}
</script>

<template>
  <div class="max-w-2xl mx-auto p-4">
    <div class="bg-white p-8 rounded-3xl shadow-2xl border border-purple-100 relative overflow-hidden">
      <div class="absolute top-0 right-0 w-32 h-32 bg-purple-50 rounded-full -mr-16 -mt-16"></div>

      <h2 class="text-3xl font-black text-purple-900 mb-8 flex items-center gap-3">
        <i class="fa-solid fa-circle-plus text-purple-600"></i>
        Nouvelle Activation
      </h2>

      <div class="flex p-1 bg-purple-50 rounded-2xl mb-8">
        <button @click="isManual = false" type="button"
                :class="!isManual ? 'bg-purple-700 text-white shadow-md' : 'text-purple-700 hover:bg-purple-100'"
                class="flex-1 py-3 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2">
          <i class="fa-solid fa-bolt-lightning"></i> Automatique
        </button>
        <button @click="isManual = true" type="button"
                :class="isManual ? 'bg-purple-700 text-white shadow-md' : 'text-purple-700 hover:bg-purple-100'"
                class="flex-1 py-3 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2">
          <i class="fa-solid fa-clock"></i> Manuel
        </button>
      </div>

      <form @submit.prevent="submitForm" class="space-y-6">
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-xs font-bold text-purple-700 uppercase ml-2 mb-1">Nom</label>
            <input v-model="formData.nom" type="text" class="p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none transition-all" placeholder="Ex: RAKOTO" required />
          </div>
          <div class="flex flex-col">
            <label class="text-xs font-bold text-purple-700 uppercase ml-2 mb-1">Prénom</label>
            <input v-model="formData.prenom" type="text" class="p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none transition-all" placeholder="Ex: Jean" required />
          </div>
        </div>

        <div class="flex flex-col">
          <label class="text-xs font-bold text-purple-700 uppercase ml-2 mb-1">Téléphone</label>
          <div class="relative">
            <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input v-model="formData.tel" type="tel" class="w-full p-4 pl-12 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-purple-500 outline-none transition-all" placeholder="03x xx xxx xx" required />
          </div>
        </div>

        <div class="flex flex-col">
          <label class="text-xs font-bold text-purple-700 uppercase ml-2 mb-1">Option</label>
          <select v-model="formData.option" class="p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none">
            <option>Abonnement</option>
            <option>Vente</option>
            <option>Modification</option>
          </select>
        </div>

        <transition name="fade">
          <div v-if="isManual" class="grid grid-cols-2 gap-4 p-5 bg-purple-50 rounded-2xl border-2 border-dashed border-purple-200">
            <div class="flex flex-col">
              <label class="text-xs font-bold text-purple-900 mb-1">Date Activation</label>
              <input v-model="formData.dateActivation" type="date" class="p-3 bg-white border border-purple-100 rounded-xl" required />
            </div>
            <div class="flex flex-col">
              <label class="text-xs font-bold text-purple-900 mb-1">Heure Precise</label>
              <input v-model="formData.heureActivation" type="time" class="p-3 bg-white border border-purple-100 rounded-xl" required />
            </div>
          </div>
        </transition>

        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-xs font-bold text-purple-700 uppercase ml-2 mb-1">Fin Abonnement</label>
            <input v-model="formData.dateFin" type="date" class="p-4 bg-gray-50 border border-gray-100 rounded-2xl" required />
          </div>
          <div class="flex flex-col">
            <label class="text-xs font-bold text-purple-700 uppercase ml-2 mb-1">Montant (Ar)</label>
            <input v-model.number="formData.montant" type="number" class="p-4 bg-gray-50 border border-gray-100 rounded-2xl" placeholder="0" required />
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col">
            <label class="text-xs font-bold text-purple-700 uppercase ml-2 mb-1">Ancien Canal</label>
            <select v-model="formData.before" class="p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none">
              <option></option>
              <option>Access</option>
              <option>Evasion</option>
              <option>Tout Canal</option>
            </select>
          </div>
          <div class="flex flex-col">
            <label class="text-xs font-bold text-purple-700 uppercase ml-2 mb-1">Canal Utilisé</label>
            <select v-model="formData.after" class="p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none">
              <option>Access</option>
              <option>Evasion</option>
              <option>Tout Canal</option>
            </select>
          </div>
        </div>

        <button type="submit" :disabled="isLoading"
                class="w-full py-5 bg-purple-700 hover:bg-purple-900 text-white font-black text-lg rounded-2xl shadow-xl shadow-purple-200 transition-all duration-300 transform active:scale-95 disabled:bg-gray-300">
          <span v-if="!isLoading">ENREGISTRER L'ACTIVATION</span>
          <span v-else><i class="fa-solid fa-spinner animate-spin"></i> Traitement...</span>
        </button>
      </form>
    </div>

    <transition name="modal">
      <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-purple-900/40 backdrop-blur-md">
        <div class="bg-white rounded-[40px] p-10 max-w-sm w-full shadow-2xl text-center relative overflow-hidden">
          <div class="absolute -top-10 -left-10 w-32 h-32 bg-green-50 rounded-full"></div>

          <div class="relative">
            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6">
              <i class="fa-solid fa-check text-4xl text-green-600"></i>
            </div>

            <h3 class="text-3xl font-black text-purple-900 mb-2">Terminé !</h3>
            <p class="text-gray-500 font-medium mb-8 leading-relaxed">
              L'activation pour <strong>{{ formData.nom }}</strong> a été enregistrée avec succès.
            </p>

            <button @click="showModal = false"
                    class="w-full py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-2xl transition duration-300 shadow-lg shadow-green-100">
              D'accord
            </button>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<style scoped>
/* Animations pour le Modal */
.modal-enter-active, .modal-leave-active {
  transition: opacity 0.4s ease, transform 0.4s ease;
}
.modal-enter-from, .modal-leave-to {
  opacity: 0;
  transform: scale(0.9);
}

/* Animation pour les champs manuels */
.fade-enter-active, .fade-leave-active {
  transition: all 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>