<script setup>
import { RouterLink, useRouter } from 'vue-router'
import { useAuth } from '../services/auth'

const router = useRouter()
const { user, authenticated, logout } = useAuth()

async function cerrarSesion() {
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

    <nav v-if="authenticated" class="nav-links">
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

    <div v-if="authenticated" class="header-user">
      <span class="user-greeting">
        {{ user?.nombre }} <small>({{ user?.rol }})</small>
      </span>
      <button class="btn-logout" type="button" @click="cerrarSesion">
        Cerrar sesión
      </button>
    </div>
  </header>
</template>
