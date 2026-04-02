const routes = [
  {
    path: '/',
    component: () => import('layouts/LandingLayout.vue'),
    children: [
      { path: '', name: 'landing', component: () => import('pages/IndexPage.vue') }
    ]
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('pages/LoginPage.vue')
  },
  {
    path: '/app',
    meta: { requiresAuth: true },
    component: () => import('layouts/MainLayout.vue'),
    children: [
      { path: 'dashboard', name: 'dashboard', component: () => import('pages/DashboardPage.vue') },
      { path: 'tenants', name: 'tenants', component: () => import('pages/TenantsPage.vue') },
      { path: 'usuarios', name: 'usuarios', component: () => import('pages/UsuariosPage.vue') },
      { path: 'landing-leads', name: 'landing-admin', component: () => import('pages/LandingAdminPage.vue') },
      { path: 'alumnos', name: 'alumnos', component: () => import('pages/AlumnosPage.vue') },
      { path: 'alumnos/:id', name: 'alumno-detalle', component: () => import('pages/AlumnoDetallePage.vue') },
      { path: 'modulos', name: 'modulos', component: () => import('pages/ModulosPage.vue') },
      { path: 'horarios', name: 'horarios', component: () => import('pages/HorariosPage.vue') },
      { path: 'profesores', name: 'profesores', component: () => import('pages/ProfesoresPage.vue') },
      { path: 'ayudantes', name: 'ayudantes', component: () => import('pages/AyudantesPage.vue') },
      { path: 'inscripciones', name: 'inscripciones', component: () => import('pages/InscripcionesPage.vue') },
      { path: 'asistencias', name: 'asistencias', component: () => import('pages/AsistenciasPage.vue') },
      { path: 'pagos', name: 'pagos', component: () => import('pages/PagosPage.vue') },
      { path: 'recibos', name: 'recibos', component: () => import('pages/RecibosPage.vue') },
      { path: 'alertas', name: 'alertas', component: () => import('pages/AlertasPage.vue') },
      { path: 'reportes', name: 'reportes', component: () => import('pages/ReportesPage.vue') }
    ]
  },
  {
    path: '/no-autorizado',
    name: 'no-autorizado',
    component: () => import('pages/NotAuthorizedPage.vue')
  },
  {
    path: '/:catchAll(.*)*',
    component: () => import('pages/ErrorNotFound.vue')
  }
]

export default routes
