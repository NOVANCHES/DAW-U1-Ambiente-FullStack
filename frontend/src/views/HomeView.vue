<template>
  <section class="home">
    <h2>Inicio</h2>
    <p>Plataforma de Autemia para la consulta y solicitud de servicios.</p>
    <p>Desde aquí puedes revisar los servicios disponibles, precios y duración estimada.</p>
    <RouterLink to="/servicios" class="button">Ver servicios</RouterLink>
  </section>
</template>

<style scoped>
.home { padding: 2rem 0; }
.home h2 { margin-bottom: 1rem; }
.home p { margin-bottom: 1rem; }
.button {
  display: inline-block;
  padding: 0.75rem 1.25rem;
  text-decoration: none;
  border: 1px solid #333;
  border-radius: 0.5rem;
}
</style>