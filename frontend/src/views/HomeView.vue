<template>
  <section class="home">
    <h2>Inicio</h2>
    <p>Plataforma de Autemia para la consulta y solicitud de servicios.</p>
    <p>Desde aquí puedes revisar los servicios disponibles, precios y duración estimada.</p>
    <RouterLink to="/servicios" class="button">Ver servicios</RouterLink>
  </section>
</template>

<style scoped>
.home {
  padding: 2rem;
  background: var(--bg-surface);
  border: 1px solid var(--border-subtle);
  border-radius: 1rem;
  box-shadow: 0 6px 20px color-mix(in srgb, var(--text-primary) 6%, transparent);
}
.home h2 {
  margin-bottom: 1rem;
  color: var(--text-primary);
}
.home p {
  margin-bottom: 1rem;
  color: var(--text-secondary);
}
.button {
  display: inline-block;
  padding: 0.75rem 1.25rem;
  text-decoration: none;
  background: var(--brand-primary);
  color: var(--text-on-brand);
  border: 1px solid var(--brand-primary);
  border-radius: 0.5rem;
  font-weight: 600;
}
.button:hover {
  background: var(--brand-hover);
  border-color: var(--brand-hover);
}
</style>