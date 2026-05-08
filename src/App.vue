<template>
  <div class="min-h-screen bg-slate-50">
    <nav class="sticky top-0 z-50 bg-[#1a0b2e]/90 backdrop-blur-xl border-b border-white/10 print:hidden">
      <div class="max-w-[1400px] mx-auto px-6">
        <div class="flex items-center justify-between h-16">

          <div class="flex items-center group cursor-pointer">
            <div class="relative">
            <span class="text-xl font-black tracking-tighter uppercase text-white group-hover:text-purple-200 transition-colors">
              Ako<span class="bg-white text-black px-1.5 ml-0.5 rounded-sm shadow-[0_0_15px_rgba(255,255,255,0.3)]">Plus</span>
            </span>
            </div>
          </div>

          <div class="flex items-center space-x-2">
            <router-link
                to="/"
                class="nav-link-pro"
                active-class="nav-active-pro"
            >
              <span>Tableau de bord</span>
            </router-link>

            <router-link
                to="/listes"
                class="nav-link-pro"
                active-class="nav-active-pro"
            >
              <span>Clients</span>
            </router-link>

            <div class="h-5 w-[1px] bg-gradient-to-b from-transparent via-white/20 to-transparent mx-3"></div>

            <router-link
                to="/new"
                class="nav-link-pro"
                active-class="nav-active-pro"
            >
              <span class="relative z-10">Nouveau Client</span>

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