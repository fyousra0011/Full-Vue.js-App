<script setup>

import { ref } from 'vue'

import TodoItem from '../components/TodoItem.vue'

import { useTodosStore } from '../stores/todos'

const store = useTodosStore()

const newTodo = ref('')

function addNewTodo() {

  if (newTodo.value.trim() === '') {
    return
  }

  store.addTodo(newTodo.value)

  newTodo.value = ''
}

function deleteTodo(todoId) {
  store.removeTodo(todoId)
}

function toggleTodo(todoId) {
  store.toggleTodo(todoId)
}

</script>

<template>

  <div class="todos-page">

    <h2>Todos Page</h2>

    <p>Total Todos: {{ store.todos.length }}</p>

    <div class="add-section">

      <input
        v-model="newTodo"
        type="text"
        placeholder="Enter a new todo"
      >

      <button @click="addNewTodo">
        Add Todo
      </button>

    </div>

    <ul>

      <TodoItem
        v-for="todo in store.todos"
        :key="todo.id"

        :todo="todo"

        @delete-todo="deleteTodo"
        @toggle-todo="toggleTodo"
      />

    </ul>

  </div>

</template>

<style scoped>

.todos-page {
  padding: 2rem;
}

.add-section {
  margin: 1rem 0;
}

input {
  padding: 0.5rem;
  margin-right: 0.5rem;
}

</style>