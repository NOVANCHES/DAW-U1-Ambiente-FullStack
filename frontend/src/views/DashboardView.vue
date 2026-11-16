<script setup>
import { RouterLink } from 'vue-router'
import { useAuth } from '../services/auth'

const { user } = useAuth()
</script>

<template>
  <section class="dashboard">
    <div class="dashboard-hero">
      <div>
        <span class="page-tag">Panel Principal</span>
        <h1>Bienvenido, {{ user?.nombre }}</h1>
        <p>Rol activo: <strong>{{ user?.rol }}</strong> | Correo: {{ user?.email }}</p>
      </div>
      <div class="hero-icon">🚀</div>
    </div>

    <div class="dashboard-grid">
      <div v-if="user?.rol === 'ADMIN_SISTEMA'" class="dashboard-card card-purple">
        <div class="card-icon">👥</div>
        <h3>Gestión de Usuarios</h3>
        <p>Administra cuentas, asignación de roles y estados activo/inactivo.</p>
        <RouterLink to="/usuarios" class="card-link">Ir a Usuarios →</RouterLink>
      </div>

      <div
        v-if="user?.rol === 'ADMIN_SISTEMA' || user?.rol === 'ADMIN_SERVICIOS'"
        class="dashboard-card card-blue"
      >
        <div class="card-icon">⚙️</div>
        <h3>Administrar Servicios</h3>
        <p>CRUD de catálogo de servicios, precios, duración y disponibilidad.</p>
        <RouterLink to="/servicios/admin" class="card-link">Ir a Administración de Servicios →</RouterLink>
      </div>

      <div
        v-if="user?.rol === 'ADMIN_SISTEMA' || user?.rol === 'ADMIN_SERVICIOS'"
        class="dashboard-card card-purple"
      >
        <div class="card-icon">📑</div>
        <h3>Control de Solicitudes</h3>
        <p>Autoriza, programa, atiende y concluye requerimientos de clientes.</p>
        <RouterLink to="/solicitudes" class="card-link">Ir a Solicitudes →</RouterLink>
      </div>

      <div
        v-if="user?.rol === 'CLIENTE'"
        class="dashboard-card card-purple"
      >
        <div class="card-icon">📂</div>
        <h3>Mis Solicitudes</h3>
        <p>Revisa el estado de tus citas, fechas programadas e historial.</p>
        <RouterLink to="/mis-solicitudes" class="card-link">Ver Mis Solicitudes →</RouterLink>
      </div>

      <div class="dashboard-card card-green">
        <div class="card-icon">📋</div>
        <h3>Catálogo de Servicios</h3>
        <p>Explora la oferta de servicios tecnológicos disponibles.</p>
        <RouterLink to="/servicios" class="card-link">Ver Catálogo →</RouterLink>
      </div>
    </div>
  </section>
</template>
