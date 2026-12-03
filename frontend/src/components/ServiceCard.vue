<script setup>
const props = defineProps({
  servicio: {
    type: Object,
    required: true
  },
  canRequest: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['request', 'consult'])
</script>

<template>
  <article class="service-card">
    <div>
      <h3>{{ servicio.nombre }}</h3>
      <p>{{ servicio.descripcion }}</p>
      <small v-if="servicio.duracion_minutos" style="color: var(--muted); display: block; margin-top: 0.5rem;">
        Duración: {{ servicio.duracion_minutos }} min
      </small>
    </div>
    <div>
      <p class="service-price">
        ${{ Number(servicio.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }}
      </p>
      <button
        v-if="canRequest"
        type="button"
        class="btn btn-primary btn-block"
        :aria-label="`Solicitar ${servicio.nombre}`"
        @click="emit('request', servicio)"
      >
        Solicitar servicio
      </button>
      <button
        v-else
        class="btn btn-outline btn-block"
        type="button"
        :aria-label="`Consultar ${servicio.nombre}`"
        @click="emit('consult', servicio)"
      >
        Consultar
      </button>
    </div>
  </article>
</template>
