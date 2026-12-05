<script setup>
import { computed, ref, watch } from 'vue'

const props = defineProps({
  type: {
    type: String,
    required: true
  },
  request: {
    type: Object,
    required: true
  },
  externalError: {
    type: String,
    default: ''
  },
  submitting: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['confirm', 'cancel'])

const options = {
  AUTHORIZE: { title: 'Autorizar solicitud', button: 'Autorizar', btnClass: 'btn-success' },
  REJECT: { title: 'Rechazar solicitud', button: 'Rechazar', comment: true, commentRequired: true, btnClass: 'btn-danger' },
  SCHEDULE: { title: 'Programar servicio', button: 'Programar', date: true, comment: true, btnClass: 'btn-primary' },
  START: { title: 'Iniciar atención', button: 'Iniciar Atención', btnClass: 'btn-info' },
  COMPLETE: { title: 'Completar servicio', button: 'Completar', comment: true, btnClass: 'btn-success' },
  CANCEL: { title: 'Cancelar solicitud', button: 'Cancelar', comment: true, btnClass: 'btn-danger' }
}

const statusLabels = {
  SOLICITADA: 'Solicitada',
  AUTORIZADA: 'Autorizada',
  RECHAZADA: 'Rechazada',
  PROGRAMADA: 'Programada',
  EN_PROCESO: 'En proceso',
  COMPLETADA: 'Completada',
  CANCELADA: 'Cancelada'
}

const formattedStatus = computed(() => statusLabels[props.request?.estado] || props.request?.estado)

const currentConfig = computed(() => options[props.type] || { title: 'Acción', button: 'Confirmar' })

const comentario = ref('')
const fechaProgramada = ref('')
const error = ref('')

watch(() => props.type, () => {
  comentario.value = ''
  fechaProgramada.value = ''
  error.value = ''
}, { immediate: true })

function submitAction() {
  error.value = ''

  if (currentConfig.value.commentRequired && !comentario.value.trim()) {
    error.value = 'El motivo u observación es obligatorio.'
    return
  }

  if (currentConfig.value.date) {
    if (!fechaProgramada.value) {
      error.value = 'Debe indicar una fecha y hora de programación.'
      return
    }
    const selectedDate = new Date(fechaProgramada.value)
    if (selectedDate <= new Date()) {
      error.value = 'La fecha debe ser posterior a la fecha actual.'
      return
    }
  }

  emit('confirm', {
    type: props.type,
    id: props.request.id,
    observaciones: comentario.value.trim(),
    fecha_programada: fechaProgramada.value
  })
}
</script>

<template>
  <div class="modal-backdrop" @click.self="emit('cancel')">
    <div class="modal-card" role="dialog" aria-modal="true">
      <header class="modal-header">
        <h2>{{ currentConfig.title }}</h2>
        <button type="button" class="btn-close" aria-label="Cerrar" @click="emit('cancel')">&times;</button>
      </header>

      <div v-if="error || externalError" class="form-message error" role="alert">
        {{ error || externalError }}
      </div>

      <div class="solicitud-resumen">
        <p><strong>Folio:</strong> #{{ request.id }}</p>
        <p><strong>Servicio:</strong> {{ request.servicio }}</p>
        <p v-if="request.cliente"><strong>Cliente:</strong> {{ request.cliente }}</p>
        <p><strong>Estado actual:</strong> {{ formattedStatus }}</p>
      </div>

      <form @submit.prevent="submitAction" class="crud-form">
        <label v-if="currentConfig.date" class="full-width">
          Fecha y hora de atención:
          <input
            v-model="fechaProgramada"
            type="datetime-local"
            required
          />
        </label>

        <label v-if="currentConfig.comment" class="full-width">
          {{ currentConfig.commentRequired ? 'Motivo u observaciones (obligatorio):' : 'Observaciones adicionales:' }}
          <textarea
            v-model="comentario"
            rows="3"
            :placeholder="currentConfig.commentRequired ? 'Ingresa el motivo del rechazo...' : 'Notas para el cliente o seguimiento...'"
          ></textarea>
        </label>

        <div class="modal-actions">
          <button type="button" class="btn btn-outline" :disabled="submitting" @click="emit('cancel')">
            Cancelar
          </button>
          <button type="submit" class="btn" :class="currentConfig.btnClass || 'btn-primary'" :disabled="submitting">
            {{ submitting ? 'Procesando...' : currentConfig.button }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>
