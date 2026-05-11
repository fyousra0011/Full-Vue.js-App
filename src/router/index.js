import { createRouter, createWebHistory } from 'vue-router'

import HomeView from '../views/HomeView.vue'
import TodosView from '../views/TodosView.vue'
import TodoDetailView from '../views/TodoDetailView.vue'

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
    },

    {
      path: '/todos/:id',
      component: TodoDetailView
    }
  ]
})

export default router
