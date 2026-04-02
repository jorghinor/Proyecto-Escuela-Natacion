<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner Estándar -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            CONTROL DE ASISTENCIA
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Registro Diario y Seguimiento de Clases</div>
          </div>
        </transition>
        <div class="q-mt-xl row q-gutter-md">
          <q-btn
            unelevated
            rounded
            color="white"
            text-color="primary"
            label="Tomar Lista Hoy"
            icon="fact_check"
            class="hover-scale shadow-8 text-weight-bold btn-action-hero"
            @click="openDialog()"
          />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <!-- Filtros Glassmorphism -->
      <q-card class="glass-card q-mb-xl shadow-20 border-left-primary">
        <q-card-section class="q-pa-lg">
          <div class="row q-col-gutter-md items-center">
            <div class="col-12 col-md-8">
              <q-input v-model="filtroFecha" label="Filtrar por Fecha (Opcional)" outlined stack-label class="luxury-input" clearable @clear="fetchRows">
                <template #append>
                  <q-icon name="event" class="cursor-pointer">
                    <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                      <q-date v-model="filtroFecha" mask="YYYY-MM-DD" @update:model-value="fetchRows" />
                    </q-popup-proxy>
                  </q-icon>
                </template>
              </q-input>
            </div>
            <div class="col-12 col-md-4">
              <q-btn unelevated rounded color="primary" label="Actualizar Lista" icon="refresh" @click="fetchRows()" class="full-width q-py-md shadow-2" />
            </div>
          </div>
        </q-card-section>
      </q-card>

      <!-- Tabla Luxury -->
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-table
          :rows="rows"
          :columns="columns"
          row-key="id"
          :loading="loading"
          flat
          class="luxury-table"
          :pagination="{ rowsPerPage: 20 }"
          binary-state-sort
        >
          <template #loading>
            <q-inner-loading showing color="primary">
              <q-spinner-tail color="primary" size="3em" />
            </q-inner-loading>
          </template>

          <template #body-cell-alumno="props">
            <q-td :props="props">
              <div class="text-weight-bold text-primary">
                {{ props.row.inscripcion?.alumno ? (props.row.inscripcion.alumno.nombres + ' ' + props.row.inscripcion.alumno.apellidos) : 'Alumno #' + (props.row.inscripcion?.alumno_id || 'N/A') }}
              </div>
              <div class="text-caption text-grey-6">
                {{ props.row.inscripcion?.modulo?.nombre || 'Módulo #' + (props.row.inscripcion?.modulo_id || 'N/A') }}
              </div>
            </q-td>
          </template>

          <template #body-cell-asistio="props">
            <q-td :props="props" class="text-center">
              <q-badge :color="props.row.asistio ? 'positive' : 'negative'" class="q-pa-xs">
                <q-icon :name="props.row.asistio ? 'check' : 'close'" color="white" />
                {{ props.row.asistio ? 'PRESENTE' : 'AUSENTE' }}
              </q-badge>
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>

    <!-- Modal Registro Asistencia -->
    <q-dialog v-model="dialog" persistent transition-show="scale" transition-hide="scale">
      <q-card style="min-width: 500px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold">
            <q-icon name="how_to_reg" class="q-mr-sm" size="md" />
            Registro de Presencia
          </div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section class="q-pa-xl">
          <div class="row q-col-gutter-lg">
            <div class="col-12">
              <q-select v-model="form.inscripcion_id" :options="inscripciones" option-label="label" option-value="id" emit-value map-options label="Seleccionar Inscripción" outlined stack-label use-input @filter="filterInscripciones" :loading="loadingInscripciones" class="luxury-input" />
            </div>
            <div class="col-12">
              <q-input v-model="form.fecha" label="Fecha de Clase" type="date" outlined stack-label class="luxury-input" />
            </div>
            <div class="col-12 flex flex-center">
              <q-btn-toggle
                v-model="form.asistio"
                spread
                no-caps
                rounded
                unelevated
                toggle-color="primary"
                color="white"
                text-color="grey-7"
                :options="[{label: 'Ausente', value: false, icon: 'close'}, {label: 'Presente', value: true, icon: 'check'}]"
                class="shadow-2 border-primary"
              />
            </div>
            <div class="col-12">
              <q-input v-model="form.observacion" label="Observaciones / Motivo de falta" outlined stack-label class="luxury-input" />
            </div>
          </div>
        </q-card-section>

        <q-card-actions align="right" class="q-pa-xl bg-grey-1">
          <q-btn flat label="Cancelar" color="grey-7" v-close-popup />
          <q-btn unelevated rounded color="primary" label="Registrar Asistencia" icon="save" @click="save()" :loading="saving" class="q-px-xl shadow-8 text-weight-bold" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { api } from 'src/boot/axios'
import { Notify } from 'quasar'

const rows = ref([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)
const inscripciones = ref([])
const loadingInscripciones = ref(false)
const filtroFecha = ref('') // Ya no es obligatoria por defecto

const form = ref({ inscripcion_id: null, fecha: new Date().toISOString().split('T')[0], asistio: true, observacion: '' })

const columns = [
  { name: 'fecha', label: 'Fecha de Clase', field: 'fecha', align: 'left', sortable: true },
  { name: 'alumno', label: 'Alumno / Módulo', field: 'alumno', align: 'left' },
  { name: 'asistio', label: 'Estado de Asistencia', field: 'asistio', align: 'center' }
]

const fetchRows = async () => {
  loading.value = true
  try {
    const params = {}
    if (filtroFecha.value) params.fecha = filtroFecha.value
    const { data } = await api.get('/asistencias', { params })
    rows.value = data.data || data
  } catch (e) {
    Notify.create({ type: 'negative', message: 'Error al cargar asistencias' })
  } finally { loading.value = false }
}

const fetchInscripciones = async (term, update) => {
  loadingInscripciones.value = true
  try {
    const { data } = await api.get('/inscripciones', { params: { per_page: 50, search: term } })
    update(() => {
      inscripciones.value = (data.data || []).map(x => ({
        id: x.id,
        label: `${x.alumno?.nombres || 'ID '+x.id} - ${x.modulo?.nombre || 'Sin Módulo'}`
      }))
    })
  } catch (e) {
    console.error('Error al cargar inscripciones:', e)
  } finally {
    loadingInscripciones.value = false
  }
}

const openDialog = () => {
  form.value = { inscripcion_id: null, fecha: new Date().toISOString().split('T')[0], asistio: true, observacion: '' }
  dialog.value = true
}

const save = async () => {
  if (!form.value.inscripcion_id) {
    Notify.create({ type: 'warning', message: 'Seleccione un alumno de la lista' })
    return
  }
  saving.value = true
  try {
    await api.post('/asistencias', form.value)
    Notify.create({ type: 'positive', message: 'Asistencia registrada con éxito' })
    dialog.value = false
    await fetchRows()
  } catch (error) {
    Notify.create({ type: 'negative', message: 'No se pudo guardar la asistencia' })
  } finally { saving.value = false }
}

const filterInscripciones = (val, update) => { fetchInscripciones(val, update) }

onMounted(fetchRows)
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner {
  height: 350px;
  background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
  position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden;
  .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.95), rgba(13, 71, 161, 0.4)); }
  .hero-content { position: relative; z-index: 2; }
}
.content-wrapper { margin-top: -60px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); border-radius: 28px; }
.luxury-table { ::v-deep(.q-table__th) { font-weight: 800; color: #1a237e; background: #f8fafc; } }
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.luxury-input { ::v-deep(.q-field__inner) { border-radius: 16px; } }
.border-primary { border: 1px solid #1A237E; }
</style>
