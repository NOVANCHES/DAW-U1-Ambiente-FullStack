<script setup>
import { onMounted, ref } from 'vue'
import DataGrid from '../../components/DataGrid.vue'
import RequestStatusBadge from '../../components/RequestStatusBadge.vue'
import { listarMisSolicitudes, cancelarSolicitud, obtenerHistorial } from '../../services/requestsApi'

const solicitudes = ref([])
const cargando = ref(true)
const error = ref('')
const mensajeExito = ref('')

// Modal de Historial / Timeline
const modalHistorial = ref(false)
const historialActual = ref([])
const solicitudSeleccionada = ref(null)
const cargandoHistorial = ref(false)
const errorHistorial = ref('')

// Modal de Cancelación
const modalCancelar = ref(false)
const motivoCancelacion = ref('')
const cancelando = ref(false)
const errorCancelar = ref('')

const columns = [
  { key: 'id', label: 'Folio' },
  { key: 'servicio', label: 'Servicio' },
  {
    key: 'precio_contratado',
    label: 'Precio',
    formatter: v => `$${Number(v).toLocaleString('es-MX', { minimumFractionDigits: 2 })}`
  },
  {
    key: 'fecha_solicitud',
    label: 'Fecha Solicitud',
    formatter: v => v ? new Date(v).toLocaleString('es-MX') : '-'
  },
  {
    key: 'fecha_programada',
    label: 'Programada Para',
    formatter: v => v ? new Date(v).toLocaleString('es-MX') : 'Pendiente'
  },
  { key: 'estado', label: 'Estado' },
  { key: 'actions', label: 'Acciones' }
]

async function cargarSolicitudes() {
  cargando.value = true
  error.value = ''
  try {
    solicitudes.value = await listarMisSolicitudes()
  } catch (e) {
    error.value = e.message || 'Error al cargar tus solicitudes'
  } finally {
    cargando.value = false
  }
}

async function verHistorial(row) {
  solicitudSeleccionada.value = row
  modalHistorial.value = true
  cargandoHistorial.value = true
  errorHistorial.value = ''
  historialActual.value = []
  try {
    historialActual.value = await obtenerHistorial(row.id)
  } catch (e) {
    errorHistorial.value = e.message || 'Error al cargar el historial'
  } finally {
    cargandoHistorial.value = false
  }
}

function abrirCancelar(row) {
  solicitudSeleccionada.value = row
  motivoCancelacion.value = ''
  errorCancelar.value = ''
  modalCancelar.value = true
}

async function confirmarCancelacion() {
  if (!solicitudSeleccionada.value) return
  cancelando.value = true
  errorCancelar.value = ''
  try {
    await cancelarSolicitud(solicitudSeleccionada.value.id, motivoCancelacion.value)
    modalCancelar.value = false
    mensajeExito.value = `La solicitud #${solicitudSeleccionada.value.id} fue cancelada correctamente.`
    await cargarSolicitudes()
    setTimeout(() => {
      mensajeExito.value = ''
    }, 4000)
  } catch (e) {
    errorCancelar.value = e.message || 'Error al cancelar la solicitud'
  } finally {
    cancelando.value = false
  }
}

onMounted(() => {
  cargarSolicitudes()
})
</script>

<template>
  <section class="admin-page mis-solicitudes-view">
    <header class="page-header">
      <div>
        <span class="page-tag">Mi Portal</span>
        <h1>Mis Solicitudes de Servicio</h1>
        <p>Da seguimiento en tiempo real al estado de tus requerimientos y citas programadas.</p>
      </div>
      <div>
        <RouterLink to="/servicios" class="btn btn-primary">
          Nueva Solicitud
        </RouterLink>
      </div>
    </header>

    <div v-if="mensajeExito" class="form-message success" role="status">
      {{ mensajeExito }}
    </div>

    <p v-if="cargando" aria-live="polite">
      Cargando solicitudes...
    </p>
    <p v-else-if="error" role="alert" class="form-message error">
      {{ error }}
    </p>
    <div v-else>
      <DataGrid
        :rows="solicitudes"
        :columns="columns"
        title="Mis Solicitudes de Servicio"
        file-name="mis_solicitudes"
      >
        <template #cell-estado="{ value }">
          <RequestStatusBadge :status="value" />
        </template>

        <template #actions="{ row }">
          <div class="row-actions">
            <button
              type="button"
              class="btn btn-sm btn-outline"
              @click="verHistorial(row)"
            >
              Historial
            </button>
            <button
              v-if="['SOLICITADA', 'AUTORIZADA'].includes(row.estado)"
              type="button"
              class="btn btn-sm btn-danger"
              @click="abrirCancelar(row)"
            >
              Cancelar
            </button>
          </div>
        </template>
      </DataGrid>
    </div>

    <!-- Modal de Historial / Timeline -->
    <div v-if="modalHistorial" class="modal-backdrop" @click.self="modalHistorial = false">
      <div class="modal-card">
        <header class="modal-header">
          <h2>Historial de la Solicitud #{{ solicitudSeleccionada?.id }}</h2>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="modalHistorial = false">&times;</button>
        </header>

        <p v-if="cargandoHistorial">Cargando línea de tiempo...</p>
        <div v-else-if="errorHistorial" class="form-message error" role="alert">
          {{ errorHistorial }}
        </div>
        <div v-else-if="historialActual.length === 0" class="empty-state">
          No hay registros de historial para esta solicitud.
        </div>
        <div v-else class="timeline-container" style="margin-top: 1.5rem;">
          <div
            v-for="item in historialActual"
            :key="item.id"
            class="timeline-item"
          >
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.25rem;">
              <RequestStatusBadge :status="item.estado_nuevo" />
              <small style="color: var(--muted);">{{ new Date(item.fecha).toLocaleString('es-MX') }}</small>
            </div>
            <p style="margin: 0.35rem 0 0.15rem 0; font-size: 0.95rem;">
              {{ item.comentario || 'Actualización de estado en el sistema.' }}
            </p>
            <small style="color: var(--muted); font-size: 0.82rem;">Registrado por: {{ item.usuario }}</small>
          </div>
        </div>

        <div class="modal-actions" style="margin-top: 1.5rem;">
          <button type="button" class="btn btn-outline" @click="modalHistorial = false">
            Cerrar
          </button>
        </div>
      </div>
    </div>

    <!-- Modal de Confirmación de Cancelación -->
    <div v-if="modalCancelar" class="modal-backdrop" @click.self="modalCancelar = false">
      <div class="modal-card">
        <header class="modal-header">
          <h2>Cancelar Solicitud #{{ solicitudSeleccionada?.id }}</h2>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="modalCancelar = false">&times;</button>
        </header>

        <div v-if="errorCancelar" class="form-message error" role="alert">
          {{ errorCancelar }}
        </div>

        <p>¿Estás seguro de que deseas cancelar la solicitud para <strong>{{ solicitudSeleccionada?.servicio }}</strong>?</p>

        <form @submit.prevent="confirmarCancelacion" class="crud-form">
          <label class="full-width">
            Motivo de cancelación (opcional):
            <textarea
              v-model="motivoCancelacion"
              rows="3"
              placeholder="Indica el motivo por el cual cancelas este servicio..."
            ></textarea>
          </label>

          <div class="modal-actions">
            <button type="button" class="btn btn-outline" @click="modalCancelar = false">
              Volver
            </button>
            <button type="submit" class="btn btn-danger" :disabled="cancelando">
              {{ cancelando ? 'Cancelando...' : 'Confirmar Cancelación' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
</template>
