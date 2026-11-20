<script setup>
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { useAuth } from '../services/auth'

const router = useRouter()
const { register } = useAuth()

const nombre = ref('')
const usuario = ref('')
const email = ref('')
const contrasena = ref('')
const confirmarContrasena = ref('')

const loading = ref(false)
const error = ref('')

async function registrarse() {
  error.value = ''

  if (!nombre.value.trim()) {
    error.value = 'Ingresa tu nombre completo'
    return
  }
  if (!usuario.value.trim()) {
    error.value = 'Ingresa un nombre de usuario'
    return
  }
  if (!email.value.trim()) {
    error.value = 'Ingresa tu correo electrónico'
    return
  }
  if (contrasena.value.length < 8) {
    error.value = 'La contraseña debe tener al menos 8 caracteres'
    return
  }
  if (contrasena.value !== confirmarContrasena.value) {
    error.value = 'Las contraseñas no coinciden'
    return
  }

  loading.value = true
  try {
    await register({
      nombre: nombre.value.trim(),
      usuario: usuario.value.trim(),
      email: email.value.trim(),
      password: contrasena.value
    })
    router.push('/dashboard')
  } catch (e) {
    error.value = e.message || 'Error al registrar la cuenta'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <main class="login-page">
    <section class="login-presentation">
      <span class="presentation-tag">DAW 2026</span>
      <h2>Registro de Nuevo Cliente</h2>
      <p>Crea tu cuenta para consultar el catálogo de servicios, registrar solicitudes en línea y dar seguimiento a su estado en tiempo real.</p>
    </section>

    <section class="login-container">
      <form class="login-card" @submit.prevent="registrarse">
        <div class="form-header">
          <h2>Crear Cuenta</h2>
          <p>Ingresa tus datos para registrarte</p>
        </div>

        <div class="field">
          <label for="reg-nombre">Nombre completo</label>
          <input
            id="reg-nombre"
            v-model="nombre"
            type="text"
            autocomplete="name"
            placeholder="Ej. Juan Pérez González"
            required
          />
        </div>

        <div class="field">
          <label for="reg-usuario">Usuario</label>
          <input
            id="reg-usuario"
            v-model="usuario"
            type="text"
            autocomplete="username"
            placeholder="Ej. jperez"
            required
          />
        </div>

        <div class="field">
          <label for="reg-email">Correo electrónico</label>
          <input
            id="reg-email"
            v-model="email"
            type="email"
            autocomplete="email"
            placeholder="Ej. juan.perez@ejemplo.com"
            required
          />
        </div>

        <div class="field">
          <label for="reg-password">Contraseña</label>
          <input
            id="reg-password"
            v-model="contrasena"
            type="password"
            autocomplete="new-password"
            placeholder="Mínimo 8 caracteres"
            required
          />
        </div>

        <div class="field">
          <label for="reg-confirm">Confirmar contraseña</label>
          <input
            id="reg-confirm"
            v-model="confirmarContrasena"
            type="password"
            autocomplete="new-password"
            placeholder="Repite tu contraseña"
            required
          />
        </div>

        <p v-if="error" class="form-message error" role="alert">
          {{ error }}
        </p>

        <button class="btn btn-primary btn-block" type="submit" :disabled="loading">
          {{ loading ? 'Creando cuenta...' : 'Registrarse' }}
        </button>

        <div style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;">
          <span style="color: var(--muted, #64748b);">¿Ya tienes una cuenta? </span>
          <RouterLink to="/login" style="color: var(--primary, #2563eb); font-weight: 600; text-decoration: none;">
            Inicia sesión aquí
          </RouterLink>
        </div>
      </form>
    </section>
  </main>
</template>
