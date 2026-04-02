<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner Estándar -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            HISTORIAL DE RECIBOS
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Consulta y Gestión de Comprobantes de Pago</div>
          </div>
        </transition>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <!-- Filtros Glassmorphism -->
      <q-card class="glass-card q-mb-xl shadow-20 border-left-primary">
        <q-card-section class="q-pa-lg">
          <div class="row q-col-gutter-md">
            <div class="col-12 col-md-3">
              <q-select v-model="filtroEstado" :options="estados" label="Estado del Recibo" outlined stack-label clearable class="luxury-input" />
            </div>
            <div class="col-12 col-md-3">
              <q-input v-model="filtroDesde" label="Fecha Desde" type="date" outlined stack-label class="luxury-input" />
            </div>
            <div class="col-12 col-md-3">
              <q-input v-model="filtroHasta" label="Fecha Hasta" type="date" outlined stack-label class="luxury-input" />
            </div>
            <div class="col-12 col-md-3 flex items-center">
              <q-btn unelevated rounded color="primary" label="Filtrar Recibos" icon="filter_alt" @click="applyFilter()" class="full-width q-py-md shadow-2" />
            </div>
            <div class="col-12">
              <q-select v-model="filtroAlumno" :options="alumnos" option-label="label" option-value="id" emit-value map-options label="Buscar por Alumno" outlined stack-label clearable use-input @filter="filterAlumnos" :loading="loadingAlumnos" class="luxury-input" />
            </div>
          </div>
        </q-card-section>
      </q-card>

      <!-- Tabla de Recibos Luxury -->
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-table
          :rows="rows"
          :columns="columns"
          row-key="id"
          :loading="loading"
          flat
          class="luxury-table"
          :pagination="pagination"
          @request="onRequest"
          binary-state-sort
        >
          <template #loading>
            <q-inner-loading showing color="primary"><q-spinner-tail color="primary" size="3em" /></q-inner-loading>
          </template>

          <template #body-cell-numero_recibo="props">
            <q-td :props="props">
              <q-badge color="indigo-1" text-color="indigo-9" class="text-weight-bold q-px-md q-py-xs shadow-1">
                {{ props.row.numero_recibo }}
              </q-badge>
            </q-td>
          </template>

          <template #body-cell-monto_pagado="props">
            <q-td :props="props">
              <div class="text-weight-bolder text-positive text-h6">${{ formatMoney(props.row.monto_pagado) }}</div>
            </q-td>
          </template>

          <template #body-cell-estado_pago="props">
            <q-td :props="props">
              <q-badge :color="estadoColor(props.row.estado_pago)" rounded class="q-px-md q-py-xs text-weight-bold">
                {{ props.row.estado_pago }}
              </q-badge>
            </q-td>
          </template>

          <template #body-cell-accion="props">
            <q-td :props="props" class="text-center q-gutter-xs">
              <q-btn flat round color="primary" icon="picture_as_pdf" @click="openRecibo(props.row)"><q-tooltip>Descargar PDF</q-tooltip></q-btn>
              <q-btn v-if="isAdmin" flat round color="orange-9" icon="edit" @click="editPago(props.row)"><q-tooltip>Editar Pago</q-tooltip></q-btn>
              <q-btn v-if="isAdmin" flat round color="negative" icon="delete" @click="confirmDelete(props.row)"><q-tooltip>Eliminar Pago</q-tooltip></q-btn>
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>

    <!-- Diálogo de Edición de Pago -->
    <q-dialog v-model="editDialog" persistent transition-show="scale" transition-hide="scale">
      <q-card style="min-width: 500px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold"><q-icon name="edit" class="q-mr-sm" size="md" />Editar Información de Pago</div>
          <q-space /><q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>
        <q-card-section class="q-pa-xl">
          <div class="row q-col-gutter-lg">
            <div class="col-12 col-sm-6"><q-input v-model.number="form.monto_total" label="Monto Total ($)" type="number" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-6"><q-input v-model.number="form.monto_pagado" label="Monto Pagado ($)" type="number" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-6"><q-input v-model="form.fecha_pago" label="Fecha Emisión" type="date" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-6"><q-select v-model="form.metodo_pago" :options="['Efectivo', 'Tarjeta', 'Transferencia']" label="Método" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-12"><q-select v-model="form.estado_pago" :options="['Completado', 'Pendiente', 'Parcial']" label="Estado" outlined stack-label class="luxury-input" /></div>
          </div>
        </q-card-section>
        <q-card-actions align="right" class="q-pa-xl bg-grey-1">
          <q-btn flat label="Cancelar" color="grey-7" v-close-popup />
          <q-btn unelevated rounded color="primary" label="Actualizar Pago" icon="check_circle" @click="saveUpdate" :loading="saving" class="q-px-xl shadow-8 text-weight-bold" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue'
import { api } from 'src/boot/axios'
import { Notify, Dialog } from 'quasar'
import { useAuthStore } from 'src/stores/auth-store'

const rows = ref([])
const loading = ref(false)
const saving = ref(false)
const editDialog = ref(false)
const pagination = ref({ page: 1, rowsPerPage: 15, rowsNumber: 0, sortBy: 'fecha_pago', descending: true })

const auth = useAuthStore()

// Validación de Administrador mejorada
const isAdmin = computed(() => {
  const roleName = (auth.user?.role?.nombre || '').toLowerCase()
  const tenantId = parseInt(auth.user?.tenant_id)
  return roleName.includes('admin') || tenantId === 1 || tenantId === 3
})

const form = ref({ id: null, monto_total: 0, monto_pagado: 0, metodo_pago: '', estado_pago: '', fecha_pago: null })
const estados = ['Completado', 'Pendiente', 'Parcial']
const alumnos = ref([])
const loadingAlumnos = ref(false)
const filtroEstado = ref('')
const filtroDesde = ref('')
const filtroHasta = ref('')
const filtroAlumno = ref(null)

const columns = [
  { name: 'numero_recibo', label: 'No. Recibo', field: 'numero_recibo', align: 'left', sortable: true },
  { name: 'fecha_pago', label: 'Fecha Emisión', field: 'fecha_pago', align: 'left', sortable: true },
  { name: 'monto_pagado', label: 'Monto Cobrado', field: 'monto_pagado', align: 'right', sortable: true },
  { name: 'estado_pago', label: 'Estado', field: 'estado_pago', align: 'center', sortable: true },
  { name: 'accion', label: 'Acciones', field: 'accion', align: 'center' }
]

const formatMoney = (v) => new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2 }).format(v || 0)
const estadoColor = (e) => ({ 'Completado': 'positive', 'Pendiente': 'warning', 'Parcial': 'orange' }[e] || 'grey')

const fetchRows = async () => {
  loading.value = true
  try {
    const params = { page: pagination.value.page, per_page: pagination.value.rowsPerPage, sort_by: pagination.value.sortBy, sort_dir: pagination.value.descending ? 'desc' : 'asc' }
    if (filtroEstado.value) params.estado_pago = filtroEstado.value
    if (filtroDesde.value) params.fecha_desde = filtroDesde.value
    if (filtroHasta.value) params.fecha_hasta = filtroHasta.value
    if (filtroAlumno.value) params.alumno_id = filtroAlumno.value
    const { data } = await api.get('/pagos', { params })
    rows.value = data.data || []
    pagination.value.rowsNumber = data.total
  } finally { loading.value = false }
}

const loadAlumnos = async (term = '') => {
  loadingAlumnos.value = true
  try {
    const { data } = await api.get('/alumnos', { params: { per_page: 20, search: term } })
    alumnos.value = (data.data || []).map(x => ({ ...x, label: `${x.nombres} ${x.apellidos}` }))
  } finally { loadingAlumnos.value = false }
}

const editPago = (row) => {
  // Formatear fecha para el input date (YYYY-MM-DD)
  const fecha = row.fecha_pago ? row.fecha_pago.split(' ')[0] : null
  form.value = { ...row, fecha_pago: fecha }
  editDialog.value = true
}

const saveUpdate = async () => {
  saving.value = true
  try {
    await api.put(`/pagos/${form.value.id}`, form.value)
    Notify.create({ type: 'positive', message: 'Pago actualizado correctamente' })
    editDialog.value = false
    await fetchRows()
  } finally { saving.value = false }
}

const confirmDelete = (row) => {
  Dialog.create({
    title: '<span class="text-negative text-weight-bold">ELIMINAR PAGO</span>',
    message: `¿Borrar permanentemente el recibo ${row.numero_recibo}?`,
    html: true, cancel: true, ok: { color: 'negative', label: 'BORRAR' }
  }).onOk(async () => {
    try {
      await api.delete(`/pagos/${row.id}`)
      Notify.create({ message: 'Registro eliminado', color: 'info' })
      fetchRows()
    } catch (e) { Notify.create({ type: 'negative', message: 'Error al eliminar' }) }
  })
}

const openRecibo = async (row) => {
  try {
    const { data } = await api.get(`/pagos/${row.id}/recibo.pdf`, { responseType: 'blob' })
    const url = URL.createObjectURL(new Blob([data], { type: 'application/pdf' }))
    window.open(url, '_blank')
  } catch (e) { Notify.create({ type: 'negative', message: 'Error al generar comprobante' }) }
}

const applyFilter = () => { pagination.value.page = 1; fetchRows() }
const onRequest = (props) => { pagination.value = { ...pagination.value, ...props.pagination }; fetchRows() }
const filterAlumnos = (val, update) => { update(() => { loadAlumnos(val) }) }

onMounted(async () => { await loadAlumnos(); await fetchRows() })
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
.border-left-primary { border-left: 8px solid #1a237e; }
.luxury-table {
  ::v-deep(.q-table__th) { font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 1.5px; color: #1a237e; background: #f8fafc; padding: 16px; }
  ::v-deep(.q-tr:hover) { background: #f0f7ff !important; }
}
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.hover-scale:hover { transform: scale(1.05); transition: all 0.2s ease; }
.text-shadow { text-shadow: 2px 4px 10px rgba(0,0,0,0.5); }
.luxury-input { ::v-deep(.q-field__inner) { border-radius: 16px; } }
</style>
