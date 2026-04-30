import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import ListeCanal from "@/views/ListeCanal.vue";
// Utilisation du Lazy Loading pour de meilleures performances
const AddCanal = () => import('../views/AddCanal.vue')

const routes = [
    {
        path: '/',
        name: 'home',
        component: HomeView
    },
    {
        path: '/new', // Vous pouvez aussi mettre /ajouter
        name: 'add-canal',
        component: AddCanal
    },
    {
        path: '/listes',
        name: 'listes',
        component: ListeCanal
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

export default router

