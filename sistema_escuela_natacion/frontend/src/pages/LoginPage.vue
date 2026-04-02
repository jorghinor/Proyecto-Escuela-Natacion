<template>
  <q-layout view="lHh Lpr lFf">
    <q-page-container>
      <q-page class="login-luxury-bg flex flex-center">
        <!-- Overlay para profundidad -->
        <div class="login-overlay"></div>

        <!-- Card de Login con Glassmorphism -->
        <q-card class="login-glass-card shadow-24 animated zoomIn">
          <q-card-section class="text-center q-pt-xl">
            <q-avatar size="100px" color="white" text-color="primary" class="shadow-10 q-mb-md">
              <q-icon name="waves" size="50px" />
            </q-avatar>
            <div class="text-h4 text-weight-bolder text-white letter-spacing-2 text-shadow">
              AQUA GESTIÓN
            </div>
            <div class="text-subtitle1 text-blue-2 q-mt-sm opacity-80">
              Escuela de Natación de Alto Rendimiento
            </div>
          </q-card-section>

          <q-card-section class="q-px-xl q-pb-xl">
            <q-form @submit.prevent="onSubmit" class="q-gutter-lg">
              <q-input
                v-model="email"
                label="Correo Electrónico"
                type="email"
                outlined
                dark
                color="white"
                label-color="blue-2"
                class="luxury-input-login"
                :rules="[val => !!val || 'Requerido']"
              >
                <template #prepend>
                  <q-icon name="email" color="blue-2" />
                </template>
              </q-input>

              <q-input
                v-model="password"
                label="Contraseña"
                type="password"
                outlined
                dark
                color="white"
                label-color="blue-2"
                class="luxury-input-login"
                :rules="[val => !!val || 'Requerido']"
              >
                <template #prepend>
                  <q-icon name="lock" color="blue-2" />
                </template>
              </q-input>

              <div class="q-mt-xl">
                <q-btn
                  type="submit"
                  unelevated
                  rounded
                  color="white"
                  text-color="primary"
                  label="Iniciar Sesión"
                  class="full-width q-py-md text-weight-bolder hover-scale shadow-8"
                  :loading="loading"
                >
                  <template #loading>
                    <q-spinner-tail class="on-left" />
                    Autenticando...
                  </template>
                </q-btn>
              </div>
            </q-form>

            <div v-if="error" class="text-center q-mt-md">
              <q-badge color="negative" class="q-pa-sm shadow-2">
                <q-icon name="error" class="q-mr-xs" />
                {{ error }}
              </q-badge>
            </div>
          </q-card-section>

          <q-card-section class="text-center text-blue-2 q-pb-md opacity-60 text-caption">
            © 2024 Aqua Gestión v2.0 <br>
            Tecnología de Alto Rendimiento
          </q-card-section>
        </q-card>
      </q-page>
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from 'src/stores/auth-store'
import { Notify } from 'quasar'

const router = useRouter()
const auth = useAuthStore()

const email = ref('admin@escuela.com')
const password = ref('Admin123*')
const loading = ref(false)
const error = ref('')

const onSubmit = async () => {
  loading.value = true
  error.value = ''
  try {
    await auth.login(email.value, password.value)
    await auth.fetchMe()
    Notify.create({
      type: 'positive',
      message: `Bienvenido, ${auth.user?.nombres}`,
      icon: 'verified_user',
      position: 'top'
    })
    router.push({ name: 'dashboard' })
  } catch (err) {
    error.value = 'Acceso denegado. Verifique sus credenciales.'
    Notify.create({
      type: 'negative',
      message: 'Error de autenticación',
      position: 'bottom'
    })
  } finally {
    loading.value = false
  }
}
</script>

<style lang="scss" scoped>
.login-luxury-bg {
  background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
  background-size: cover;
  background-position: center;
  position: relative;
}

.login-overlay {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: linear-gradient(135deg, rgba(26, 35, 126, 0.85) 0%, rgba(13, 71, 161, 0.6) 100%);
}

.login-glass-card {
  width: 450px;
  max-width: 90vw;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(15px);
  border-radius: 40px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  z-index: 10;
}

.luxury-input-login {
  ::v-deep(.q-field__inner) {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
  }
}

.text-shadow {
  text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.letter-spacing-2 {
  letter-spacing: 3px;
}

.opacity-80 { opacity: 0.8; }
.opacity-60 { opacity: 0.6; }

.hover-scale:hover {
  transform: scale(1.02);
  transition: all 0.3s ease;
}

/* Animaciones */
.animated {
  animation-duration: 0.8s;
  animation-fill-mode: both;
}

@keyframes zoomIn {
  from { opacity: 0; transform: scale3d(0.3, 0.3, 0.3); }
  50% { opacity: 1; }
}

.zoomIn {
  animation-name: zoomIn;
}
</style>
