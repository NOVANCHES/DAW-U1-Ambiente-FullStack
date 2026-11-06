<script setup>
defineProps({
  servicio: {
    type: Object,
    required: true
  }
})
</script>

<template>
  <article class="service-card">
    <div>
      <h3>{{ servicio.nombre }}</h3>
      <p>{{ servicio.descripcion }}</p>
      <small v-if="servicio.duracion_minutos" style="color: var(--muted); display: block; margin-top: 0.5rem;">
        ⏱️ Duración: {{ servicio.duracion_minutos }} min
      </small>
    </div>
    <div>
      <p class="service-price">
        ${{ Number(servicio.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }}
      </p>
      <button class="btn btn-primary btn-block" type="button" :aria-label="`Consultar ${servicio.nombre}`">
        Consultar
      </button>
    </div>
  </article>
</template>
