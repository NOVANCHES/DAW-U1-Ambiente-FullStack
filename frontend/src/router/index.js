import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '../services/auth'
import LoginView from '../views/LoginView.vue'
import DashboardView from '../views/DashboardView.vue'
import ServicesView from '../views/ServicesView.vue'

const routes = [
  {
    path: '/',
    redirect: '/dashboard'
  },
  {
    path: '/login',
    name: 'login',
    component: LoginView,
    meta: {
      hideHeader: true
    }
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('../views/RegisterView.vue'),
    meta: {
      hideHeader: true
    }
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: DashboardView,
    meta: {
      requiresAuth: true
    }
  },
  {
    path: '/servicios',
    name: 'servicios',
    component: ServicesView,
    meta: {
      requiresAuth: true
    }
  },
  {
    path: '/usuarios',
    name: 'usuarios',
    component: () => import('../views/usuarios/UsersView.vue'),
    meta: {
      requiresAuth: true,
      roles: ['ADMIN_SISTEMA']
    }
  },
  {
    path: '/servicios/admin',
    name: 'servicios-admin',
    component: () => import('../views/servicios/ServicesAdminView.vue'),
    meta: {
      requiresAuth: true,
      roles: ['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']
    }
  },
  {
    path: '/mis-solicitudes',
    name: 'mis-solicitudes',
    component: () => import('../views/solicitudes/MyRequestsView.vue'),
    meta: {
      requiresAuth: true,
      roles: ['CLIENTE']
    }
  },
  {
    path: '/solicitudes',
    name: 'solicitudes',
    component: () => import('../views/solicitudes/RequestsAdminView.vue'),
    meta: {
      requiresAuth: true,
      roles: ['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']
    }
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

router.beforeEach(async (to, from, next) => {
  const { user, authenticated, initialized, checkSession } = useAuth()

  if (!initialized.value) {
    await checkSession()
  }

  if (to.meta.requiresAuth && !authenticated.value) {
    return next({
      name: 'login',
      query: { redirect: to.fullPath }
    })
  }

  if ((to.name === 'login' || to.name === 'register') && authenticated.value) {
    return next({ name: 'dashboard' })
  }

  const requiredRoles = to.meta.roles
  if (requiredRoles && !requiredRoles.includes(user.value?.rol)) {
    return next({ name: 'dashboard' })
  }

  next()
})

export default router
