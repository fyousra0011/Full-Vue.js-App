<script setup>

import { ref, computed } from 'vue'

import TodoItem from '../components/TodoItem.vue'

import { useTodosStore } from '../stores/todos'

const store = useTodosStore()

const newTodo = ref('')

const searchText = ref('')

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

const filteredTodos = computed(function () {

  return store.todos.filter(function (todo) {

    return todo.text
      .toLowerCase()
      .includes(searchText.value.toLowerCase())

  })

})

const completedCount = computed(function () {

  return store.todos.filter(function (todo) {
    return todo.completed
  }).length

})

</script>

<template>

  <div class="todos-page">

    <h2>Todos Page</h2>

    <div class="stats-section">

      <p>
        Total Todos:
        {{ store.todos.length }}
      </p>

      <p>
        Completed:
        {{ completedCount }}
      </p>

    </div>

    <div class="search-section">

      <input
        v-model="searchText"
        type="text"
        placeholder="Search todos"
      >

    </div>

    <div class="add-section">

      <input
        v-model="newTodo"
        type="text"
        placeholder="Enter a new todo"
        @keydown.enter="addNewTodo"
      >

      <button @click="addNewTodo">
        Add Todo
      </button>

    </div>

    <div
      v-if="filteredTodos.length === 0"
      class="empty-state"
    >
      No matching todos found.
    </div>

    <ul v-else>

      <TodoItem
        v-for="todo in filteredTodos"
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
  background: white;
  padding: 2rem;

  border-radius: 10px;

  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.stats-section {
  display: flex;
  gap: 2rem;

  margin: 1rem 0;

  font-weight: bold;
}

.search-section {
  margin: 1rem 0;
}

.search-section input {
  width: 100%;
}

.add-section {
  display: flex;
  gap: 1rem;

  margin: 1.5rem 0;
}

input {
  flex: 1;

  padding: 0.7rem;

  border: 1px solid #d1d5db;

  border-radius: 6px;
}

button {
  background: #2563eb;
  color: white;

  border: none;

  padding: 0.7rem 1rem;

  border-radius: 6px;
}

ul {
  list-style: none;
}

.empty-state {
  text-align: center;
  padding: 2rem;
  color: #6b7280;
}

@media (max-width: 700px) {

  .add-section {
    flex-direction: column;
  }

  .stats-section {
    flex-direction: column;
    gap: 0.5rem;
  }

}

</style>