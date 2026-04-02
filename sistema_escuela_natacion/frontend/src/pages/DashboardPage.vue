<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner con Efecto Parallax -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-pa-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow">
            SISTEMA DE GESTIÓN
            <div class="text-h4 text-weight-light q-mt-sm">Escuela de Natación de Alto Rendimiento</div>
          </div>
        </transition>
        <div class="q-mt-lg row q-gutter-md">
          <q-btn
            unelevated
            rounded
            color="white"
            text-color="primary"
            label="Nueva Inscripción"
            icon="add_circle"
            class="hover-scale shadow-5"
            to="/app/inscripciones"
          />
          <q-btn
            outline
            rounded
            color="white"
            label="Ver Reportes"
            icon="bar_chart"
            class="hover-scale"
            v-if="resumen.alumnos_total > 0"
            to="/app/reportes"
          />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <!-- Fila de KPI Cards -->
      <div class="row q-col-gutter-lg kpi-row">
        <div v-for="(kpi, index) in kpiData" :key="index" class="col-12 col-sm-6 col-md-3">
          <q-card class="kpi-luxury-card shadow-15 hover-lift">
            <q-card-section class="row items-center no-wrap">
              <div class="col">
                <div class="text-overline text-grey-7">{{ kpi.label }}</div>
                <div :class="`text-h4 text-weight-bolder text-${kpi.color}`">
                  {{ kpi.prefix || '' }}{{ kpi.value }}{{ kpi.suffix || '' }}
                </div>
                <div class="text-caption text-grey-6">{{ kpi.caption }}</div>
              </div>
              <div class="col-auto">
                <q-avatar :icon="kpi.icon" :color="kpi.color" text-color="white" size="60px" class="shadow-5" />
              </div>
            </q-card-section>
            <q-linear-progress :value="kpi.progress" :color="kpi.color" class="q-mt-none" size="4px" />
          </q-card>
        </div>
      </div>

      <!-- Sección de Análisis Visual -->
      <div class="row q-col-gutter-xl q-mt-lg">
        <div class="col-12 col-md-8">
          <q-card class="glass-card shadow-20 border-gradient">
            <q-card-section class="row items-center">
              <div class="text-h6 text-weight-bold flex items-center">
                <q-icon name="trending_up" color="primary" class="q-mr-sm" />
                Análisis de Ingresos Semestrales
              </div>
            </q-card-section>
            <q-separator inset />
            <q-card-section>
              <div id="income-chart" style="min-height: 350px;"></div>
            </q-card-section>
          </q-card>
        </div>

        <div class="col-12 col-md-4">
          <q-card class="glass-card shadow-20 border-gradient text-center">
            <q-card-section>
              <div class="text-h6 text-weight-bold">Eficiencia de Asistencia</div>
            </q-card-section>
            <q-card-section class="flex flex-center">
               <div id="attendance-gauge" style="min-height: 280px; width: 100%;"></div>
            </q-card-section>
            <q-card-section class="q-pt-none">
              <div class="text-subtitle2 text-grey-7">Meta Mensual: 85%</div>
            </q-card-section>
          </q-card>
        </div>
      </div>

      <!-- NUEVA FILA: Rendimiento Recepcionistas (Barras Horizontales Púrpuras) -->
      <div class="row q-col-gutter-xl q-mt-lg">
        <div class="col-12 col-md-12">
          <q-card class="glass-card shadow-20">
            <q-card-section class="row items-center">
              <div class="text-h6 text-weight-bold">
                <q-icon name="stars" color="deep-purple-7" class="q-mr-sm" />
                Rendimiento de Recepcionistas (Ingresos Gestionados)
              </div>
            </q-card-section>
            <q-card-section>
              <div id="receptionist-chart" style="min-height: 300px;"></div>
            </q-card-section>
          </q-card>
        </div>
      </div>

      <!-- Fila de Gráficas Secundarias -->
      <div class="row q-col-gutter-xl q-mt-lg">
        <div class="col-12 col-md-4">
          <q-card class="glass-card shadow-20">
            <q-card-section class="text-weight-bold text-subtitle1">Distribución por Niveles</q-card-section>
            <q-card-section><div id="level-chart" style="height: 300px;"></div></q-card-section>
          </q-card>
        </div>
        <div class="col-12 col-md-4">
          <q-card class="glass-card shadow-20">
            <q-card-section class="text-weight-bold text-subtitle1">Demanda por Día</q-card-section>
            <q-card-section><div id="day-chart" style="height: 300px;"></div></q-card-section>
          </q-card>
        </div>
        <div class="col-12 col-md-4">
          <q-card class="glass-card shadow-20">
            <q-card-section class="text-weight-bold text-subtitle1">Estado de Membresías</q-card-section>
            <q-card-section><div id="status-chart" style="height: 300px;"></div></q-card-section>
          </q-card>
        </div>
      </div>

      <!-- Monitor de Ocupación -->
      <div class="row q-mt-xl">
        <div class="col-12">
          <q-card class="glass-card shadow-20 no-border">
            <q-card-section class="bg-gradient-header text-white">
              <div class="text-h6">Monitor de Ocupación en Tiempo Real</div>
              <div class="text-caption">Gestión de cupos por carril y horario</div>
            </q-card-section>
            <q-card-section class="q-pa-md">
              <div class="row q-col-gutter-md">
                <div v-for="row in resumen.ocupacion_horarios" :key="row.horario_id" class="col-12 col-sm-6 col-md-4">
                  <q-item class="horario-item shadow-2 rounded-borders q-mb-sm bg-white">
                    <q-item-section avatar>
                      <q-icon name="schedule" color="primary" />
                    </q-item-section>
                    <q-item-section>
                      <q-item-label class="text-weight-bold">{{ row.dia_semana }} {{ row.hora_inicio }}</q-item-label>
                      <q-item-label caption>{{ row.total_alumnos }} / 25 Alumnos</q-item-label>
                      <q-linear-progress
                        rounded
                        size="8px"
                        :value="ratio(row.total_alumnos, 25)"
                        :color="cargaColor(row.estado_carga)"
                        class="q-mt-sm"
                      />
                    </q-item-section>
                  </q-item>
                </div>
              </div>
            </q-card-section>
          </q-card>
        </div>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { onMounted, ref, nextTick, computed } from 'vue'
import { api } from 'src/boot/axios'

const resumen = ref({
  alumnos_total: 0,
  alumnos_activos: 0,
  inscripciones_activas: 0,
  alertas_pendientes: 0,
  ingresos_dia: 0,
  ingresos_mes: 0,
  ocupacion_horarios: [],
  grafica_ingresos: [],
  grafica_niveles: [],
  grafica_recepcion: [],
  grafica_dia: [],
  grafica_estados: [],
  tasa_asistencia: 0
})

const kpiData = computed(() => [
  { label: 'Alumnos Totales', value: resumen.value.alumnos_total, caption: 'Base de datos global', icon: 'people', color: 'primary', progress: 1 },
  { label: 'Ingresos Mensuales', value: formatMoney(resumen.value.ingresos_mes), prefix: '$', caption: `Hoy: $${formatMoney(resumen.value.ingresos_dia)}`, icon: 'payments', color: 'positive', progress: 0.8 },
  { label: 'Inscripciones', value: resumen.value.inscripciones_activas, caption: 'Módulos activos', icon: 'assignment_turned_in', color: 'info', progress: ratio(resumen.value.inscripciones_activas, resumen.value.alumnos_total) },
  { label: 'Alertas', value: resumen.value.alertas_pendientes, caption: 'Críticas pendientes', icon: 'warning', color: 'negative', progress: ratio(resumen.value.alertas_pendientes, 20) }
])

const ratio = (v, t) => (t > 0 ? Math.min(v / t, 1) : 0)
const formatMoney = (v) => new Intl.NumberFormat('es-MX').format(v || 0)
const cargaColor = (estado) => {
  if (estado === 'Saturado') return 'negative'
  if (estado === 'Alto') return 'warning'
  return 'positive'
}

const loadApexCharts = () => {
  return new Promise((resolve) => {
    if (window.ApexCharts) return resolve(window.ApexCharts)
    const script = document.createElement('script')
    script.src = 'https://cdn.jsdelivr.net/npm/apexcharts'
    script.onload = () => resolve(window.ApexCharts)
    document.head.appendChild(script)
  })
}

const renderCharts = async () => {
  const ApexCharts = await loadApexCharts()

  // 1. Ingresos
  new ApexCharts(document.querySelector("#income-chart"), {
    chart: { type: 'area', height: 350, toolbar: { show: false } },
    colors: ['#0D47A1'],
    stroke: { curve: 'smooth', width: 4 },
    series: [{ name: 'Ingresos Mensuales', data: resumen.value.grafica_ingresos.map(i => i.total) }],
    xaxis: { categories: resumen.value.grafica_ingresos.map(i => i.periodo) }
  }).render()

  // 2. Asistencia
  new ApexCharts(document.querySelector("#attendance-gauge"), {
    chart: { type: 'radialBar', height: 300 },
    series: [resumen.value.tasa_asistencia],
    plotOptions: { radialBar: { hollow: { size: '70%' }, dataLabels: { value: { fontSize: '30px' } } } },
    fill: { colors: ['#4CAF50'] }
  }).render()

  // 3. Recepcionistas (SOLICITADA: Barras Horizontales Púrpuras)
  new ApexCharts(document.querySelector("#receptionist-chart"), {
    chart: { type: 'bar', height: 300, toolbar: { show: false } },
    plotOptions: { bar: { horizontal: true, borderRadius: 10, barHeight: '60%' } },
    colors: ['#673AB7'], // Púrpura solicitado
    dataLabels: { enabled: true, formatter: (val) => '$' + formatMoney(val) },
    series: [{ name: 'Ingresos Totales', data: resumen.value.grafica_recepcion.map(r => r.total) }],
    xaxis: { categories: resumen.value.grafica_recepcion.map(r => r.nombre) }
  }).render()

  // 4. Niveles
  new ApexCharts(document.querySelector("#level-chart"), {
    chart: { type: 'donut', height: 300 },
    colors: ['#1976D2', '#FBC02D', '#388E3C', '#E91E63'],
    labels: resumen.value.grafica_niveles.map(n => n.nivel),
    series: resumen.value.grafica_niveles.map(n => n.total)
  }).render()

  // 5. Días
  new ApexCharts(document.querySelector("#day-chart"), {
    chart: { type: 'bar', height: 300, toolbar: { show: false } },
    colors: ['#00ACC1'],
    series: [{ name: 'Horarios', data: resumen.value.grafica_dia.map(d => d.total) }],
    xaxis: { categories: resumen.value.grafica_dia.map(d => d.dia_semana) }
  }).render()

  // 6. Estados
  new ApexCharts(document.querySelector("#status-chart"), {
    chart: { type: 'pie', height: 300 },
    labels: resumen.value.grafica_estados.map(s => s.estado),
    series: resumen.value.grafica_estados.map(s => s.total)
  }).render()
}

onMounted(async () => {
  try {
    const { data } = await api.get('/dashboard/resumen')
    resumen.value = data
    await nextTick()
    renderCharts()
  } catch (error) {
    console.error(error)
  }
})
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner {
  height: 400px;
  background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
  background-attachment: fixed;
  background-position: center;
  background-size: cover;
  position: relative;
  display: flex;
  align-items: center;
  border-bottom-left-radius: 80px;
  border-bottom-right-radius: 80px;
  overflow: hidden;
  .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.9), rgba(13, 71, 161, 0.4)); }
  .hero-content { position: relative; z-index: 2; max-width: 900px; }
}
.content-wrapper { margin-top: -80px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.3); transition: all 0.4s ease; }
.kpi-luxury-card { background: white; border-radius: 20px; overflow: hidden; border: none; }
.hover-lift:hover { transform: translateY(-12px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important; }
.hover-scale:hover { transform: scale(1.05); }
.text-shadow { text-shadow: 2px 4px 8px rgba(0,0,0,0.3); }
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.border-gradient { border-bottom: 4px solid #1A237E; }
</style>
