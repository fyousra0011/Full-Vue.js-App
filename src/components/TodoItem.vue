<script setup>

import { RouterLink } from 'vue-router'

const props = defineProps({
  todo: Object
})

const emit = defineEmits([
  'delete-todo',
  'toggle-todo'
])

function handleDelete() {
  emit('delete-todo', props.todo.id)
}

function handleToggle() {
  emit('toggle-todo', props.todo.id)
}

</script>

<template>

  <li class="todo-item">

    <div class="todo-content">

      <input
        type="checkbox"
        :checked="todo.completed"
        @change="handleToggle"
      >

      <span
        class="todo-text"
        :class="{ completed: todo.completed }"
      >
        {{ todo.text }}
      </span>

    </div>

    <div class="todo-buttons">

      <button @click="handleToggle">
        Toggle
      </button>

      <RouterLink :to="'/todos/' + todo.id">
        <button>
          View
        </button>
      </RouterLink>

      <button @click="handleDelete">
        Delete
      </button>

    </div>

  </li>

</template>

<style scoped>

.todo-item {
  display: flex;
  justify-content: space-between;
  align-items: center;

  background: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 8px;

  padding: 1rem;
  margin-bottom: 1rem;
}

.todo-content {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.todo-text.completed {
  text-decoration: line-through;
  color: #6b7280;
}

.todo-buttons {
  display: flex;
  gap: 0.5rem;
}

.todo-buttons button {
  background: #2563eb;
  color: white;

  border: none;
  border-radius: 6px;

  padding: 0.5rem 0.8rem;
}

</style>