<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import ServiceCard from '../components/ServiceCard.vue'
import { listarServicios } from '../services/servicesApi'
import { crearSolicitud } from '../services/requestsApi'
import { useAuth } from '../services/auth'

const router = useRouter()
const { user } = useAuth()
const servicios = ref([])
const busqueda = ref('')
const cargando = ref(true)
const error = ref('')
const mensajeExito = ref('')

const modalSolicitud = ref(false)
const modalDetalle = ref(false)
const servicioSeleccionado = ref(null)
const observaciones = ref('')
const enviando = ref(false)
const errorModal = ref('')

const serviciosFiltrados = computed(() => {
  const texto = busqueda.value.toLowerCase()
  return servicios.value
    .filter(servicio => servicio.activo === undefined || Number(servicio.activo) === 1)
    .filter(servicio =>
      servicio.nombre.toLowerCase().includes(texto) ||
      servicio.descripcion?.toLowerCase().includes(texto) ||
      servicio.categoria?.toLowerCase().includes(texto)
    )
})

function abrirSolicitud(servicio) {
  servicioSeleccionado.value = servicio
  observaciones.value = ''
  errorModal.value = ''
  modalSolicitud.value = true
}

function abrirDetalle(servicio) {
  servicioSeleccionado.value = servicio
  modalDetalle.value = true
}

async function confirmarSolicitud() {
  if (!servicioSeleccionado.value) return
  enviando.value = true
  errorModal.value = ''
  try {
    await crearSolicitud({
      servicio_id: servicioSeleccionado.value.id,
      observaciones: observaciones.value
    })
    modalSolicitud.value = false
    mensajeExito.value = `¡Solicitud para "${servicioSeleccionado.value.nombre}" registrada con éxito!`
    setTimeout(() => {
      mensajeExito.value = ''
    }, 5000)
  } catch (e) {
    errorModal.value = e.message || 'No fue posible registrar la solicitud'
  } finally {
    enviando.value = false
  }
}

onMounted(async () => {
  try {
    servicios.value = await listarServicios({ activo: 1 })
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
      <div v-if="user?.rol === 'CLIENTE'">
        <RouterLink to="/mis-solicitudes" class="btn btn-outline">
          Ver Mis Solicitudes
        </RouterLink>
      </div>
    </header>

    <div v-if="mensajeExito" class="form-message success" role="status">
      {{ mensajeExito }}
    </div>

    <div class="grid-toolbar">
      <div>
        <label>
          Buscar servicio
          <input
            v-model="busqueda"
            type="search"
            placeholder="Ej. desarrollo web, soporte, redes..."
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
        :can-request="user?.rol === 'CLIENTE'"
        @request="abrirSolicitud"
        @consult="abrirDetalle"
      />
      <p v-if="serviciosFiltrados.length === 0" class="empty-state full-width">
        No se encontraron servicios disponibles.
      </p>
    </div>

    <!-- Modal de confirmación de solicitud -->
    <div v-if="modalSolicitud" class="modal-backdrop" @click.self="modalSolicitud = false">
      <div class="modal-card" role="dialog" aria-modal="true">
        <header class="modal-header">
          <h2>Solicitar Servicio</h2>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="modalSolicitud = false">&times;</button>
        </header>

        <div v-if="errorModal" class="form-message error" role="alert">
          {{ errorModal }}
        </div>

        <div v-if="servicioSeleccionado" class="solicitud-resumen">
          <p><strong>Servicio:</strong> {{ servicioSeleccionado.nombre }}</p>
          <p><strong>Precio a contratar:</strong> ${{ Number(servicioSeleccionado.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }} MXN</p>
          <p class="text-secondary">{{ servicioSeleccionado.descripcion }}</p>
        </div>

        <form @submit.prevent="confirmarSolicitud" class="crud-form">
          <label class="full-width">
            Observaciones o requerimientos específicos:
            <textarea
              v-model="observaciones"
              rows="3"
              placeholder="Indica detalles sobre tu requerimiento o disponibilidad horaria..."
            ></textarea>
          </label>

          <div class="modal-actions">
            <button type="button" class="btn btn-outline" @click="modalSolicitud = false">
              Cancelar
            </button>
            <button type="submit" class="btn btn-primary" :disabled="enviando">
              {{ enviando ? 'Enviando...' : 'Confirmar Solicitud' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal de detalle de servicio (para consulta administrativa) -->
    <div v-if="modalDetalle" class="modal-backdrop" @click.self="modalDetalle = false">
      <div class="modal-card" role="dialog" aria-modal="true">
        <header class="modal-header">
          <h2>{{ servicioSeleccionado?.nombre }}</h2>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="modalDetalle = false">&times;</button>
        </header>

        <div v-if="servicioSeleccionado" class="solicitud-resumen">
          <p><strong>Descripción:</strong> {{ servicioSeleccionado.descripcion }}</p>
          <p v-if="servicioSeleccionado.duracion_minutos">
            <strong>Duración estimada:</strong> {{ servicioSeleccionado.duracion_minutos }} minutos
          </p>
          <p>
            <strong>Precio:</strong>
            ${{ Number(servicioSeleccionado.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }} MXN
          </p>
        </div>

        <div class="modal-actions">
          <button type="button" class="btn btn-outline" @click="modalDetalle = false">
            Cerrar
          </button>
          <RouterLink
            v-if="user?.rol === 'ADMIN_SISTEMA' || user?.rol === 'ADMIN_SERVICIOS'"
            to="/servicios/admin"
            class="btn btn-primary"
            @click="modalDetalle = false"
          >
            Administrar servicios
          </RouterLink>
        </div>
      </div>
    </div>
  </section>
</template>
