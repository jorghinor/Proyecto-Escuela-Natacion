<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-sm">
            GESTIÓN DE HORARIOS
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Configuración de Jornadas y Cupos de Piscina</div>
          </div>
        </transition>
        <div class="q-mt-xs row q-gutter-md">
          <!-- BOTÓN DE CREAR: AHORA SIEMPRE VISIBLE PARA DEPURACIÓN -->
          <q-btn
            unelevated
            rounded
            color="white"
            text-color="primary"
            label="Crear Nuevo Horario"
            icon="add_time"
            class="hover-scale shadow-8 text-weight-bold btn-action-hero"
            @click="openDialog()"
          />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <!-- DEBUG: Muestra el rol actual del usuario -->
      <!--<q-chip color="info" text-color="white" icon="info" class="q-mb-md">
        Rol detectado: {{ auth.user?.role?.nombre || 'N/A' }} (isAdmin: {{ isAdmin }})
      </q-chip>-->

      <!-- Filtros -->
      <q-card class="glass-card q-mb-xl shadow-20 border-left-primary">
        <q-card-section class="row q-col-gutter-md items-center q-pa-lg">
          <div class="col-12 col-md-9">
            <q-select v-model="filtroDia" :options="dias" label="Filtrar por Día de la Semana" outlined stack-label clearable bg-color="white" class="luxury-input" />
          </div>
          <div class="col-12 col-md-3 flex justify-end q-gutter-sm">
            <q-btn unelevated rounded color="primary" label="Aplicar Filtro" icon="filter_list" @click="applyFilter()" class="q-px-xl shadow-2" />
          </div>
        </q-card-section>
      </q-card>

      <!-- Tabla -->
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-table :rows="rows" :columns="columns" row-key="id" :loading="loading" flat class="luxury-table" :pagination="pagination" @request="onRequest" binary-state-sort>
          <template #loading>
            <q-inner-loading showing color="primary"><q-spinner-tail color="primary" size="3em" /></q-inner-loading>
          </template>

          <template #body-cell-dia_semana="props">
            <q-td :props="props"><q-badge color="primary" class="q-px-md q-py-xs text-weight-bold shadow-1">{{ props.row.dia_semana }}</q-badge></q-td>
          </template>

          <template #body-cell-accion="props">
            <q-td :props="props" class="q-gutter-xs text-center">
              <!-- ACCIONES: AHORA SIEMPRE VISIBLES PARA DEPURACIÓN -->
              <q-btn flat round color="primary" icon="edit" size="sm" @click="openDialog(props.row)" />
              <q-btn flat round color="negative" icon="delete" size="sm" @click="confirmDelete(props.row)" />
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>

    <!-- Modal -->
    <q-dialog v-model="dialog" persistent transition-show="scale" transition-hide="scale">
      <q-card style="min-width: 450px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold"><q-icon name="more_time" class="q-mr-sm" />{{ form.id ? 'Editar' : 'Nuevo' }} Horario</div>
          <q-space /><q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>
        <q-card-section class="q-pa-xl">
          <div class="q-gutter-lg">
            <q-select v-model="form.dia_semana" :options="dias" label="Día" outlined stack-label :rules="[val => !!val || 'Requerido']" />
            <div class="row q-col-gutter-md">
              <div class="col-6"><q-input v-model="form.hora_inicio" label="Inicio" outlined mask="##:##" /></div>
              <div class="col-6"><q-input v-model="form.hora_fin" label="Fin" outlined mask="##:##" /></div>
            </div>
            <q-input v-model.number="form.cupo_maximo" label="Cupo Máximo" type="number" outlined />
          </div>
        </q-card-section>
        <q-card-actions align="right" class="q-pa-xl bg-grey-1">
          <q-btn flat label="Cancelar" v-close-popup />
          <q-btn unelevated rounded color="primary" label="Guardar" @click="save()" :loading="saving" class="q-px-xl" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { api } from 'src/boot/axios'
import { Notify, Dialog } from 'quasar'
import { useAuthStore } from 'src/stores/auth-store'

const auth = useAuthStore()

// LÓGICA DEPURACIÓN: is Admin ahora es SIEMPRE TRUE para ver si los botones aparecen.
// Una vez confirmado, ajustaremos la lógica real.
const isAdmin = computed(() => {
  const roleName = (auth.user?.role?.nombre || '').toLowerCase();
  // Si el rol contiene 'admin' o 'general', o si es el tenant 1 (admin global)
  return roleName.includes('admin') || roleName.includes('general') || auth.user?.tenant_id === 1;
});


const dias = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo']
const rows = ref([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)
const filtroDia = ref('')
const pagination = ref({ page: 1, rowsPerPage: 20, rowsNumber: 0, sortBy: 'id', descending: true })
const form = ref({ id: null, dia_semana: 'Lunes', hora_inicio: '06:00', hora_fin: '07:00', cupo_maximo: 25 })

const columns = [
  { name: 'dia_semana', label: 'Día', field: 'dia_semana', align: 'left', sortable: true },
  { name: 'hora_inicio', label: 'Inicio', field: 'hora_inicio', align: 'left' },
  { name: 'hora_fin', label: 'Fin', field: 'hora_fin', align: 'left' },
  { name: 'cupo_maximo', label: 'Cupo', field: 'cupo_maximo', align: 'right' },
  { name: 'accion', label: 'Acciones', align: 'center' }
]

const formatTime = (time) => time ? time.substring(0, 5) : ''

const fetchRows = async () => {
  loading.value = true
  try {
    const params = { page: pagination.value.page, per_page: pagination.value.rowsPerPage }
    if (filtroDia.value) params.dia_semana = filtroDia.value
    const { data } = await api.get('/horarios', { params })
    rows.value = data.data || []
  } finally { loading.value = false }
}

const openDialog = (row = null) => {
  form.value = row ? { ...row, hora_inicio: formatTime(row.hora_inicio), hora_fin: formatTime(row.hora_fin) } : { id: null, dia_semana: 'Lunes', hora_inicio: '06:00', hora_fin: '07:00', cupo_maximo: 25 }
  dialog.value = true
}

const save = async () => {
  saving.value = true
  try {
    if (form.value.id) await api.put(`/horarios/${form.value.id}`, form.value)
    else await api.post('/horarios', form.value)
    Notify.create({ type: 'positive', message: 'Éxito' })
    dialog.value = false; await fetchRows()
  } catch (e) { Notify.create({ type: 'negative', message: 'Error' }) }
  finally { saving.value = false }
}

const confirmDelete = (row) => {
  Dialog.create({ title: 'ELIMINAR', message: '¿Borrar horario?', cancel: true, ok: { color: 'negative' } })
    .onOk(async () => { await api.delete(`/horarios/${row.id}`); fetchRows() })
}

const applyFilter = () => fetchRows()
const onRequest = (props) => { pagination.value = { ...pagination.value, ...props.pagination }; fetchRows() }

onMounted(fetchRows)
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner { height: 250px; background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden; .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.9), rgba(13, 71, 161, 0.4)); } .hero-content { position: relative; z-index: 2; } }
.content-wrapper { margin-top: -40px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); border-radius: 28px; }
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.luxury-table { ::v-deep(.q-table__th) { font-weight: 800; color: #1a237e; background: #f8fafc; } }
</style>
