<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner Estándar -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            GESTIÓN DE INSCRIPCIONES
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Administración de Módulos y Horarios de Natación</div>
          </div>
        </transition>
        <div class="q-mt-xl row q-gutter-md">
          <q-btn
            unelevated
            rounded
            color="white"
            text-color="primary"
            label="Nueva Inscripción"
            icon="add_circle"
            class="hover-scale shadow-8 text-weight-bold btn-action-hero"
            @click="openDialog()"
          />
          <q-btn
            outline
            rounded
            color="white"
            label="Ver Calendario Global"
            icon="calendar_month"
            class="hover-scale btn-action-hero"
            @click="openCalendar()"
          />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <!-- Filtros con Estilo Glassmorphism -->
      <q-card class="glass-card q-mb-xl shadow-20 border-left-primary">
        <q-card-section class="q-pa-lg">
          <div class="row q-col-gutter-md">
            <div class="col-12 col-md-4">
              <q-select v-model="filtroEstado" :options="estados" label="Estado" outlined stack-label clearable class="luxury-input" />
            </div>
            <div class="col-12 col-md-4">
              <q-select v-model="filtroAlumno" :options="alumnos" option-label="label" option-value="id" emit-value map-options label="Alumno" outlined stack-label clearable use-input input-debounce="300" @filter="filterAlumnos" :loading="loadingAlumnos" class="luxury-input" />
            </div>
            <div class="col-12 col-md-4">
              <q-input v-model="filtroFecha" label="Fecha inicio (YYYY-MM-DD)" outlined stack-label clearable class="luxury-input">
                <template #append>
                  <q-icon name="event" class="cursor-pointer">
                    <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                      <q-date v-model="filtroFecha" mask="YYYY-MM-DD" />
                    </q-popup-proxy>
                  </q-icon>
                </template>
              </q-input>
            </div>
            <div class="col-12 flex justify-end q-gutter-sm">
              <q-btn unelevated rounded color="primary" label="Aplicar Filtros" icon="filter_alt" @click="applyFilter()" class="q-px-xl shadow-2" />
              <q-btn flat rounded color="grey-7" icon="refresh" @click="limpiarFiltros()" />
            </div>
          </div>
        </q-card-section>
      </q-card>

      <!-- Tabla Principal -->
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-table :rows="rows" :columns="columns" row-key="id" :loading="loading" flat class="luxury-table" :pagination="pagination" @request="onRequest" binary-state-sort>
          <template #loading>
            <q-inner-loading showing color="primary">
              <q-spinner-tail color="primary" size="3em" />
            </q-inner-loading>
          </template>
          <template #body-cell-alumno="props">
            <q-td :props="props">
              <div class="row items-center no-wrap">
                <q-avatar size="36px" color="blue-1" text-color="primary" class="q-mr-sm shadow-1">{{ props.row.alumno?.nombres ? props.row.alumno.nombres.charAt(0) : 'A' }}</q-avatar>
                <div>
                  <div class="text-weight-bolder text-primary">{{ props.row.alumno?.nombres }} {{ props.row.alumno?.apellidos }}</div>
                  <div class="text-caption text-grey-6">ID: #{{ props.row.alumno?.id }}</div>
                </div>
              </div>
            </q-td>
          </template>
          <template #body-cell-modulo="props">
            <q-td :props="props">
              <q-badge color="indigo-7" text-color="white" class="q-px-md q-py-xs text-weight-bold shadow-1">{{ props.row.modulo?.nombre }}</q-badge>
            </q-td>
          </template>
          <template #body-cell-estado="props">
            <q-td :props="props">
              <q-badge :color="estadoColor(props.row.estado)" rounded class="q-px-md q-py-xs text-weight-bold">{{ props.row.estado }}</q-badge>
            </q-td>
          </template>
          <template #body-cell-accion="props">
            <q-td :props="props" class="q-gutter-xs">
              <q-btn flat round color="primary" icon="edit" size="sm" @click="openDialog(props.row)" class="hover-scale" />
              <q-btn flat round color="negative" icon="cancel" size="sm" @click="cancelar(props.row)" class="hover-scale" />
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>

    <!-- Modal de Calendario Global (Nueva Funcionalidad) -->
    <q-dialog v-model="calendarDialog" transition-show="slide-up" transition-hide="slide-down">
      <q-card style="width: 900px; max-width: 95vw; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold">
            <q-icon name="event_note" class="q-mr-sm" size="md" />
            Agenda Global de Clases
          </div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section class="q-pa-lg scroll" style="max-height: 70vh">
          <div v-if="loadingCalendar" class="flex flex-center q-pa-xl">
            <q-spinner-dots color="primary" size="4em" />
          </div>
          <div v-else-if="clasesGlobales.length === 0" class="text-center q-pa-xl text-grey-6">
            <q-icon name="event_busy" size="4em" />
            <div class="text-h6">No hay clases programadas para esta semana</div>
          </div>
          <q-list v-else padding bordered class="rounded-borders">
            <q-item v-for="clase in clasesGlobales" :key="clase.id" class="q-mb-sm">
              <q-item-section side top>
                <div class="text-weight-bold text-primary">{{ clase.fecha_clase }}</div>
                <div class="text-caption">{{ clase.inscripcion?.horario?.hora_inicio }}</div>
              </q-item-section>
              <q-item-section>
                <q-item-label class="text-weight-bold">{{ clase.inscripcion?.alumno?.nombres }} {{ clase.inscripcion?.alumno?.apellidos }}</q-item-label>
                <q-item-label caption>{{ clase.inscripcion?.modulo?.nombre }} - {{ clase.inscripcion?.horario?.dia_semana }}</q-item-label>
              </q-item-section>
              <q-item-section side>
                <q-badge :color="clase.estado === 'Programada' ? 'info' : 'positive'">{{ clase.estado }}</q-badge>
              </q-item-section>
            </q-item>
          </q-list>
        </q-card-section>
      </q-card>
    </q-dialog>

    <!-- Modal de Registro de Inscripción -->
    <q-dialog v-model="dialog" persistent transition-show="scale" transition-hide="scale">
      <q-card style="min-width: 650px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold">
            <q-icon :name="form.id ? 'edit_note' : 'add_circle'" class="q-mr-sm" size="md" />
            {{ form.id ? 'Actualizar Inscripción' : 'Nueva Inscripción' }}
          </div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>
        <q-card-section class="q-pa-xl scroll" style="max-height: 70vh">
          <div class="row q-col-gutter-lg">
            <div class="col-12 col-sm-6">
              <q-select v-model="form.alumno_id" :options="alumnos" option-label="label" option-value="id" emit-value map-options label="Alumno" outlined stack-label use-input input-debounce="300" @filter="filterAlumnos" :loading="loadingAlumnos" class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-select v-model="form.modulo_id" :options="modulos" option-label="nombre" option-value="id" emit-value map-options label="Modulo" outlined stack-label @filter="filterModulos" :loading="loadingModulos" class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-select v-model="form.horario_id" :options="horarios" option-label="label" option-value="id" emit-value map-options label="Horario" outlined stack-label @filter="filterHorarios" :loading="loadingHorarios" class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-select v-model="form.profesor_id" :options="profesores" option-label="label" option-value="id" emit-value map-options label="Profesor" outlined stack-label clearable @filter="filterProfesores" :loading="loadingProfesores" class="luxury-input" />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.fecha_inicio" label="Fecha inicio (YYYY-MM-DD)" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']">
                <template #append>
                  <q-icon name="event" class="cursor-pointer">
                    <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                      <q-date v-model="form.fecha_inicio" mask="YYYY-MM-DD" />
                    </q-popup-proxy>
                  </q-icon>
                </template>
              </q-input>
            </div>
            <div class="col-12 col-sm-6">
              <q-select v-model="form.estado" :options="estados" label="Estado" outlined stack-label class="luxury-input" />
            </div>
            <div class="col-12">
              <q-input v-model="form.observacion" label="Observación" type="textarea" outlined stack-label class="luxury-input" />
            </div>
          </div>
        </q-card-section>
        <q-card-actions align="right" class="q-pa-xl bg-grey-1">
          <q-btn flat label="Cancelar" color="grey-7" v-close-popup />
          <q-btn unelevated rounded color="primary" label="Guardar" icon="check_circle" @click="save()" :loading="saving" class="q-px-xl shadow-8 text-weight-bold" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { api } from 'src/boot/axios'
import { Notify, Dialog } from 'quasar'

const rows = ref([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)
const calendarDialog = ref(false)
const loadingCalendar = ref(false)
const clasesGlobales = ref([])
const alumnos = ref([])
const modulos = ref([])
const horarios = ref([])
const profesores = ref([])
const loadingAlumnos = ref(false)
const loadingModulos = ref(false)
const loadingHorarios = ref(false)
const loadingProfesores = ref(false)
const estados = ['Activo', 'Finalizado', 'Cancelado']

const filtroEstado = ref('')
const filtroAlumno = ref(null)
const filtroFecha = ref('')
const pagination = ref({ page: 1, rowsPerPage: 15, rowsNumber: 0, sortBy: 'id', descending: true })

const form = ref({ id: null, alumno_id: null, modulo_id: null, horario_id: null, profesor_id: null, fecha_inicio: '', estado: 'Activo', observacion: '' })

const columns = [
  { name: 'id', label: 'ID', field: 'id', align: 'left', sortable: true },
  { name: 'alumno', label: 'Alumno / Estudiante', field: (r) => `${r.alumno?.nombres || ''} ${r.alumno?.apellidos || ''}`, align: 'left' },
  { name: 'modulo', label: 'Modulo', field: (r) => r.modulo?.nombre, align: 'left' },
  { name: 'fecha_inicio', label: 'Inicio', field: 'fecha_inicio', align: 'left', sortable: true },
  { name: 'estado', label: 'Estado', field: 'estado', align: 'left', sortable: true },
  { name: 'accion', label: 'Acciones', field: 'accion', align: 'center' }
]

const estadoColor = (estado) => ({ 'Activo': 'positive', 'Finalizado': 'info', 'Cancelado': 'negative' }[estado] || 'grey')

const fetchRows = async () => {
  loading.value = true
  try {
    const params = { page: pagination.value.page, per_page: pagination.value.rowsPerPage, sort_by: pagination.value.sortBy, sort_dir: pagination.value.descending ? 'desc' : 'asc' }
    if (filtroEstado.value) params.estado = filtroEstado.value
    if (filtroAlumno.value) params.alumno_id = filtroAlumno.value
    if (filtroFecha.value) params.fecha_inicio = filtroFecha.value
    const { data } = await api.get('/inscripciones', { params })
    rows.value = data.data || []
    pagination.value.rowsNumber = data.total || rows.value.length
  } catch (e) {
    Notify.create({ type: 'negative', message: 'Error al cargar inscripciones' })
  } finally { loading.value = false }
}

const openCalendar = async () => {
  calendarDialog.value = true
  loadingCalendar.value = true
  try {
    const { data } = await api.get('/inscripciones/calendario-global')
    clasesGlobales.value = data
  } catch (e) {
    Notify.create({ type: 'negative', message: 'Error al cargar la agenda' })
  } finally {
    loadingCalendar.value = false
  }
}

const loadOptions = async () => {
  await Promise.all([fetchAlumnos(''), fetchModulos(''), fetchHorarios(''), fetchProfesores('')])
}

const fetchAlumnos = async (term) => {
  loadingAlumnos.value = true
  try {
    const { data } = await api.get('/alumnos', { params: { per_page: 20, search: term } })
    alumnos.value = (data.data || []).map((x) => ({ ...x, label: `${x.nombres} ${x.apellidos}` }))
  } catch (e) { console.error(e) } finally { loadingAlumnos.value = false }
}

const fetchModulos = async (term) => {
  loadingModulos.value = true
  try {
    const { data } = await api.get('/modulos', { params: { per_page: 20, search: term } })
    modulos.value = data.data || []
  } catch (e) { console.error(e) } finally { loadingModulos.value = false }
}

const fetchHorarios = async (term) => {
  loadingHorarios.value = true
  try {
    const { data } = await api.get('/horarios', { params: { per_page: 20, search: term } })
    horarios.value = (data.data || []).map((x) => ({ ...x, label: `${x.dia_semana} ${x.hora_inicio}-${x.hora_fin}` }))
  } catch (e) { console.error(e) } finally { loadingHorarios.value = false }
}

const fetchProfesores = async (term) => {
  loadingProfesores.value = true
  try {
    const { data } = await api.get('/profesores', { params: { per_page: 20, search: term } })
    profesores.value = (data.data || []).map((x) => ({ ...x, label: `${x.nombres} ${x.apellidos}` }))
  } catch (e) { console.error(e) } finally { loadingProfesores.value = false }
}

const openDialog = async (row = null) => {
  await loadOptions()
  if (row) {
    form.value = { id: row.id, alumno_id: row.alumno_id, modulo_id: row.modulo_id, horario_id: row.horario_id, profesor_id: row.profesor_id, fecha_inicio: row.fecha_inicio, estado: row.estado, observacion: row.observacion }
  } else {
    form.value = { id: null, alumno_id: null, modulo_id: null, horario_id: null, profesor_id: null, fecha_inicio: '', estado: 'Activo', observacion: '' }
  }
  dialog.value = true
}

const save = async () => {
  saving.value = true
  try {
    if (form.value.id) await api.put(`/inscripciones/${form.value.id}`, form.value)
    else await api.post('/inscripciones', form.value)
    Notify.create({ type: 'positive', message: 'Inscripción guardada correctamente' })
    dialog.value = false
    await fetchRows()
  } catch (error) {
    console.error('Error al inscribir:', error)
    if (error.response && error.response.status === 422) {
      const errors = error.response.data.errors
      Object.keys(errors).forEach(key => {
        errors[key].forEach(msg => {
          Notify.create({ type: 'negative', message: msg, position: 'top' })
        })
      })
    } else if (error.response && error.response.data.message) {
      Notify.create({ type: 'negative', message: error.response.data.message })
    } else {
      Notify.create({ type: 'negative', message: 'Error interno del servidor al procesar la inscripción' })
    }
  } finally { saving.value = false }
}

const cancelar = (row) => {
  Dialog.create({
    title: '<span class="text-negative text-weight-bolder">CANCELAR INSCRIPCIÓN</span>',
    message: `¿Cancelar inscripción de <b>${row.alumno?.nombres}</b>?`,
    html: true, cancel: true, ok: { color: 'negative', label: 'SÍ, CANCELAR' }
  }).onOk(async () => {
    try {
      await api.delete(`/inscripciones/${row.id}`)
      Notify.create({ message: 'Inscripción cancelada', color: 'negative' })
      fetchRows()
    } catch (e) {
      Notify.create({ type: 'negative', message: 'No se pudo cancelar la inscripción' })
    }
  })
}

const limpiarFiltros = () => {
  filtroEstado.value = ''; filtroAlumno.value = null; filtroFecha.value = '';
  pagination.value.page = 1; fetchRows()
}

onMounted(fetchRows)
const onRequest = (props) => { pagination.value = { ...pagination.value, ...props.pagination }; fetchRows() }
const applyFilter = () => { pagination.value.page = 1; fetchRows() }
const filterAlumnos = (val, update) => { update(() => { fetchAlumnos(val) }) }
const filterModulos = (val, update) => { update(() => { fetchModulos(val) }) }
const filterProfesores = (val, update) => { update(() => { fetchProfesores(val) }) }
const filterHorarios = (val, update) => { update(() => { fetchHorarios(val) }) }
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
.btn-action-hero { min-width: 200px; font-size: 15px; }
</style>
