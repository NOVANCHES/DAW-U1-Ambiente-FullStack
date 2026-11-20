<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router'

defineProps({
  loading: {
    type: Boolean,
    default: false
  },
  error: {
    type: String,
    default: ''
  }
})

const emit = defineEmits(['submit'])

const usuario = ref('')
const contrasena = ref('')
const errorLocal = ref('')

function enviarFormulario() {
  errorLocal.value = ''
  if (!usuario.value.trim()) {
    errorLocal.value = 'Ingresa tu usuario'
    return
  }
  if (!contrasena.value) {
    errorLocal.value = 'Ingresa tu contraseña'
    return
  }
  emit('submit', {
    usuario: usuario.value.trim(),
    contrasena: contrasena.value
  })
}
</script>

<template>
  <form class="login-card" @submit.prevent="enviarFormulario">
    <div class="form-header">
      <h2>Iniciar Sesión</h2>
      <p>Accede con tus credenciales asignadas</p>
    </div>

    <div class="field">
      <label for="usuario">Usuario</label>
      <input
        id="usuario"
        v-model="usuario"
        type="text"
        autocomplete="username"
        placeholder="Ej. admin"
      />
    </div>

    <div class="field">
      <label for="contrasena">Contraseña</label>
      <input
        id="contrasena"
        v-model="contrasena"
        type="password"
        autocomplete="current-password"
        placeholder="Ingresa tu contraseña"
      />
    </div>

    <p v-if="errorLocal || error" class="form-message error" role="alert">
      {{ errorLocal || error }}
    </p>

    <button class="btn btn-primary btn-block" type="submit" :disabled="loading">
      {{ loading ? 'Iniciando...' : 'Entrar' }}
    </button>

    <div style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;">
      <span style="color: var(--muted, #64748b);">¿No tienes una cuenta? </span>
      <RouterLink to="/register" style="color: var(--primary, #2563eb); font-weight: 600; text-decoration: none;">
        Regístrate aquí
      </RouterLink>
    </div>
  </form>
</template>
