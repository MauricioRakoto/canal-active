<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'


</script>

<template>
  <div class="home-container">
    <section class="hero">
      <h1>Bienvenue sur votre Espace Gestion</h1>
      <p>Suivez en temps réel les activations de vos clients Canal+.</p>
    </section>



    <section class="actions">
      <h2>Actions rapides</h2>

    </section>
  </div>
</template>

<style scoped>
.home-container {
  padding: 40px 20px;
  max-width: 1200px;
  margin: 0 auto;
  font-family: 'Inter', sans-serif;
}

.hero {
  text-align: center;
  margin-bottom: 50px;
}

.hero h1 {
  font-size: 2.5rem;
  color: #1a1a1a;
}

.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-bottom: 50px;
}

.stat-card {
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.05);
  border: 1px solid #eee;
  text-align: center;
}

.stat-card h3 {
  color: #666;
  font-size: 1rem;
  margin-bottom: 10px;
}

.number {
  font-size: 3rem;
  font-weight: bold;
  color: #000;
}

.highlight .number {
  color: #e5121f; /* Rouge Canal */
}

.btn-primary {
  display: inline-block;
  background: #e5121f;
  color: white;
  padding: 15px 30px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: bold;
  transition: transform 0.2s;
}

.btn-primary:hover {
  transform: translateY(-2px);
  background: #c40f1a;
}

.actions {
  text-align: center;
}
</style>