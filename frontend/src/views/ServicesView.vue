<script setup>
import { computed, onMounted, ref } from 'vue'
import ServiceCard from '../components/ServiceCard.vue'
import { listarServicios } from '../services/servicesApi'

const servicios = ref([])
const busqueda = ref('')
const cargando = ref(true)
const error = ref('')

const serviciosFiltrados = computed(() => {
  const texto = busqueda.value.toLowerCase()
  return servicios.value.filter(servicio =>
    servicio.nombre.toLowerCase().includes(texto) ||
    servicio.descripcion?.toLowerCase().includes(texto)
  )
})

onMounted(async () => {
  try {
    servicios.value = await listarServicios()
  } catch (e) {
    error.value = e.message
  } finally {
    cargando.value = false
  }
})
</script>

<template>
  <section class="services-catalog">
    <header class="page-header">
      <div>
        <span class="page-tag">Catálogo</span>
        <h1>Servicios Disponibles</h1>
        <p>Explora los servicios activos y vigentes para contratación.</p>
      </div>
    </header>

    <div class="grid-toolbar">
      <div>
        <label>
          Buscar servicio
          <input
            v-model="busqueda"
            type="search"
            placeholder="Ej. desarrollo web..."
          />
        </label>
      </div>
    </div>

    <p v-if="cargando" aria-live="polite">
      Cargando información...
    </p>
    <p v-else-if="error" role="alert" class="form-message error">
      {{ error }}
    </p>
    <div v-else class="services-grid">
      <ServiceCard
        v-for="servicio in serviciosFiltrados"
        :key="servicio.id"
        :servicio="servicio"
      />
      <p v-if="serviciosFiltrados.length === 0" class="empty-state full-width">
        No se encontraron servicios disponibles.
      </p>
    </div>
  </section>
</template>
