<script setup>
import { useTodosStore } from '../stores/todos'

const store = useTodosStore()
</script>

<template>
  <div class="todos-page">

    <h2>Todos Page</h2>

    <p>Total Todos: {{ store.todos.length }}</p>

    <ul>
      <li v-for="todo in store.todos" :key="todo.id">

        {{ todo.text }}

        <span v-if="todo.completed">
          
        </span>

      </li>
    </ul>

  </div>
</template>

<style scoped>
.todos-page {
  padding: 2rem;
}

li {
  margin-bottom: 1rem;
}
</style>