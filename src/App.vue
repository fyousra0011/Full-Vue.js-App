<script setup>

import { ref } from 'vue'

const darkMode = ref(false)

function toggleDarkMode() {
  darkMode.value = !darkMode.value
}

</script>

<template>

  <div
    class="app-container"
    :class="{ dark: darkMode }"
  >

    <header class="app-header">

      <div class="header-content">

        <h1>Vue Todo Board</h1>

        <nav>

          <RouterLink to="/">
            Home
          </RouterLink>

          <RouterLink to="/todos">
            Todos
          </RouterLink>

        </nav>

        <button
          class="theme-btn"
          @click="toggleDarkMode"
        >
          {{ darkMode ? '☀ Light' : '🌙 Dark' }}
        </button>

      </div>

    </header>

    <main class="main-content">
      <RouterView />
    </main>

    <footer class="footer">
      Built with Vue 3 + Pinia + Vue Router
    </footer>

  </div>

</template>

<style scoped>

.app-header {
  background: #2563eb;
  color: white;
  padding: 1rem 2rem;
}

.header-content {
  max-width: 1000px;
  margin: 0 auto;

  display: flex;
  justify-content: space-between;
  align-items: center;
}
.app-container.dark {
  background: #111827;
  color: white;
  min-height: 100vh;
}

.theme-btn {
  background: white;
  color: black;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 6px;
}

.footer {
  text-align: center;
  padding: 2rem;
  font-size: 0.9rem;
}

nav a {
  color: white;
  margin-left: 1rem;
  font-weight: bold;
}

nav a.router-link-active {
  text-decoration: underline;
}

.main-content {
  max-width: 1000px;
  margin: 2rem auto;
  padding: 0 1rem;
}

@media (max-width: 700px) {

  .header-content {
    flex-direction: column;
    gap: 1rem;
  }

}

</style>