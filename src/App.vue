<template>

  <div class="app-container">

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

      </div>

    </header>

    <main class="main-content">
      <RouterView />
    </main>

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