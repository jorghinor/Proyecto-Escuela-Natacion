<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner Estándar -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            CENTRO DE INTELIGENCIA
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Generación de Reportes y Análisis Estratégico</div>
          </div>
        </transition>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <div class="row q-col-gutter-xl">
        <!-- Reportes Financieros (Solo Admin) -->
        <div v-if="isAdmin" class="col-12 col-md-6">
          <q-card class="glass-card shadow-20 border-left-primary">
            <q-card-section class="bg-gradient-header text-white q-pa-lg">
              <div class="text-h5 text-weight-bold row items-center">
                <q-icon name="payments" class="q-mr-sm" />
                Reportes Financieros
              </div>
            </q-card-section>
            <q-card-section class="q-pa-lg">
              <div class="text-subtitle1 text-weight-bold q-mb-md">Ingresos por Período</div>
              <div class="row q-col-gutter-md q-mb-md">
                <div class="col-12 col-sm-4">
                  <q-select v-model="periodo" :options="periodoOptions" label="Período" outlined stack-label class="luxury-input" />
                </div>
                <div class="col-12 col-sm-4">
                  <q-input v-model="desde" type="date" label="Desde" outlined stack-label class="luxury-input" />
                </div>
                <div class="col-12 col-sm-4">
                  <q-input v-model="hasta" type="date" label="Hasta" outlined stack-label class="luxury-input" />
                </div>
              </div>
              <div class="row q-gutter-sm justify-end">
                <q-btn unelevated rounded color="primary" label="PDF" icon="picture_as_pdf" @click="openIngresos('pdf')" class="q-px-md hover-scale" />
                <q-btn unelevated rounded color="positive" label="Excel" icon="summarize" @click="openIngresos('xlsx')" class="q-px-md hover-scale" />
              </div>

              <q-separator class="q-my-lg" />

              <div class="text-subtitle1 text-weight-bold q-mb-md">Rendimiento por Recepcionista</div>
              <div class="row q-gutter-sm justify-end">
                <q-btn unelevated rounded color="primary" label="PDF" icon="picture_as_pdf" @click="open('/reportes/rendimiento-recepcionista.pdf')" class="q-px-md hover-scale" />
                <q-btn unelevated rounded color="positive" label="Excel" icon="summarize" @click="open('/reportes/rendimiento-recepcionista.xlsx')" class="q-px-md hover-scale" />
              </div>
            </q-card-section>
          </q-card>
        </div>

        <!-- Reportes Operativos y de Alumnos -->
        <div class="col-12 col-md-6">
          <q-card class="glass-card shadow-20 border-left-primary">
            <q-card-section class="bg-gradient-header text-white q-pa-lg">
              <div class="text-h5 text-weight-bold row items-center">
                <q-icon name="analytics" class="q-mr-sm" />
                Reportes Operativos
              </div>
            </q-card-section>
            <q-card-section class="q-pa-lg">
              <div class="text-subtitle1 text-weight-bold q-mb-md">Ocupación de Horarios</div>
              <div class="row q-gutter-sm justify-end">
                <q-btn unelevated rounded color="primary" label="PDF" icon="picture_as_pdf" @click="open('/reportes/ocupacion-horarios.pdf')" class="q-px-md hover-scale" />
                <q-btn unelevated rounded color="positive" label="Excel" icon="summarize" @click="open('/reportes/ocupacion-horarios.xlsx')" class="q-px-md hover-scale" />
              </div>

              <q-separator class="q-my-lg" />

              <div class="text-subtitle1 text-weight-bold q-mb-md">Estado de Módulos</div>
              <div class="row q-gutter-sm justify-end">
                <q-btn unelevated rounded color="primary" label="PDF" icon="picture_as_pdf" @click="open('/reportes/modulos.pdf')" class="q-px-md hover-scale" />
                <q-btn unelevated rounded color="positive" label="Excel" icon="summarize" @click="open('/reportes/modulos.xlsx')" class="q-px-md hover-scale" />
              </div>

              <q-separator class="q-my-lg" />

              <div class="text-subtitle1 text-weight-bold q-mb-md">Listado General de Alumnos</div>
              <div class="row q-gutter-sm justify-end">
                <q-btn unelevated rounded color="primary" label="PDF" icon="picture_as_pdf" @click="open('/reportes/alumnos.pdf')" class="q-px-md hover-scale" />
                <q-btn unelevated rounded color="positive" label="Excel" icon="summarize" @click="open('/reportes/alumnos.xlsx')" class="q-px-md hover-scale" />
              </div>
            </q-card-section>
          </q-card>
        </div>

        <!-- Reportes de Personal -->
        <div class="col-12 col-md-6">
          <q-card class="glass-card shadow-20 border-left-primary">
            <q-card-section class="bg-gradient-header text-white q-pa-lg">
              <div class="text-h5 text-weight-bold row items-center">
                <q-icon name="badge" class="q-mr-sm" />
                Reportes de Personal
              </div>
            </q-card-section>
            <q-card-section class="q-pa-lg">
              <div class="text-subtitle1 text-weight-bold q-mb-md">Listado de Profesores</div>
              <div class="row q-gutter-sm justify-end">
                <q-btn unelevated rounded color="primary" label="PDF" icon="picture_as_pdf" @click="open('/reportes/profesores.pdf')" class="q-px-md hover-scale" />
                <q-btn unelevated rounded color="positive" label="Excel" icon="summarize" @click="open('/reportes/profesores.xlsx')" class="q-px-md hover-scale" />
              </div>

              <q-separator class="q-my-lg" />

              <div class="text-subtitle1 text-weight-bold q-mb-md">Listado de Ayudantes</div>
              <div class="row q-gutter-sm justify-end">
                <q-btn unelevated rounded color="primary" label="PDF" icon="picture_as_pdf" @click="open('/reportes/ayudantes.pdf')" class="q-px-md hover-scale" />
                <q-btn unelevated rounded color="positive" label="Excel" icon="summarize" @click="open('/reportes/ayudantes.xlsx')" class="q-px-md hover-scale" />
              </div>
            </q-card-section>
          </q-card>
        </div>

        <!-- Reporte de Asistencia por Alumno -->
        <div class="col-12 col-md-6">
          <q-card class="glass-card shadow-20 border-left-primary">
            <q-card-section class="bg-gradient-header text-white q-pa-lg">
              <div class="text-h5 text-weight-bold row items-center">
                <q-icon name="person_pin" class="q-mr-sm" />
                Asistencia por Alumno
              </div>
            </q-card-section>
            <q-card-section class="q-pa-lg">
              <div class="text-subtitle1 text-weight-bold q-mb-md">Búsqueda por ID</div>
              <div class="row q-col-gutter-md q-mb-md">
                <div class="col-12">
                  <q-input v-model="alumnoId" label="ID del Alumno" outlined stack-label class="luxury-input" />
                </div>
              </div>
              <div class="row q-gutter-sm justify-end">
                <q-btn unelevated rounded color="primary" label="PDF" icon="picture_as_pdf" @click="openAsistencia('pdf')" class="q-px-md hover-scale" />
                <q-btn unelevated rounded color="positive" label="Excel" icon="summarize" @click="openAsistencia('xlsx')" class="q-px-md hover-scale" />
              </div>
            </q-card-section>
          </q-card>
        </div>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { computed, ref } from 'vue'
import { api } from 'src/boot/axios'
import { Notify } from 'quasar'
import { useAuthStore } from 'src/stores/auth-store'

const auth = useAuthStore()
const isAdmin = computed(() => auth.user?.role?.nombre === 'Administrador')

const alumnoId = ref('')
const periodo = ref('diario')
const desde = ref('')
const hasta = ref('')

const periodoOptions = [
  { label: 'Diario', value: 'diario' },
  { label: 'Semanal', value: 'semanal' },
  { label: 'Mensual', value: 'mensual' }
]

const open = async (path) => {
  try {
    const { data, headers } = await api.get(path, { responseType: 'blob' })
    const contentType = headers['content-type'] || 'application/octet-stream'
    const url = URL.createObjectURL(new Blob([data], { type: contentType }))
    window.open(url, '_blank')
    Notify.create({ type: 'positive', message: 'Reporte generado correctamente' })
  } catch (e) {
    if (e.response && e.response.status === 403) {
      Notify.create({
        type: 'negative',
        message: 'No tiene permisos para descargar este reporte. Contacte al administrador.',
        icon: 'security'
      })
    } else {
      Notify.create({ type: 'negative', message: 'Error al generar el reporte' })
    }
  }
}

const openIngresos = (ext) => {
  const params = new URLSearchParams()
  if (periodo.value) params.set('periodo', periodo.value)
  if (desde.value) params.set('desde', desde.value)
  if (hasta.value) params.set('hasta', hasta.value)
  const qs = params.toString()
  open(`/reportes/ingresos.${ext}${qs ? `?${qs}` : ''}`)
}

const openAsistencia = (ext) => {
  if (!alumnoId.value) {
    Notify.create({ type: 'negative', message: 'El ID del Alumno es requerido para este reporte.' })
    return
  }
  open(`/reportes/asistencia-por-alumno.${ext}?alumno_id=${alumnoId.value}`)
}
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
