import { createRouter, createWebHistory } from 'vue-router'

import HomeView from '../views/HomeView.vue'
import TodosView from '../views/TodosView.vue'

const router = createRouter({
  history: createWebHistory(),

  routes: [
    {
      path: '/',
      component: HomeView
    },

    {
      path: '/todos',
      component: TodosView
    }
  ]
})

export default router
