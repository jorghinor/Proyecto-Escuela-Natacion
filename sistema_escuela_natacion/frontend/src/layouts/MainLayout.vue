<template>
  <q-layout view="lHh Lpr lFf" class="bg-layout">
    <!-- Header -->
    <q-header elevated class="bg-gradient-header text-white shadow-10">
      <q-toolbar class="q-py-sm">
        <q-btn flat dense round icon="menu" @click="toggleLeftDrawer" />
        <q-toolbar-title class="text-weight-bold">
          <q-icon name="waves" size="sm" class="q-mr-sm" />
          Escuela de Natación
        </q-toolbar-title>

        <div class="q-gutter-sm row items-center no-wrap">
          <q-chip outline color="white" text-color="white" icon="security" class="text-weight-bold">
            {{ auth.user?.role?.nombre }}
          </q-chip>
          <q-btn flat dense round icon="logout" @click="onLogout" />
        </div>
      </q-toolbar>
    </q-header>

    <!-- Menú Lateral -->
    <q-drawer v-model="leftDrawerOpen" show-if-above bordered class="bg-drawer" :width="280">
      <q-scroll-area class="fit">
        <q-list padding class="menu-list">

          <!-- Perfil del Usuario -->
          <div class="text-center q-pa-lg">
            <q-avatar size="70px" class="shadow-10 q-mb-sm">
              <q-icon name="person" color="primary" />
            </q-avatar>
            <div class="text-h6 text-weight-bold text-primary">{{ auth.user?.nombres }}</div>
            <div class="text-caption text-grey-8">Escuela #{{ auth.user?.tenant_id }}</div>
          </div>

          <q-separator />

          <!-- SECCIÓN: ADMINISTRACIÓN GLOBAL -->
          <template v-if="isGlobalAdmin">
            <q-item-label header class="text-uppercase text-weight-bolder text-indigo-9 q-mt-md">Administración Global</q-item-label>
            <q-item clickable v-ripple to="/app/tenants" class="menu-item bg-indigo-1">
              <q-item-section avatar><q-icon name="domain" color="indigo-10" /></q-item-section>
              <q-item-section class="text-indigo-10 text-weight-bold">Gestionar Escuelas</q-item-section>
            </q-item>
            <q-item clickable v-ripple to="/app/usuarios" class="menu-item">
              <q-item-section avatar><q-icon name="admin_panel_settings" /></q-item-section>
              <q-item-section>Control de Usuarios</q-item-section>
            </q-item>
            <q-item clickable v-ripple to="/app/landing-leads" class="menu-item">
              <q-item-section avatar><q-icon name="insights" /></q-item-section>
              <q-item-section>Leads Landing Page</q-item-section>
            </q-item>
            <q-separator spaced />
          </template>

          <!-- NAVEGACIÓN PRINCIPAL -->
          <q-item-label header class="text-uppercase text-weight-bolder text-grey-6">Navegación</q-item-label>
          <q-item clickable v-ripple to="/app/dashboard" exact class="menu-item">
            <q-item-section avatar><q-icon name="dashboard" /></q-item-section>
            <q-item-section>Dashboard</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/alumnos" class="menu-item">
            <q-item-section avatar><q-icon name="people" /></q-item-section>
            <q-item-section>Alumnos</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/modulos" class="menu-item">
            <q-item-section avatar><q-icon name="view_module" /></q-item-section>
            <q-item-section>Módulos</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/horarios" class="menu-item">
            <q-item-section avatar><q-icon name="schedule" /></q-item-section>
            <q-item-section>Horarios</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/profesores" class="menu-item">
            <q-item-section avatar><q-icon name="school" /></q-item-section>
            <q-item-section>Profesores</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/ayudantes" class="menu-item">
            <q-item-section avatar><q-icon name="support" /></q-item-section>
            <q-item-section>Ayudantes</q-item-section>
          </q-item>

          <!-- OPERACIONES -->
          <q-item-label header class="text-uppercase text-weight-bolder text-grey-6 q-mt-md">Operaciones</q-item-label>
          <q-item clickable v-ripple to="/app/inscripciones" class="menu-item">
            <q-item-section avatar><q-icon name="assignment" /></q-item-section>
            <q-item-section>Inscripciones</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/asistencias" class="menu-item">
            <q-item-section avatar><q-icon name="check_circle" /></q-item-section>
            <q-item-section>Asistencias</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/pagos" class="menu-item">
            <q-item-section avatar><q-icon name="payments" /></q-item-section>
            <q-item-section>Pagos</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/recibos" class="menu-item">
            <q-item-section avatar><q-icon name="receipt" /></q-item-section>
            <q-item-section>Recibos</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/alertas" class="menu-item">
            <q-item-section avatar><q-icon name="notification_important" /></q-item-section>
            <q-item-section>Alertas</q-item-section>
          </q-item>
          <q-item clickable v-ripple to="/app/reportes" class="menu-item">
            <q-item-section avatar><q-icon name="bar_chart" /></q-item-section>
            <q-item-section>Reportes</q-item-section>
          </q-item>
        </q-list>
      </q-scroll-area>
    </q-drawer>

    <!-- Contenido -->
    <q-page-container>
      <router-view v-slot="{ Component }">
        <transition appear enter-active-class="animated fadeIn" leave-active-class="animated fadeOut">
          <component :is="Component" />
        </transition>
      </router-view>
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from 'src/stores/auth-store'

const leftDrawerOpen = ref(false)
const router = useRouter()
const auth = useAuthStore()

const isGlobalAdmin = computed(() => {
  const user = auth.user
  if (!user) return false
  const roleName = (user.role?.nombre || '').toLowerCase()
  const tenantId = parseInt(user.tenant_id)
  return roleName.includes('admin') || tenantId === 1 || tenantId === 3
})

function toggleLeftDrawer () {
  leftDrawerOpen.value = !leftDrawerOpen.value
}

const onLogout = () => {
  auth.logout()
  router.push({ name: 'login' })
}
</script>

<style lang="scss">
.bg-layout { background: #f4f7f6; }
.bg-gradient-header { background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%) !important; }
.menu-item {
  margin: 4px 12px; border-radius: 8px; color: #455a64;
  &.q-router-link--exact-active { background: rgba(26, 35, 126, 0.1); color: #1a237e; font-weight: bold; }
}
</style>
