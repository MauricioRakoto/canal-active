<template>
  <div class="min-h-screen bg-slate-50">
    <nav class="bg-purple-900 text-white shadow-xl print:hidden">
      <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-20">
          <div class="flex items-center space-x-3">
            <div class="bg-white p-2 rounded-lg">
              <svg class="w-6 h-6 text-purple-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
              </svg>
            </div>
            <span class="text-2xl font-black tracking-tighter uppercase">
              Ako<span class="text-purple-400">+</span>

            </span>
          </div>

          <div class="flex space-x-2">
            <router-link
                to="/"
                class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 hover:bg-purple-800"
                active-class="bg-purple-700 shadow-inner"
            >
              Accueil
            </router-link>
            <router-link
                to="/new"
                class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 hover:bg-purple-800"
                active-class="bg-purple-700 shadow-inner"
            >
              Ajouter
            </router-link>
            <router-link
                to="/listes"
                class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 hover:bg-purple-800"
                active-class="bg-purple-700 shadow-inner"
            >
              Listes
            </router-link>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6 animate-fade-in">
      <router-view />
    </main>

    <footer class="text-center py-10 text-slate-400 text-sm">
      &copy; 2026 AKO PLUS - Système de Gestion Digital
    </footer>
  </div>
</template>

<style>
/* Animation fluide pour le changement de page */
.animate-fade-in {
  animation: fadeIn 0.4s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
<script setup>
</script>