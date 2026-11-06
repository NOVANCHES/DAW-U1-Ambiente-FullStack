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
      <span class="presentation-tag">DAW 2026</span>
      <h2>Portal Administrativo y de Servicios</h2>
      <p>Gestión integral de usuarios, roles, catálogo de servicios y reportes dinámicos.</p>
    </section>
    <section class="login-container">
      <LoginForm :loading="loading" :error="error" @submit="iniciarSesion" />
    </section>
  </main>
</template>
