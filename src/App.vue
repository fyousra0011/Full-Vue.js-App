<template>
  <div class="app-container">

    <header class="app-header">
      <h1>My Vue Todo Board</h1>

      <nav>
        <RouterLink to="/">Home</RouterLink>
        <RouterLink to="/todos">Todos</RouterLink>
      </nav>
    </header>

    <main>
      <RouterView />
    </main>

  </div>
</template>

<style scoped>
.app-container {
  font-family: Arial, sans-serif;
}

.app-header {
  background: #2563eb;
  color: white;
  padding: 1rem;
}

nav {
  margin-top: 0.5rem;
}

nav a {
  color: white;
  text-decoration: none;
  margin-right: 1rem;
}

nav a.router-link-active {
  font-weight: bold;
  text-decoration: underline;
}
</style>