<template>
  <q-page class="q-pa-md flex flex-center">
    <q-card class="q-pa-md" style="max-width: 520px; width: 100%;">
      <q-card-section>
        <div class="text-h6 text-weight-bold">Acceso restringido</div>
        <div class="text-subtitle2 text-grey-7 q-mt-xs">
          No tienes permisos para ver esta seccion.
        </div>
      </q-card-section>
      <q-card-actions align="right">
        <q-btn color="primary" label="Volver al dashboard" @click="goDashboard" />
      </q-card-actions>
    </q-card>
  </q-page>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const goDashboard = () => {
  router.push({ name: 'dashboard' })
}
</script>
