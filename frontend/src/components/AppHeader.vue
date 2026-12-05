<script setup>
import { ref, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { useAuth } from '../services/auth'

const route = useRoute()
const router = useRouter()
const { user, authenticated, logout } = useAuth()

const menuOpen = ref(false)

watch(
  () => route.fullPath,
  () => {
    menuOpen.value = false
  }
)

async function cerrarSesion() {
  menuOpen.value = false
  await logout()
  router.push('/login')
}
</script>

<template>
  <header class="app-header">
    <div class="header-brand">
      <img
        class="brand-logo"
        src="../assets/autemia-logo.png"
        alt="Logo de Autemia"
      />
      <div>
        <strong>Autemia</strong>
        <small>Servicios y Solicitudes</small>
      </div>
    </div>

    <button
      v-if="authenticated"
      type="button"
      class="menu-toggle"
      :aria-expanded="menuOpen"
      aria-label="Abrir o cerrar menú de navegación"
      @click="menuOpen = !menuOpen"
    >
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <line v-if="!menuOpen" x1="3" y1="6" x2="21" y2="6" />
        <line v-if="!menuOpen" x1="3" y1="12" x2="21" y2="12" />
        <line v-if="!menuOpen" x1="3" y1="18" x2="21" y2="18" />
        <line v-else x1="6" y1="6" x2="18" y2="18" />
        <line v-if="menuOpen" x1="18" y1="6" x2="6" y2="18" />
      </svg>
    </button>

    <div
      v-if="authenticated"
      class="header-panel"
      :class="{ 'is-open': menuOpen }"
    >
      <nav class="nav-links">
        <RouterLink to="/dashboard">Dashboard</RouterLink>
        <RouterLink
          v-if="user?.rol === 'ADMIN_SISTEMA'"
          to="/usuarios"
        >
          Usuarios
        </RouterLink>
        <RouterLink
          v-if="user?.rol === 'ADMIN_SISTEMA' || user?.rol === 'ADMIN_SERVICIOS'"
          to="/servicios/admin"
        >
          Administrar servicios
        </RouterLink>
        <RouterLink
          v-if="user?.rol === 'ADMIN_SISTEMA' || user?.rol === 'ADMIN_SERVICIOS'"
          to="/solicitudes"
        >
          Solicitudes
        </RouterLink>
        <RouterLink
          v-if="user?.rol === 'CLIENTE'"
          to="/mis-solicitudes"
        >
          Mis solicitudes
        </RouterLink>
        <RouterLink to="/servicios">
          Catálogo
        </RouterLink>
      </nav>

      <div class="header-user">
        <span class="user-greeting">
          {{ user?.nombre }} <small>({{ user?.rol }})</small>
        </span>
        <button class="btn-logout" type="button" @click="cerrarSesion">
          Cerrar sesión
        </button>
      </div>
    </div>
  </header>
</template>
