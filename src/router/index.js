import { createRouter, createWebHistory } from 'vue-router'
import Home      from '../views/HomeView.vue'
import New from '../views/NewView.vue'
import Listes from '../views/ListesView.vue'


const routes = [
    { path: '/',              component: Home },
    { path: '/new',           component: New },
    { path: '/listes',        component: Listes },
]

export default createRouter({
    history: createWebHistory(),
    routes,
})