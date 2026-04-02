<template>
  <q-page class="dashboard-luxury">
    <!-- Hero Banner -->
    <div class="hero-banner shadow-10">
      <div class="hero-overlay"></div>
      <div class="hero-content q-px-xl text-white">
        <transition appear enter-active-class="animated zoomIn">
          <div class="text-h2 text-weight-bolder letter-spacing-2 text-shadow q-mb-md">
            CONTROL DE USUARIOS
            <div class="text-h4 text-weight-light q-mt-sm opacity-80">Gestión de Roles y Accesos del Personal</div>
          </div>
        </transition>
        <div class="q-mt-xl row q-gutter-md">
          <q-btn
            unelevated
            rounded
            color="white"
            text-color="primary"
            label="Registrar Nuevo Usuario"
            icon="person_add"
            class="hover-scale shadow-8 text-weight-bold btn-action-hero"
            @click="openDialog()"
          />
        </div>
      </div>
    </div>

    <div class="q-px-xl q-pb-xl content-wrapper">
      <q-card class="glass-card shadow-24 no-border overflow-hidden">
        <q-card-section class="bg-white q-pa-lg row items-center">
          <div class="text-h6 text-primary text-weight-bold">Personal Registrado</div>
          <q-space />
          <q-input v-model="search" placeholder="Buscar por nombre o email..." dense outlined class="luxury-input" style="width: 300px">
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

          <template #body-cell-nombres="props">
            <q-td :props="props">
              <div class="row items-center no-wrap">
                <q-avatar size="40px" :color="props.row.role?.nombre === 'Administrador' ? 'indigo-10' : 'blue-6'" text-color="white" class="q-mr-md shadow-2">
                  {{ props.row.nombres ? props.row.nombres.charAt(0) : 'U' }}
                </q-avatar>
                <div>
                  <div class="text-weight-bolder text-primary">{{ props.row.nombres }} {{ props.row.apellidos }}</div>
                  <div class="text-caption text-grey-6">{{ props.row.email }}</div>
                </div>
              </div>
            </q-td>
          </template>

          <template #body-cell-rol="props">
            <q-td :props="props">
              <q-badge :color="props.row.role?.nombre === 'Administrador' ? 'deep-purple-9' : 'teal-7'" rounded class="q-px-md q-py-xs text-weight-bold shadow-1">
                {{ props.row.role?.nombre || 'Sin Rol' }}
              </q-badge>
            </q-td>
          </template>

          <template #body-cell-activo="props">
            <q-td :props="props">
              <q-toggle v-model="props.row.activo" color="positive" @update:model-value="toggleStatus(props.row)" />
            </q-td>
          </template>

          <template #body-cell-accion="props">
            <q-td :props="props" class="q-gutter-xs">
              <q-btn flat round color="primary" icon="edit" size="sm" @click="openDialog(props.row)" class="hover-scale" />
              <q-btn flat round color="negative" icon="delete" size="sm" @click="confirmDelete(props.row)" class="hover-scale" />
            </q-td>
          </template>
        </q-table>
      </q-card>
    </div>

    <q-dialog v-model="dialog" persistent transition-show="scale" transition-hide="scale">
      <q-card style="min-width: 500px; border-radius: 28px" class="glass-card shadow-24">
        <q-card-section class="bg-gradient-header text-white row items-center q-pa-lg">
          <div class="text-h5 text-weight-bold">
            <q-icon :name="form.id ? 'manage_accounts' : 'person_add'" class="q-mr-sm" size="md" />
            {{ form.id ? 'Editar Perfil' : 'Nuevo Usuario' }}
          </div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section class="q-pa-xl">
          <div class="row q-col-gutter-lg">
            <div class="col-12 col-sm-6">
              <q-input v-model="form.nombres" label="Nombres" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.apellidos" label="Apellidos" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12">
              <q-input v-model="form.email" label="Correo Electrónico" type="email" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-select v-model="form.rol_id" :options="roles" option-label="nombre" option-value="id" emit-value map-options label="Asignar Rol" outlined stack-label class="luxury-input" :rules="[val => !!val || 'Requerido']" />
            </div>
            <div class="col-12 col-sm-6">
              <q-input v-model="form.telefono" label="Teléfono" outlined stack-label class="luxury-input" />
            </div>
            <div class="col-12">
              <q-input v-model="form.password" :label="form.id ? 'Nueva Contraseña (opcional)' : 'Contraseña'" type="password" outlined stack-label class="luxury-input" :rules="[val => form.id || (!!val && val.length >= 8) || 'Mínimo 8 caracteres']" />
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
import { onMounted, ref, computed } from 'vue'
import { api } from 'src/boot/axios'
import { Notify, Dialog } from 'quasar'

const rows = ref([])
const roles = ref([])
const loading = ref(false)
const saving = ref(false)
const dialog = ref(false)
const search = ref('')

const form = ref({ id: null, nombres: '', apellidos: '', email: '', password: '', rol_id: null, telefono: '', activo: true })

const columns = [
  { name: 'nombres', label: 'Nombre Completo', field: 'nombres', align: 'left', sortable: true },
  { name: 'rol', label: 'Rol / Permisos', field: (r) => r.role?.nombre, align: 'left', sortable: true },
  { name: 'activo', label: 'Acceso', field: 'activo', align: 'center' },
  { name: 'accion', label: 'Acciones', field: 'accion', align: 'center' }
]

const filteredRows = computed(() => {
  if (!search.value) return rows.value
  const term = search.value.toLowerCase()
  return rows.value.filter(r =>
    (r.nombres && r.nombres.toLowerCase().includes(term)) ||
    (r.email && r.email.toLowerCase().includes(term))
  )
})

const fetchRows = async () => {
  loading.value = true
  try {
    const { data } = await api.get('/usuarios')
    rows.value = data.data || data
  } catch (error) {
    Notify.create({ type: 'negative', message: 'Error al cargar usuarios' })
  } finally { loading.value = false }
}

const fetchRoles = async () => {
  try {
    const { data } = await api.get('/roles')
    roles.value = data
  } catch (error) {
    Notify.create({ type: 'negative', message: 'Error al cargar roles' })
  }
}

const openDialog = (row = null) => {
  if (row) form.value = { ...row, password: '' }
  else form.value = { id: null, nombres: '', apellidos: '', email: '', password: '', rol_id: null, telefono: '', activo: true }
  dialog.value = true
}

const save = async () => {
  saving.value = true
  try {
    if (form.value.id) {
      await api.put(`/usuarios/${form.value.id}`, form.value)
    } else {
      await api.post('/usuarios', form.value)
    }

    Notify.create({ type: 'positive', message: 'Operación exitosa' })
    dialog.value = false
    await fetchRows()
  } catch (error) {
    if (error.response && error.response.status === 422) {
      const errors = error.response.data.errors
      Object.keys(errors).forEach(key => {
        errors[key].forEach(msg => Notify.create({ type: 'negative', message: msg }))
      })
    } else {
      Notify.create({ type: 'negative', message: 'Error al guardar usuario' })
    }
  } finally { saving.value = false }
}

const toggleStatus = async (row) => {
  try {
    await api.put(`/usuarios/${row.id}`, { activo: row.activo })
    Notify.create({ type: 'info', message: `Acceso ${row.activo ? 'activado' : 'desactivado'}` })
  } catch (e) {
    row.activo = !row.activo
    Notify.create({ type: 'negative', message: 'No se pudo cambiar el estado' })
  }
}

const confirmDelete = (row) => {
  Dialog.create({
    title: '<span class="text-negative">ELIMINAR ACCESO</span>',
    message: `¿Eliminar permanentemente a <b>${row.nombres}</b>?`,
    html: true, cancel: true, ok: { color: 'negative', label: 'ELIMINAR' }
  }).onOk(async () => {
    try {
      await api.delete(`/usuarios/${row.id}`)
      Notify.create({ message: 'Usuario eliminado', color: 'negative' })
      fetchRows()
    } catch (error) {
      Notify.create({ type: 'negative', message: 'Error al eliminar usuario' })
    }
  })
}

onMounted(() => { fetchRows(); fetchRoles() })
</script>

<style lang="scss" scoped>
.dashboard-luxury { background: #f8fafc; }
.hero-banner {
  height: 350px;
  background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
  background-attachment: fixed; background-position: center; background-size: cover;
  position: relative; display: flex; align-items: center; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px; overflow: hidden;
  .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to right, rgba(26, 35, 126, 0.95), rgba(13, 71, 161, 0.4)); }
  .hero-content { position: relative; z-index: 2; }
}
.content-wrapper { margin-top: -40px; z-index: 10; position: relative; }
.glass-card { background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); border-radius: 28px; border: 1px solid rgba(255, 255, 255, 0.3); }
.luxury-table {
  ::v-deep(.q-table__th) { font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 1.5px; color: #1a237e; background: #f8fafc; padding: 16px; }
  ::v-deep(.q-tr:hover) { background: #f0f7ff !important; }
}
.bg-gradient-header { background: linear-gradient(135deg, #1A237E 0%, #311B92 100%) !important; }
.luxury-input { ::v-deep(.q-field__inner) { border-radius: 16px; } }
</style>
