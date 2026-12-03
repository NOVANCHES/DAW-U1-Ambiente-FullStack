<script setup>
import { onMounted, ref } from 'vue'
import DataGrid from '../../components/DataGrid.vue'
import RequestStatusBadge from '../../components/RequestStatusBadge.vue'
import RequestActionModal from '../../components/RequestActionModal.vue'
import {
  listarSolicitudes,
  autorizarSolicitud,
  rechazarSolicitud,
  programarSolicitud,
  iniciarSolicitud,
  completarSolicitud,
  cancelarSolicitud,
  obtenerHistorial
} from '../../services/requestsApi'

const solicitudes = ref([])
const cargando = ref(true)
const error = ref('')
const mensajeExito = ref('')

// Modal de acción administrativa
const modalAccion = ref(false)
const tipoAccion = ref('')
const solicitudSeleccionada = ref(null)
const errorAccion = ref('')
const procesandoAccion = ref(false)

// Modal de Historial / Timeline
const modalHistorial = ref(false)
const historialActual = ref([])
const cargandoHistorial = ref(false)
const errorHistorial = ref('')

const columns = [
  { key: 'id', label: 'Folio' },
  { key: 'cliente', label: 'Cliente' },
  { key: 'servicio', label: 'Servicio' },
  {
    key: 'precio_contratado',
    label: 'Precio',
    formatter: v => `$${Number(v).toLocaleString('es-MX', { minimumFractionDigits: 2 })}`
  },
  {
    key: 'fecha_solicitud',
    label: 'Solicitud',
    formatter: v => v ? new Date(v).toLocaleString('es-MX') : '-'
  },
  {
    key: 'fecha_programada',
    label: 'Programada',
    formatter: v => v ? new Date(v).toLocaleString('es-MX') : '-'
  },
  { key: 'estado', label: 'Estado' },
  { key: 'administrador', label: 'Atendido Por', formatter: v => v || 'Sin asignar' },
  { key: 'actions', label: 'Acciones' }
]

async function cargarSolicitudes() {
  cargando.value = true
  error.value = ''
  try {
    solicitudes.value = await listarSolicitudes()
  } catch (e) {
    error.value = e.message || 'Error al cargar las solicitudes'
  } finally {
    cargando.value = false
  }
}

function abrirAccion(tipo, row) {
  tipoAccion.value = tipo
  solicitudSeleccionada.value = row
  errorAccion.value = ''
  modalAccion.value = true
}

async function procesarAccion(payload) {
  procesandoAccion.value = true
  errorAccion.value = ''
  try {
    const { type, id, observaciones, fecha_programada } = payload
    if (type === 'AUTHORIZE') {
      await autorizarSolicitud(id)
      mensajeExito.value = `Solicitud #${id} autorizada exitosamente.`
    } else if (type === 'REJECT') {
      await rechazarSolicitud(id, observaciones)
      mensajeExito.value = `Solicitud #${id} rechazada.`
    } else if (type === 'SCHEDULE') {
      await programarSolicitud(id, { fecha_programada, observaciones })
      mensajeExito.value = `Solicitud #${id} programada para ${fecha_programada}.`
    } else if (type === 'START') {
      await iniciarSolicitud(id)
      mensajeExito.value = `Servicio #${id} marcado como EN PROCESO.`
    } else if (type === 'COMPLETE') {
      await completarSolicitud(id, observaciones)
      mensajeExito.value = `Servicio #${id} COMPLETADO con éxito.`
    } else if (type === 'CANCEL') {
      await cancelarSolicitud(id, observaciones)
      mensajeExito.value = `Solicitud #${id} cancelada.`
    }

    modalAccion.value = false
    await cargarSolicitudes()
    setTimeout(() => {
      mensajeExito.value = ''
    }, 4000)
  } catch (e) {
    errorAccion.value = e.message || 'Error al procesar la acción'
  } finally {
    procesandoAccion.value = false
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

onMounted(() => {
  cargarSolicitudes()
})
</script>

<template>
  <section class="admin-page admin-solicitudes-view">
    <header class="page-header">
      <div>
        <span class="page-tag">Administración</span>
        <h1>Control de Solicitudes y Servicios</h1>
        <p>Gestiona el flujo transaccional: autorización, programación de fechas, atención y cierre de servicios.</p>
      </div>
      <div>
        <button type="button" class="btn btn-outline" @click="cargarSolicitudes">
          Actualizar
        </button>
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
        title="Gestión de Solicitudes y Flujo Transaccional"
        file-name="solicitudes_admin"
      >
        <template #cell-estado="{ value }">
          <RequestStatusBadge :status="value" />
        </template>

        <template #actions="{ row }">
          <div class="row-actions">
            <!-- Acciones disponibles según el estado actual -->
            <template v-if="row.estado === 'SOLICITADA'">
              <button
                type="button"
                class="btn btn-sm btn-success"
                @click="abrirAccion('AUTHORIZE', row)"
              >
                Autorizar
              </button>
              <button
                type="button"
                class="btn btn-sm btn-danger"
                @click="abrirAccion('REJECT', row)"
              >
                Rechazar
              </button>
            </template>

            <template v-else-if="row.estado === 'AUTORIZADA'">
              <button
                type="button"
                class="btn btn-sm btn-primary"
                @click="abrirAccion('SCHEDULE', row)"
              >
                Programar
              </button>
              <button
                type="button"
                class="btn btn-sm btn-danger"
                @click="abrirAccion('CANCEL', row)"
              >
                Cancelar
              </button>
            </template>

            <template v-else-if="row.estado === 'PROGRAMADA'">
              <button
                type="button"
                class="btn btn-sm btn-info"
                @click="abrirAccion('START', row)"
              >
                Iniciar Atención
              </button>
              <button
                type="button"
                class="btn btn-sm btn-danger"
                @click="abrirAccion('CANCEL', row)"
              >
                Cancelar
              </button>
            </template>

            <template v-else-if="row.estado === 'EN_PROCESO'">
              <button
                type="button"
                class="btn btn-sm btn-success"
                @click="abrirAccion('COMPLETE', row)"
              >
                Completar Servicio
              </button>
            </template>

            <!-- Historial accesible para cualquier estado -->
            <button
              type="button"
              class="btn btn-sm btn-outline"
              @click="verHistorial(row)"
            >
              Historial
            </button>
          </div>
        </template>
      </DataGrid>
    </div>

    <!-- Modal de Acción Administrativa -->
    <RequestActionModal
      v-if="modalAccion"
      :type="tipoAccion"
      :request="solicitudSeleccionada"
      :external-error="errorAccion"
      :submitting="procesandoAccion"
      @confirm="procesarAccion"
      @cancel="modalAccion = false"
    />

    <!-- Modal de Historial / Timeline -->
    <div v-if="modalHistorial" class="modal-backdrop" @click.self="modalHistorial = false">
      <div class="modal-card">
        <header class="modal-header">
          <h2>Trazabilidad de la Solicitud #{{ solicitudSeleccionada?.id }}</h2>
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
              {{ item.comentario || 'Transición de estado registrada.' }}
            </p>
            <small style="color: var(--muted); font-size: 0.82rem;">Registrado por: <strong>{{ item.usuario }}</strong></small>
          </div>
        </div>

        <div class="modal-actions" style="margin-top: 1.5rem;">
          <button type="button" class="btn btn-outline" @click="modalHistorial = false">
            Cerrar
          </button>
        </div>
      </div>
    </div>
  </section>
</template>
