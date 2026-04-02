<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">OFERTA ACADÉMICA</div>
        </transition>
        <div class="q-mt-xl row q-gutter-md">
          <!-- BOTÓN SIEMPRE VISIBLE -->
          <q-btn unelevated rounded color="white" text-color="primary" label="Crear Nuevo Módulo" icon="add_box" class="hover-scale shadow-8 text-weight-bold btn-action-hero" @click="openDialog()" />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-table :rows="rows" :columns="columns" row-key="id" :loading="loading" flat class="luxury-table">
          <template #body-cell-accion="props">
            <q-td :props="props" class="q-gutter-xs text-center">
              <!-- ACCIONES SIEMPRE VISIBLES -->
              <q-btn flat round color="primary" icon="edit" size="sm" @click="openDialog(props.row)" />
              <q-btn flat round color="negative" icon="delete" size="sm" @click="confirmDelete(props.row)" />
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>

    <!-- Modal Registro -->
    <q-dialog v-model="dialog" persistent transition-show="scale" transition-hide="scale">
      <q-card style="min-width: 600px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold">{{ form.id ? 'Editar' : 'Nuevo' }} Módulo</div>
          <q-space /><q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>
        <q-card-section class="q-pa-xl scroll">
          <q-input v-model="form.nombre" label="Nombre del Módulo" outlined :rules="[val => !!val || 'Requerido']" />
          <q-input v-model.number="form.precio" label="Precio" type="number" outlined />
        </q-card-section>
        <q-card-actions align="right" class="q-pa-xl bg-grey-1">
          <q-btn flat label="Cancelar" v-close-popup />
          <q-btn unelevated rounded color="primary" label="Guardar" icon="check_circle" @click="save()" :loading="saving" />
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

const form = ref({ id: null, nombre: '', precio: 0 })
const columns = [
  { name: 'nombre', label: 'Módulo', field: 'nombre', align: 'left', sortable: true },
  { name: 'precio', label: 'Precio', field: 'precio', align: 'right' },
  { name: 'accion', label: 'Acciones', align: 'center' }
]

const fetchRows = async () => {
  loading.value = true
  try {
    const { data } = await api.get('/modulos')
    rows.value = data.data || data
  } finally { loading.value = false }
}

const openDialog = (row = null) => {
  form.value = row ? { ...row } : { id: null, nombre: '', precio: 0 }
  dialog.value = true
}

const save = async () => {
  saving.value = true
  try {
    if (form.value.id) await api.put(`/modulos/${form.value.id}`, form.value)
    else await api.post('/modulos', form.value)
    Notify.create({ type: 'positive', message: 'Guardado' })
    dialog.value = false; await fetchRows()
  } finally { saving.value = false }
}

const confirmDelete = (row) => {
  Dialog.create({ title: 'ELIMINAR', message: `¿Borrar módulo ${row.nombre}?`, cancel: true, ok: { color: 'negative' } })
    .onOk(async () => { await api.delete(`/modulos/${row.id}`); fetchRows() })
}

onMounted(fetchRows)
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner { height: 250px; background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden; .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.9), rgba(13, 71, 161, 0.4)); } .hero-content { position: relative; z-index: 2; } }
.content-wrapper { margin-top: -40px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); border-radius: 28px; }
.luxury-table { ::v-deep(.q-table__th) { font-weight: 800; color: #1a237e; background: #f8fafc; } }
</style>
