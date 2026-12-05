<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuth } from '../services/auth'
import LoginForm from '../components/LoginForm.vue'

const router = useRouter()
const route = useRoute()
const { login } = useAuth()

const loading = ref(false)
const error = ref('')

async function iniciarSesion(credentials) {
  loading.value = true
  error.value = ''
  try {
    await login(credentials)
    const redirect = route.query.redirect || '/dashboard'
    router.push(redirect)
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <main class="login-page">
    <section class="login-presentation">
      <span class="presentation-tag">
        <img
          class="presentation-tag-logo"
          src="../assets/autemia-logo.png"
          alt=""
          aria-hidden="true"
        />
        Autemia
      </span>
      <h2>Portal de Servicios</h2>
      <p>Consulta el catálogo, gestiona solicitudes de atención y revisa el seguimiento de cada servicio.</p>
    </section>
    <section class="login-container">
      <video
        class="login-bg-video"
        autoplay
        muted
        loop
        playsinline
        aria-hidden="true"
      >
        <source src="../assets/login-bg.mp4" type="video/mp4" />
      </video>
      <LoginForm :loading="loading" :error="error" @submit="iniciarSesion" />
    </section>
  </main>
</template>
