<script setup>
import { onMounted, reactive, ref } from 'vue'
import DataGrid from '../../components/DataGrid.vue'
import {
  listarServicios,
  crearServicio,
  actualizarServicio,
  cambiarEstadoServicio
} from '../../services/servicesApi'

const servicios = ref([])
const modal = ref(false)
const editando = ref(null)
const error = ref('')
const errorBanner = ref('')
const form = reactive({
  nombre: '',
  descripcion: '',
  precio: '',
  duracion_minutos: '',
  activo: 1
})

const columns = [
  {
    key: 'nombre',
    label: 'Servicio'
  },
  {
    key: 'descripcion',
    label: 'Descripción'
  },
  {
    key: 'precio',
    label: 'Precio',
    formatter: value =>
      `$${Number(value).toLocaleString('es-MX', {
        minimumFractionDigits: 2
      })}`
  },
  {
    key: 'duracion_minutos',
    label: 'Duración',
    formatter: value => `${value} min`
  },
  {
    key: 'activo',
    label: 'Estado',
    formatter: value => (Number(value) === 1 ? 'Activo' : 'Inactivo')
  },
  {
    key: 'actions',
    label: 'Acciones',
    searchable: false,
    export: false
  }
]

async function cargar() {
  errorBanner.value = ''
  try {
    servicios.value = await listarServicios()
  } catch (e) {
    errorBanner.value = e.message || 'Error al cargar los servicios'
  }
}

function nuevo() {
  editando.value = null
  error.value = ''
  Object.assign(form, {
    nombre: '',
    descripcion: '',
    precio: '',
    duracion_minutos: '',
    activo: 1
  })
  modal.value = true
}

function editar(servicio) {
  editando.value = servicio.id
  error.value = ''
  Object.assign(form, {
    nombre: servicio.nombre,
    descripcion: servicio.descripcion,
    precio: servicio.precio,
    duracion_minutos: servicio.duracion_minutos,
    activo: Number(servicio.activo)
  })
  modal.value = true
}

async function guardar() {
  error.value = ''
  try {
    const payload = {
      ...form,
      precio: Number(form.precio),
      duracion_minutos: Number(form.duracion_minutos),
      activo: Number(form.activo)
    }
    if (editando.value) {
      await actualizarServicio(editando.value, payload)
    } else {
      await crearServicio(payload)
    }
    modal.value = false
    await cargar()
  } catch (e) {
    error.value = e.message
  }
}

async function cambiarEstado(servicio) {
  errorBanner.value = ''
  try {
    const nuevoEstado = Number(servicio.activo) === 1 ? 0 : 1
    await cambiarEstadoServicio(servicio.id, nuevoEstado)
    await cargar()
  } catch (e) {
    errorBanner.value = e.message || 'No se pudo cambiar el estado del servicio'
  }
}

onMounted(cargar)
</script>

<template>
  <section class="admin-page">
    <header class="page-header">
      <div>
        <span class="page-tag">Administración</span>
        <h1>Servicios</h1>
        <p>Administra catálogo de servicios ofrecidos, precios y disponibilidad.</p>
      </div>
      <button class="btn btn-primary" @click="nuevo">
        + Nuevo servicio
      </button>
    </header>

    <div v-if="errorBanner" class="form-message error" role="alert">
      {{ errorBanner }}
    </div>

    <DataGrid
      :rows="servicios"
      :columns="columns"
      title="Reporte de Servicios"
      file-name="servicios"
    >
      <template #actions="{ row }">
        <div class="row-actions">
          <button class="action-edit" @click="editar(row)">
            Editar
          </button>
          <button class="action-status" @click="cambiarEstado(row)">
            {{ Number(row.activo) === 1 ? 'Inactivar' : 'Activar' }}
          </button>
        </div>
      </template>
    </DataGrid>

    <div v-if="modal" class="modal-backdrop" @click.self="modal = false">
      <div class="modal-card" role="dialog" aria-modal="true">
        <header class="modal-header">
          <h2>
            {{ editando ? 'Editar servicio' : 'Nuevo servicio' }}
          </h2>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="modal = false">&times;</button>
        </header>
        <form class="crud-form" @submit.prevent="guardar">
          <label class="full-width">
            Nombre del servicio
            <input v-model="form.nombre" required />
          </label>
          <label class="full-width">
            Descripción
            <textarea v-model="form.descripcion" rows="3" required></textarea>
          </label>
          <label>
            Precio ($)
            <input
              v-model="form.precio"
              type="number"
              step="0.01"
              min="0"
              required
            />
          </label>
          <label>
            Duración (minutos)
            <input
              v-model.number="form.duracion_minutos"
              type="number"
              min="1"
              required
            />
          </label>
          <label class="full-width">
            Estado
            <select v-model.number="form.activo">
              <option :value="1">Activo</option>
              <option :value="0">Inactivo</option>
            </select>
          </label>
          <p v-if="error" class="form-message error full-width">
            {{ error }}
          </p>
          <div class="modal-actions">
            <button type="button" class="btn btn-outline" @click="modal = false">
              Cancelar
            </button>
            <button class="btn btn-primary" type="submit">
              Guardar
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
</template>
