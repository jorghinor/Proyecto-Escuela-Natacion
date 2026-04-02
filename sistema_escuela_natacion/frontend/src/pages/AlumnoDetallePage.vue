<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner Estándar (Perfil del Alumno) -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <div class="row items-center no-wrap">
          <q-avatar size="100px" color="white" text-color="primary" class="shadow-10 q-mr-xl border-luxury">
            <span class="text-h3 text-weight-bolder">{{ alumno.nombres?.charAt(0) }}</span>
          </q-avatar>
          <div>
            <transition appear enter-active-class="animated zoomIn">
              <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow">
                {{ alumno.nombres }} {{ alumno.apellidos }}
                <q-badge :color="alumno.activo ? 'positive' : 'grey-7'" class="q-ml-md align-middle text-h6 q-px-md">
                  {{ alumno.activo ? 'ACTIVO' : 'INACTIVO' }}
                </q-badge>
              </div>
            </transition>
            <div class="text-h5 text-weight-light q-mt-sm opacity-80 flex items-center">
              <q-icon name="fingerprint" class="q-mr-xs" /> Código: {{ alumno.codigo }}
              <q-separator vertical dark class="q-mx-md" inset />
              <q-icon name="pool" class="q-mr-xs" /> Nivel: {{ alumno.nivel }}
            </div>
          </div>
        </div>
        <div class="q-mt-xl row q-gutter-md">
          <q-btn unelevated rounded color="white" text-color="primary" label="Volver al Listado" icon="arrow_back" class="hover-scale shadow-8 text-weight-bold" @click="goBack" />
          <q-btn outline rounded color="white" label="Editar Perfil" icon="edit" class="hover-scale" v-if="isAdmin" @click="editAlumno" />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <!-- Fila de KPI Cards -->
      <div class="row q-col-gutter-lg q-mb-xl">
        <div class="col-12 col-md-3">
          <q-card class="glass-card shadow-15 text-center q-pa-md hover-lift">
            <div class="text-overline text-grey-7">Inversión Total</div>
            <div class="text-h4 text-weight-bolder text-primary">${{ formatMoney(resumen.pagos_total) }}</div>
            <q-icon name="payments" color="primary" size="sm" class="q-mt-xs" />
          </q-card>
        </div>
        <div class="col-12 col-md-3">
          <q-card class="glass-card shadow-15 text-center q-pa-md hover-lift">
            <div class="text-overline text-grey-7">Clases Asistidas</div>
            <div class="text-h4 text-weight-bolder text-positive">{{ resumen.asistencias_ok }}</div>
            <q-icon name="check_circle" color="positive" size="sm" class="q-mt-xs" />
          </q-card>
        </div>
        <div class="col-12 col-md-3">
          <q-card class="glass-card shadow-15 text-center q-pa-md hover-lift">
            <div class="text-overline text-grey-7">Inasistencias</div>
            <div class="text-h4 text-weight-bolder text-negative">{{ resumen.faltas }}</div>
            <q-icon name="cancel" color="negative" size="sm" class="q-mt-xs" />
          </q-card>
        </div>
        <div class="col-12 col-md-3">
          <q-card class="glass-card shadow-15 text-center q-pa-md hover-lift">
            <div class="text-overline text-grey-7">Módulos Tomados</div>
            <div class="text-h4 text-weight-bolder text-info">{{ inscripciones.length }}</div>
            <q-icon name="assignment" color="info" size="sm" class="q-mt-xs" />
          </q-card>
        </div>
      </div>

      <div class="row q-col-gutter-xl">
        <!-- Columna Izquierda -->
        <div class="col-12 col-md-4">
          <q-card class="glass-card shadow-20 q-mb-lg">
            <q-card-section class="bg-gradient-header text-white"><div class="text-subtitle1 text-weight-bold">Ficha de Contacto</div></q-card-section>
            <q-list padding>
              <q-item>
                <q-item-section avatar><q-icon name="badge" color="primary" /></q-item-section>
                <q-item-section><q-item-label caption>Documento</q-item-label><q-item-label class="text-weight-bold">{{ alumno.documento_identidad || '-' }}</q-item-label></q-item-section>
              </q-item>
              <q-item>
                <q-item-section avatar><q-icon name="phone" color="primary" /></q-item-section>
                <q-item-section><q-item-label caption>Teléfono</q-item-label><q-item-label class="text-weight-bold">{{ alumno.telefono || '-' }}</q-item-label></q-item-section>
              </q-item>
              <q-item>
                <q-item-section avatar><q-icon name="email" color="primary" /></q-item-section>
                <q-item-section><q-item-label caption>Email</q-item-label><q-item-label class="text-weight-bold">{{ alumno.email || '-' }}</q-item-label></q-item-section>
              </q-item>
              <q-item>
                <q-item-section avatar><q-icon name="cake" color="primary" /></q-item-section>
                <q-item-section><q-item-label caption>Edad</q-item-label><q-item-label class="text-weight-bold">{{ alumno.edad }} años</q-item-label></q-item-section>
              </q-item>
            </q-list>
          </q-card>

          <q-card class="glass-card shadow-20">
            <q-card-section class="row items-center">
              <div class="text-weight-bold text-subtitle1">Performance Semanal</div>
              <q-space />
              <q-btn flat round color="primary" icon="file_download" @click="exportResumen('pdf')" />
            </q-card-section>
            <q-card-section class="q-pt-none">
              <div v-for="row in resumenSemanal" :key="row.semana" class="q-mb-md">
                <div class="row justify-between text-caption text-grey-7 q-mb-xs">
                  <span>Semana: {{ row.semana }}</span>
                  <span class="text-weight-bold text-primary">{{ row.asistio }}/{{ row.programadas }} Asistencias</span>
                </div>
                <q-linear-progress rounded size="12px" :value="row.programadas > 0 ? row.asistio / row.programadas : 0" color="positive" track-color="grey-3" class="shadow-1" />
              </div>
            </q-card-section>
          </q-card>
        </div>

        <!-- Columna Derecha -->
        <div class="col-12 col-md-8">
          <q-card class="glass-card shadow-24 no-border overflow-hidden">
            <q-tabs v-model="tab" dense class="text-primary bg-grey-1" active-color="primary" indicator-color="primary" align="justify" narrow-indicator>
              <q-tab name="inscripciones" label="Historial Módulos" icon="history_edu" />
              <q-tab name="pagos" label="Pagos Realizados" icon="payments" />
              <q-tab name="calendario" label="Calendario de Clases" icon="event" />
            </q-tabs>
            <q-separator />
            <q-tab-panels v-model="tab" animated class="bg-white">
              <q-tab-panel name="inscripciones" class="q-pa-none">
                <q-table :rows="inscripciones" :columns="inscripcionesColumns" row-key="id" flat class="luxury-table" />
              </q-tab-panel>
              <q-tab-panel name="pagos" class="q-pa-none">
                <q-table :rows="pagos" :columns="pagosColumns" row-key="id" flat class="luxury-table">
                  <template #body-cell-monto_pagado="props">
                    <q-td :props="props" class="text-weight-bolder text-positive">${{ formatMoney(props.row.monto_pagado) }}</q-td>
                  </template>
                  <template #body-cell-accion="props">
                    <q-td :props="props" class="text-center"><q-btn flat round color="primary" icon="receipt" @click="openRecibo(props.row)" /></q-td>
                  </template>
                </q-table>
              </q-tab-panel>
              <q-tab-panel name="calendario" class="q-pa-md">
                <q-table :rows="calendario" :columns="calendarioColumns" row-key="id" flat class="luxury-table">
                  <template #body-cell-estado="props">
                    <q-td :props="props"><q-badge :color="estadoColor(props.row)" rounded>{{ props.row.estado }}</q-badge></q-td>
                  </template>
                  <template #body-cell-asistio="props">
                    <q-td :props="props"><q-icon :name="props.row.asistio ? 'check_circle' : 'cancel'" :color="props.row.asistio ? 'positive' : 'negative'" size="sm" v-if="props.row.asistio !== null" /><span v-else class="text-grey-5">-</span></q-td>
                  </template>
                </q-table>
              </q-tab-panel>
            </q-tab-panels>
          </q-card>
        </div>
      </div>
    </div>

    <!-- Modal de Edición (Integrado) -->
    <q-dialog v-model="editDialog" persistent transition-show="scale" transition-hide="scale">
      <q-card style="min-width: 600px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold"><q-icon name="edit_note" class="q-mr-sm" size="md" />Editar Perfil de Alumno</div>
          <q-space /><q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>
        <q-card-section class="q-pa-xl scroll" style="max-height: 70vh">
          <div class="row q-col-gutter-lg">
            <div class="col-12 col-sm-6"><q-input v-model="form.nombres" label="Nombres" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-6"><q-input v-model="form.apellidos" label="Apellidos" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-6"><q-input v-model="form.documento_identidad" label="Documento" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-6"><q-input v-model.number="form.edad" label="Edad" type="number" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-6"><q-select v-model="form.nivel" :options="['Inicial', 'Intermedio', 'Avanzado']" label="Nivel" outlined stack-label class="luxury-input" /></div>
            <div class="col-12 col-sm-6"><q-input v-model="form.telefono" label="Teléfono" outlined stack-label class="luxury-input" /></div>
            <div class="col-12"><q-input v-model="form.email" label="Email" outlined stack-label class="luxury-input" /></div>
            <div class="col-12"><q-toggle v-model="form.activo" label="Alumno en activo" color="positive" /></div>
          </div>
        </q-card-section>
        <q-card-actions align="right" class="q-pa-xl bg-grey-1">
          <q-btn flat label="Cancelar" color="grey-7" v-close-popup />
          <q-btn unelevated rounded color="primary" label="Actualizar Datos" icon="save" @click="saveAlumno" :loading="saving" class="q-px-xl shadow-8 text-weight-bold" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from 'src/boot/axios'
import { Notify } from 'quasar'
import { useAuthStore } from 'src/stores/auth-store'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const isAdmin = computed(() => auth.user?.role?.nombre === 'Administrador')

const tab = ref('inscripciones')
const alumno = ref({})
const inscripciones = ref([])
const pagos = ref([])
const calendario = ref([])
const resumenSemanalData = ref(null)
const resumen = ref({ pagos_total: 0, asistencias_ok: 0, faltas: 0 })

const editDialog = ref(false)
const saving = ref(false)
const form = ref({})

const formatMoney = (v) => new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2 }).format(v || 0)

const inscripcionesColumns = [
  { name: 'modulo', label: 'Módulo', field: (r) => r.modulo?.nombre, align: 'left' },
  { name: 'horario', label: 'Horario', field: (r) => `${r.horario?.dia_semana} ${r.horario?.hora_inicio}`, align: 'left' },
  { name: 'estado', label: 'Estado', field: 'estado', align: 'center' },
  { name: 'clases_restantes', label: 'Sesiones Rest.', field: 'clases_restantes', align: 'center' }
]

const pagosColumns = [
  { name: 'numero_recibo', label: 'Recibo No.', field: 'numero_recibo', align: 'left' },
  { name: 'fecha_pago', label: 'Fecha', field: 'fecha_pago', align: 'left' },
  { name: 'monto_pagado', label: 'Total Pagado', field: 'monto_pagado', align: 'right' },
  { name: 'accion', label: 'PDF', field: 'accion', align: 'center' }
]

const calendarioColumns = [
  { name: 'fecha_clase', label: 'Fecha de Clase', field: 'fecha_clase', align: 'left', sortable: true },
  { name: 'estado', label: 'Estado', field: 'estado', align: 'center' },
  { name: 'asistio', label: 'Asistencia', field: 'asistio', align: 'center' }
]

const fetchDetalle = async () => {
  const { data } = await api.get(`/alumnos/${route.params.id}/detalle`)
  alumno.value = data.alumno || {}
  inscripciones.value = data.inscripciones || []
  pagos.value = data.pagos || []
  calendario.value = data.calendario || []
  resumenSemanalData.value = data.resumen_semanal || []
  resumen.value = { pagos_total: data.pagos_total || 0, asistencias_ok: data.asistencias_ok || 0, faltas: data.faltas || 0 }
}

const editAlumno = () => {
  form.value = { ...alumno.value }
  editDialog.value = true
}

const saveAlumno = async () => {
  saving.value = true
  try {
    await api.put(`/alumnos/${alumno.value.id}`, form.value)
    Notify.create({ type: 'positive', message: 'Perfil actualizado' })
    editDialog.value = false
    await fetchDetalle()
  } finally { saving.value = false }
}

const openRecibo = async (row) => {
  const { data } = await api.get(`/pagos/${row.id}/recibo.pdf`, { responseType: 'blob' })
  const url = URL.createObjectURL(new Blob([data], { type: 'application/pdf' }))
  window.open(url, '_blank')
}

const exportResumen = async (ext) => {
  const { data } = await api.get(`/alumnos/${route.params.id}/resumen-semanal.${ext}`, { responseType: 'blob' })
  const url = URL.createObjectURL(new Blob([data], { type: ext === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }))
  window.open(url, '_blank')
}

const resumenSemanal = computed(() => {
  return Array.isArray(resumenSemanalData.value) ? resumenSemanalData.value : []
})

const goBack = () => router.push({ name: 'alumnos' })
const estadoColor = (r) => ({ 'Cancelada': 'negative', 'Dictada': 'positive', 'Programada': 'primary' }[r.estado] || 'grey')

onMounted(fetchDetalle)
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner {
  height: 400px;
  background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
  background-attachment: fixed; background-position: center; background-size: cover;
  position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden;
  .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.95), rgba(13, 71, 161, 0.4)); }
  .hero-content { position: relative; z-index: 2; width: 100%; margin-top: -40px; }
}
.content-wrapper { margin-top: -100px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); border-radius: 28px; border: 1px solid rgba(255, 255, 255, 0.3); }
.border-luxury { border: 4px solid rgba(255,255,255,0.5); }
.luxury-table {
  ::v-deep(.q-table__th) { font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 1.5px; color: #1a237e; background: #f8fafc; padding: 16px; }
  ::v-deep(.q-tr:hover) { background: #f0f7ff !important; }
}
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.hover-scale:hover { transform: scale(1.05); transition: all 0.2s ease; }
.hover-lift:hover { transform: translateY(-10px); transition: all 0.3s ease; box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important; }
.text-shadow { text-shadow: 2px 4px 10px rgba(0,0,0,0.5); }
.luxury-input { ::v-deep(.q-field__inner) { border-radius: 16px; } }
</style>
