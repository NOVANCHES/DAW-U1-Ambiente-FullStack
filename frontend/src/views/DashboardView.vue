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
    </div>

    <div class="dashboard-grid">
      <div v-if="user?.rol === 'ADMIN_SISTEMA'" class="dashboard-card card-purple">
        <div class="card-icon" aria-hidden="true">
          <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
        </div>
        <h3>Gestión de Usuarios</h3>
        <p>Administra cuentas, asignación de roles y estados activo/inactivo.</p>
        <RouterLink to="/usuarios" class="card-link">Acceder a Usuarios &rarr;</RouterLink>
      </div>

      <div
        v-if="user?.rol === 'ADMIN_SISTEMA' || user?.rol === 'ADMIN_SERVICIOS'"
        class="dashboard-card card-blue"
      >
        <div class="card-icon" aria-hidden="true">
          <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="3"/>
            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
          </svg>
        </div>
        <h3>Administrar Servicios</h3>
        <p>CRUD de catálogo de servicios, precios, duración y disponibilidad.</p>
        <RouterLink to="/servicios/admin" class="card-link">Acceder a Servicios &rarr;</RouterLink>
      </div>

      <div
        v-if="user?.rol === 'ADMIN_SISTEMA' || user?.rol === 'ADMIN_SERVICIOS'"
        class="dashboard-card card-purple"
      >
        <div class="card-icon" aria-hidden="true">
          <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
          </svg>
        </div>
        <h3>Control de Solicitudes</h3>
        <p>Autoriza, programa, atiende y concluye requerimientos de clientes.</p>
        <RouterLink to="/solicitudes" class="card-link">Acceder a Solicitudes &rarr;</RouterLink>
      </div>

      <div
        v-if="user?.rol === 'CLIENTE'"
        class="dashboard-card card-purple"
      >
        <div class="card-icon" aria-hidden="true">
          <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
          </svg>
        </div>
        <h3>Mis Solicitudes</h3>
        <p>Revisa el estado de tus citas, fechas programadas e historial.</p>
        <RouterLink to="/mis-solicitudes" class="card-link">Ver Mis Solicitudes &rarr;</RouterLink>
      </div>

      <div class="dashboard-card card-green">
        <div class="card-icon" aria-hidden="true">
          <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polygon points="12 2 2 7 12 12 22 7 12 2"/>
            <polyline points="2 17 12 22 22 17"/>
            <polyline points="2 12 12 17 22 12"/>
          </svg>
        </div>
        <h3>Catálogo de Servicios</h3>
        <p>Explora la oferta de servicios tecnológicos disponibles.</p>
        <RouterLink to="/servicios" class="card-link">Ver Catálogo &rarr;</RouterLink>
      </div>
    </div>
  </section>
</template>
