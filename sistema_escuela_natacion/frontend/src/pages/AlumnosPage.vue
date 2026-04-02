<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            GESTIÓN DE ALUMNOS
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Administración de Nadadores y Expedientes</div>
          </div>
        </transition>
        <div class="q-mt-xl row q-gutter-md">
          <q-btn unelevated rounded color="white" text-color="primary" label="Registrar Nuevo Alumno" icon="person_add" class="hover-scale shadow-8 text-weight-bold btn-action-hero" @click="openDialog()" />
          <q-btn outline rounded color="white" label="Descargar Listado" icon="download" class="hover-scale btn-action-hero" @click="downloadList()" :loading="downloading" />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <!-- Tabla Principal -->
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

          <template #body-cell-nombres="props">
            <q-td :props="props">
              <div class="row items-center no-wrap">
                <q-avatar size="36px" color="blue-1" text-color="primary" class="q-mr-sm shadow-1">
                  {{ props.row.nombres ? props.row.nombres.charAt(0) : 'A' }}
                </q-avatar>
                <div>
                  <div class="text-weight-bolder text-primary">{{ props.row.nombres }} {{ props.row.apellidos }}</div>
                  <div class="text-caption text-grey-6">ID: #{{ props.row.id }}</div>
                </div>
              </div>
            </q-td>
          </template>

          <template #body-cell-nivel="props">
            <q-td :props="props">
              <q-badge :color="nivelColor(props.row.nivel)" rounded class="q-px-md q-py-xs text-weight-bold">
                {{ props.row.nivel }}
              </q-badge>
            </q-td>
          </template>

          <template #body-cell-accion="props">
            <q-td :props="props" class="q-gutter-xs text-center">
              <q-btn flat round color="info" icon="visibility" size="sm" @click="verDetalle(props.row)" />
              <!-- Botones siempre visibles -->
              <q-btn flat round color="primary" icon="edit" size="sm" @click="openDialog(props.row)" />
              <q-btn flat round color="negative" icon="delete" size="sm" @click="confirmDelete(props.row)" />
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>

    <!-- Modal Registro Completo -->
    <q-dialog v-model="dialog" persistent transition-show="scale" transition-hide="scale">
      <q-card style="min-width: 650px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold">
            <q-icon :name="form.id ? 'edit_note' : 'person_add'" class="q-mr-sm" size="md" />
            {{ form.id ? 'Actualizar Expediente' : 'Nueva Ficha de Alumno' }}
          </div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section class="q-pa-xl scroll" style="max-height: 70vh">
          <div class="row q-col-gutter-lg">
            <div class="col-12 col-sm-6">
              <q-input v-model="form.nombres" label="Nombres" outlined stack-label :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.apellidos" label="Apellidos" outlined stack-label :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.documento_identidad" label="Documento" outlined stack-label />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model.number="form.edad" label="Edad" type="number" outlined stack-label />
            </div>
            <div class="col-12 col-sm-6">
              <q-select v-model="form.nivel" :options="['Inicial', 'Intermedio', 'Avanzado']" label="Nivel" outlined stack-label />
            </div>
            <div class="col-12 col-sm-6">
              <q-select v-model="form.sexo" :options="['Masculino', 'Femenino', 'Otro']" label="Género" outlined stack-label />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.telefono" label="Teléfono" outlined stack-label mask="####-####" />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.email" label="Email" outlined stack-label />
            </div>
            <div class="col-12">
              <q-input v-model="form.direccion" label="Dirección" outlined stack-label />
            </div>
            <div class="col-12">
              <q-input v-model="form.nombre_padre" label="Padre/Tutor" outlined stack-label />
            </div>
            <div class="col-12">
              <q-input v-model="form.observaciones" label="Observaciones" type="textarea" outlined stack-label />
            </div>
            <div class="col-12">
              <q-toggle v-model="form.activo" label="Alumno en activo" color="positive" />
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
import { computed, onMounted, ref } from 'vue'
import { api } from 'src/boot/axios'
import { Notify, Dialog } from 'quasar'
import { useRouter } from 'vue-router'

const rows = ref([])
const loading = ref(false)
const saving = ref(false)
const downloading = ref(false)
const dialog = ref(false)
const router = useRouter()

const pagination = ref({ page: 1, rowsPerPage: 15, rowsNumber: 0, sortBy: 'id', descending: true })
const form = ref({ id: null, nombres: '', apellidos: '', documento_identidad: '', edad: null, nivel: 'Inicial', sexo: 'Masculino', telefono: '', email: '', direccion: '', nombre_padre: '', observaciones: '', activo: true })

const columns = [
  { name: 'nombres', label: 'Alumno / Estudiante', field: 'nombres', align: 'left', sortable: true },
  { name: 'documento_identidad', label: 'Documento', field: 'documento_identidad', align: 'left' },
  { name: 'nivel', label: 'Nivel Actual', field: 'nivel', align: 'left', sortable: true },
  { name: 'telefono', label: 'Contacto', field: 'telefono', align: 'left' },
  { name: 'accion', label: 'Acciones', field: 'accion', align: 'center' }
]

const nivelColor = (nivel) => ({ 'Inicial': 'info', 'Intermedio': 'warning', 'Avanzado': 'positive' }[nivel] || 'grey')

const fetchRows = async () => {
  loading.value = true
  try {
    const { data } = await api.get('/alumnos')
    rows.value = data.data || data
    pagination.value.rowsNumber = rows.value.length
  } finally { loading.value = false }
}

const downloadList = async () => {
  downloading.value = true
  try {
    const response = await api.get('/reportes/alumnos.xlsx', { responseType: 'blob' })
    const url = window.URL.createObjectURL(new Blob([response.data]))
    const link = document.createElement('a'); link.href = url; link.setAttribute('download', 'alumnos.xlsx');
    document.body.appendChild(link); link.click(); link.remove();
  } finally { downloading.value = false }
}

const openDialog = (row = null) => {
  if (row) form.value = { ...row }
  else form.value = { id: null, nombres: '', apellidos: '', documento_identidad: '', edad: null, nivel: 'Inicial', sexo: 'Masculino', telefono: '', email: '', direccion: '', nombre_padre: '', observaciones: '', activo: true }
  dialog.value = true
}

const save = async () => {
  saving.value = true
  try {
    if (form.value.id) await api.put(`/alumnos/${form.value.id}`, form.value)
    else await api.post('/alumnos', form.value)
    Notify.create({ type: 'positive', message: 'Alumno guardado' })
    dialog.value = false; await fetchRows()
  } finally { saving.value = false }
}

const confirmDelete = (row) => {
  Dialog.create({ title: 'ELIMINAR', message: `¿Borrar a ${row.nombres}?`, cancel: true, ok: { color: 'negative' } })
    .onOk(async () => { await api.delete(`/alumnos/${row.id}`); fetchRows() })
}

const onRequest = (props) => { pagination.value = { ...pagination.value, ...props.pagination }; fetchRows() }
const verDetalle = (row) => router.push({ name: 'alumno-detalle', params: { id: row.id } })

onMounted(fetchRows)
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner { height: 300px; background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden; .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.9), rgba(13, 71, 161, 0.4)); } .hero-content { position: relative; z-index: 2; } }
.content-wrapper { margin-top: -40px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); border-radius: 28px; }
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.luxury-table { ::v-deep(.q-table__th) { font-weight: 800; color: #1a237e; background: #f8fafc; } }
</style>
