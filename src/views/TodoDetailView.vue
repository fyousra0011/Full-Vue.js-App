<script setup>

import { computed } from 'vue'

import { useRoute } from 'vue-router'

import { useTodosStore } from '../stores/todos'

const route = useRoute()

const store = useTodosStore()

const todoId = parseInt(route.params.id)

const foundTodo = computed(function() {

  return store.todos.find(function(todo) {
    return todo.id === todoId
  })

})

</script>

<template>

  <div class="detail-page">

    <div v-if="foundTodo">

      <h2>Todo Details</h2>

      <p>
        <strong>ID:</strong>
        {{ foundTodo.id }}
      </p>

      <p>
        <strong>Task:</strong>
        {{ foundTodo.text }}
      </p>

      <p>
        <strong>Status:</strong>

        <span v-if="foundTodo.completed">
          Completed 
        </span>

        <span v-else>
          Not Completed ❌
        </span>

      </p>

    </div>

    <div v-else>

      <h2>Todo Not Found</h2>

    </div>

  </div>

</template>

<style scoped>

.detail-page {
  background: white;

  padding: 2rem;

  border-radius: 10px;

  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

h2 {
  margin-bottom: 1.5rem;
}

p {
  margin-bottom: 1rem;
}

</style>