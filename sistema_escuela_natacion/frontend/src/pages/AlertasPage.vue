<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner Estándar -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            CENTRO DE CONTROL
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Monitor de Alertas y Notificaciones Críticas</div>
          </div>
        </transition>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <!-- Filtros de Alertas -->
      <q-card class="glass-card q-mb-xl shadow-20 border-left-primary">
        <q-card-section class="q-pa-lg">
          <div class="row q-col-gutter-md items-center">
            <div class="col-12 col-md-3">
              <q-select v-model="filtroTipo" :options="['Faltas', 'Modulo', 'CargaHorario']" label="Tipo de Alerta" outlined stack-label clearable class="luxury-input" />
            </div>
            <div class="col-12 col-md-3">
              <q-select v-model="filtroSeveridad" :options="['Alta', 'Media', 'Baja']" label="Urgencia" outlined stack-label clearable class="luxury-input" />
            </div>
            <div class="col-12 col-md-3">
              <q-select v-model="filtroResuelta" :options="[{label: 'Pendientes', value: 0}, {label: 'Resueltas', value: 1}]" label="Estado" outlined stack-label clearable class="luxury-input" emit-value map-options />
            </div>
            <div class="col-12 col-md-3">
              <q-btn unelevated rounded color="primary" label="Filtrar Monitor" icon="filter_list" @click="fetchRows" class="full-width q-py-md shadow-2" />
            </div>
          </div>
        </q-card-section>
      </q-card>

      <!-- Tabla de Alertas Luxury -->
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-card-section class="bg-white q-pa-lg row items-center">
          <div class="text-h6 text-primary text-weight-bold">Monitor de Notificaciones</div>
          <q-space />
          <q-btn flat round color="primary" icon="refresh" @click="fetchRows">
            <q-tooltip>Actualizar ahora</q-tooltip>
          </q-btn>
        </q-card-section>

        <q-table
          :rows="rows"
          :columns="columns"
          row-key="id"
          :loading="loading"
          flat
          class="luxury-table"
          binary-state-sort
        >
          <template #loading>
            <q-inner-loading showing color="primary"><q-spinner-tail color="primary" size="3em" /></q-inner-loading>
          </template>

          <template #body-cell-severidad="props">
            <q-td :props="props">
              <q-chip :color="severidadColor(props.row.severidad)" text-color="white" icon="priority_high" class="text-weight-bold shadow-1">
                {{ props.row.severidad }}
              </q-chip>
            </q-td>
          </template>

          <template #body-cell-mensaje="props">
            <q-td :props="props">
              <div class="text-weight-bold text-blue-grey-9">{{ props.row.mensaje }}</div>
              <div class="text-caption text-grey-6 flex items-center q-mt-xs">
                <q-icon name="event" class="q-mr-xs" /> Emitida: {{ props.row.creado_en }}
              </div>
            </q-td>
          </template>

          <template #body-cell-accion="props">
            <q-td :props="props" class="text-center q-gutter-xs">
              <q-btn
                v-if="!props.row.resuelta"
                unelevated
                rounded
                color="positive"
                label="Resolver"
                icon="done_all"
                @click="resolver(props.row)"
                class="hover-scale shadow-2"
              />
              <q-btn
                v-if="isAdmin"
                flat
                round
                color="negative"
                icon="delete"
                @click="confirmDelete(props.row)"
                class="hover-scale"
              >
                <q-tooltip>Eliminar alerta definitivamente</q-tooltip>
              </q-btn>
              <q-badge v-if="props.row.resuelta" color="grey-4" text-color="grey-7" label="Cerrada" class="q-pa-sm" />
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>
  </q-page>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue'
import { api } from 'src/boot/axios'
import { Notify, Dialog } from 'quasar'
import { useAuthStore } from 'src/stores/auth-store'

const rows = ref([])
const loading = ref(false)
const auth = useAuthStore()
const isAdmin = computed(() => auth.user?.role?.nombre === 'Administrador')

const filtroTipo = ref(null)
const filtroSeveridad = ref(null)
const filtroResuelta = ref(0) // Por defecto solo pendientes

const columns = [
  { name: 'tipo', label: 'Origen', field: 'tipo', align: 'left', sortable: true },
  { name: 'severidad', label: 'Impacto', field: 'severidad', align: 'left', sortable: true },
  { name: 'mensaje', label: 'Descripción de la Incidencia', field: 'mensaje', align: 'left' },
  { name: 'accion', label: 'Gestión', field: 'accion', align: 'center' }
]

const severidadColor = (s) => ({ 'Alta': 'negative', 'Media': 'orange-9', 'Baja': 'info' }[s] || 'grey')

const fetchRows = async () => {
  loading.value = true
  try {
    const params = {}
    if (filtroTipo.value) params.tipo = filtroTipo.value
    if (filtroSeveridad.value) params.severidad = filtroSeveridad.value
    if (filtroResuelta.value !== null) params.resuelta = filtroResuelta.value
    const { data } = await api.get('/alertas', { params })
    rows.value = data.data || data
  } finally { loading.value = false }
}

const resolver = async (row) => {
  try {
    await api.patch(`/alertas/${row.id}`, { resuelta: true })
    Notify.create({ type: 'positive', message: 'La incidencia ha sido marcada como resuelta', icon: 'verified' })
    fetchRows()
  } catch (e) { Notify.create({ type: 'negative', message: 'Error al procesar la acción' }) }
}

const confirmDelete = (row) => {
  Dialog.create({
    title: '<span class="text-negative text-weight-bold">ELIMINAR ALERTA</span>',
    message: '¿Estás seguro de borrar permanentemente esta notificación del historial?',
    html: true, cancel: true, ok: { color: 'negative', label: 'ELIMINAR' }
  }).onOk(async () => {
    try {
      await api.delete(`/alertas/${row.id}`) // Asegurarse de que el backend tenga esta ruta
      Notify.create({ message: 'Alerta eliminada', color: 'info' })
      fetchRows()
    } catch (e) {
      Notify.create({ type: 'negative', message: 'No se pudo eliminar la alerta' })
    }
  })
}

onMounted(fetchRows)
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner {
  height: 400px;
  background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
  background-attachment: fixed; background-position: center; background-size: cover;
  position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden;
  .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.95), rgba(13, 71, 161, 0.4)); }
  .hero-content { position: relative; z-index: 2; max-width: 900px; margin-top: -40px; }
}
.content-wrapper { margin-top: -80px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); border-radius: 28px; border: 1px solid rgba(255, 255, 255, 0.3); }
.luxury-table {
  ::v-deep(.q-table__th) { font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 1.5px; color: #1a237e; background: #f8fafc; padding: 16px; }
  ::v-deep(.q-tr:hover) { background: #f0f7ff !important; }
}
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.hover-scale:hover { transform: scale(1.05); transition: all 0.2s ease; }
.text-shadow { text-shadow: 2px 4px 10px rgba(0,0,0,0.5); }
.luxury-input { ::v-deep(.q-field__inner) { border-radius: 16px; } }
</style>
