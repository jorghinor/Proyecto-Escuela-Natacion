<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            GESTIÓN DE ESCUELAS
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Administración Multitenant del Sistema</div>
          </div>
        </transition>
        <div class="q-mt-xl row q-gutter-md">
          <q-btn
            unelevated
            rounded
            color="white"
            text-color="primary"
            label="Registrar Nueva Escuela"
            icon="add_business"
            class="hover-scale shadow-8 text-weight-bold btn-action-hero"
            @click="openDialog()"
          />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-card-section class="bg-white q-pa-lg row items-center">
          <div class="text-h6 text-primary text-weight-bold">Escuelas Registradas</div>
          <q-space />
          <q-input v-model="search" placeholder="Buscar por nombre o subdominio..." dense outlined class="luxury-input" style="width: 300px">
            <template #prepend><q-icon name="search" /></template>
          </q-input>
        </q-card-section>

        <q-table
          :rows="filteredRows"
          :columns="columns"
          row-key="id"
          :loading="loading"
          flat
          class="luxury-table"
          binary-state-sort
        >
          <template #loading>
            <q-inner-loading showing color="primary"><q-spinner-tail color="primary" size="3em" /></q-inner-loading>
          </template>

          <template #body-cell-name="props">
            <q-td :props="props">
              <div class="text-weight-bolder text-primary text-subtitle1">{{ props.row.name }}</div>
              <div class="text-caption text-grey-6">{{ props.row.email }}</div>
            </q-td>
          </template>

          <template #body-cell-subdomain="props">
            <q-td :props="props">
              <q-badge color="indigo-7" class="q-px-md q-py-xs shadow-1">
                {{ props.row.subdomain }}.localhost
              </q-badge>
            </q-td>
          </template>

          <template #body-cell-actions="props">
            <q-td :props="props" class="q-gutter-xs">
              <q-btn flat round color="primary" icon="edit" size="sm" @click="openDialog(props.row)" />
              <q-btn flat round color="negative" icon="delete" size="sm" @click="confirmDelete(props.row)" />
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>

    <q-dialog v-model="dialog" persistent transition-show="rotate" transition-hide="rotate">
      <q-card style="min-width: 700px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold">
            <q-icon name="business" class="q-mr-sm" size="md" />
            {{ form.id ? 'Editar Escuela' : 'Nueva Escuela y Administrador' }}
          </div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section class="q-pa-xl scroll" style="max-height: 70vh">
          <div class="row q-col-gutter-lg">
            <!-- Datos de la Escuela -->
            <div class="col-12"><div class="text-h6 text-primary text-weight-bold border-bottom">Datos de la Escuela</div></div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.name" label="Nombre de la Escuela" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.subdomain" label="Subdominio (ej: sur)" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>

            <!-- Datos del Administrador (Solo al crear) -->
            <template v-if="!form.id">
              <div class="col-12 q-mt-md"><div class="text-h6 text-indigo-10 text-weight-bold border-bottom">Crear Administrador Inicial</div></div>
              <div class="col-12 col-sm-6">
                <q-input v-model="form.admin_nombres" label="Nombres del Admin" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']" />
              </div>
              <div class="col-12 col-sm-6">
                <q-input v-model="form.admin_email" label="Correo Electrónico" type="email" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']" />
              </div>
              <div class="col-12">
                <q-input v-model="form.admin_password" label="Contraseña para entrar" type="password" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido', val => val.length >= 6 || 'Mínimo 6 caracteres']" />
              </div>
            </template>

            <!-- Otros datos -->
            <div class="col-12 q-mt-md"><div class="text-h6 text-grey-7 text-weight-bold border-bottom">Información Adicional</div></div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.email" label="Email de Contacto (Escuela)" type="email" outlined stack-label class="luxury-input" />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.phone" label="Teléfono" outlined stack-label class="luxury-input" />
            </div>
          </div>
        </q-card-section>

        <q-card-actions align="right" class="q-pa-xl bg-grey-1">
          <q-btn flat label="Cancelar" color="grey-7" v-close-popup />
          <q-btn unelevated rounded color="primary" label="CREAR ESCUELA Y ACCESO" icon="rocket_launch" @click="save()" :loading="saving" class="q-px-xl text-weight-bold" />
        </q-card-actions>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue'
import { api } from 'src/boot/axios'
import { Notify, Dialog } from 'quasar'

const rows = ref([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)
const search = ref('')

const form = ref({
  id: null,
  name: '',
  subdomain: '',
  email: '',
  phone: '',
  status: 'active',
  admin_nombres: '',
  admin_email: '',
  admin_password: ''
})

const columns = [
  { name: 'name', label: 'Escuela', field: 'name', align: 'left', sortable: true },
  { name: 'subdomain', label: 'Subdominio', field: 'subdomain', align: 'left' },
  { name: 'actions', label: 'Acciones', align: 'center' }
]

const filteredRows = computed(() => {
  if (!search.value) return rows.value
  const term = search.value.toLowerCase()
  return rows.value.filter(r => (r.name && r.name.toLowerCase().includes(term)) || (r.subdomain && r.subdomain.toLowerCase().includes(term)))
})

const fetchRows = async () => {
  loading.value = true
  try {
    const { data } = await api.get('/tenants')
    rows.value = data.data || data
  } catch (error) {
    Notify.create({ type: 'negative', message: 'Error al cargar escuelas' })
  } finally { loading.value = false }
}

const openDialog = (row = null) => {
  if (row) form.value = { ...row }
  else form.value = { id: null, name: '', subdomain: '', email: '', phone: '', status: 'active', admin_nombres: '', admin_email: '', admin_password: '' }
  dialog.value = true
}

const save = async () => {
  saving.value = true
  try {
    if (form.value.id) await api.put(`/tenants/${form.value.id}`, form.value)
    else await api.post('/tenants', form.value)
    Notify.create({ type: 'positive', message: 'Escuela y Administrador creados con éxito' })
    dialog.value = false
    await fetchRows()
  } catch (error) {
    if (error.response?.data?.message) Notify.create({ type: 'negative', message: error.response.data.message })
    else Notify.create({ type: 'negative', message: 'Error al procesar la solicitud' })
  } finally { saving.value = false }
}

const confirmDelete = (row) => {
  Dialog.create({
    title: 'ELIMINAR ESCUELA',
    message: `¿Eliminar permanentemente la escuela ${row.name}? Se perderán todos sus datos.`,
    cancel: true,
    ok: { color: 'negative', label: 'ELIMINAR' }
  }).onOk(async () => {
    try {
      await api.delete(`/tenants/${row.id}`)
      Notify.create({ message: 'Escuela eliminada', color: 'negative' })
      fetchRows()
    } catch (e) { Notify.create({ type: 'negative', message: 'Error al eliminar' }) }
  })
}

onMounted(fetchRows)
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner {
  height: 300px;
  background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1350&q=80');
  position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden;
  .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.95), rgba(13, 71, 161, 0.4)); }
  .hero-content { position: relative; z-index: 2; }
}
.content-wrapper { margin-top: -40px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); border-radius: 28px; }
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.border-bottom { border-bottom: 2px solid #eee; padding-bottom: 8px; margin-bottom: 10px; }
.luxury-input { ::v-deep(.q-field__inner) { border-radius: 16px; } }
</style>
