<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            LEADS DE LA LANDING
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Gestión de Prospectos y Suscriptores</div>
          </div>
        </transition>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-tabs v-model="tab" dense class="text-grey" active-color="primary" indicator-color="primary" align="justify" narrow-indicator>
          <q-tab name="contactos" label="Mensajes de Contacto" icon="email" />
          <q-tab name="suscripciones" label="Suscriptores Newsletter" icon="mark_email_read" />
        </q-tabs>

        <q-separator />

        <q-tab-panels v-model="tab" animated class="bg-transparent">
          <!-- PANEL DE CONTACTOS -->
          <q-tab-panel name="contactos">
            <q-table :rows="contactos" :columns="colsContactos" row-key="id" flat :loading="loading">
              <template #body-cell-message="props">
                <q-td :props="props">
                  <div class="text-wrap" style="max-width: 400px">{{ props.row.message }}</div>
                </q-td>
              </template>
            </q-table>
          </q-tab-panel>

          <!-- PANEL DE SUSCRIPCIONES -->
          <q-tab-panel name="suscripciones">
            <q-table :rows="suscripciones" :columns="colsSuscripciones" row-key="id" flat :loading="loading" />
          </q-tab-panel>
        </q-tab-panels>
      </q-card>
    </div>
  </q-page>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { api } from 'src/boot/axios'
import { Notify } from 'quasar'

const tab = ref('contactos')
const contactos = ref([])
const suscripciones = ref([])
const loading = ref(false)

const colsContactos = [
  { name: 'created_at', label: 'Fecha', field: (r) => new Date(r.created_at).toLocaleString(), align: 'left' },
  { name: 'name', label: 'Nombre', field: 'name', align: 'left' },
  { name: 'email', label: 'Correo', field: 'email', align: 'left' },
  { name: 'message', label: 'Mensaje', field: 'message', align: 'left' }
]

const colsSuscripciones = [
  { name: 'created_at', label: 'Fecha Suscripción', field: (r) => new Date(r.created_at).toLocaleString(), align: 'left' },
  { name: 'email', label: 'Email Suscrito', field: 'email', align: 'left' }
]

const fetchData = async () => {
  loading.value = true
  try {
    const [resC, resS] = await Promise.all([
      api.get('/admin/landing/contactos'),
      api.get('/admin/landing/suscripciones')
    ])
    contactos.value = resC.data
    suscripciones.value = resS.data
  } catch (e) {
    Notify.create({ type: 'negative', message: 'Error al cargar los leads' })
  } finally {
    loading.value = false
  }
}

onMounted(fetchData)
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner {
  height: 300px;
  background-image: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1350&q=80');
  position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden;
  .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.95), rgba(13, 71, 161, 0.4)); }
  .hero-content { position: relative; z-index: 2; }
}
.content-wrapper { margin-top: -40px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); border-radius: 28px; }
</style>
