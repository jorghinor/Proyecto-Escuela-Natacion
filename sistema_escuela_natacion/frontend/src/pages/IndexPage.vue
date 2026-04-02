<template>
  <q-page class="landing-page v-aurora-bg">

    <!-- ELEMENTOS DE PARALLAX FLOTANTES -->
    <div class="v-blob blob-1"></div>
    <div class="v-blob blob-2"></div>
    <div class="v-blob blob-3"></div>

    <!-- 1. HERO SECTION (BANNER CON VIDEO Y TEXTO SIEMPRE VISIBLE) -->
    <section class="hero-section relative-position overflow-hidden">
      <!-- Capa de Video -->
      <div class="video-container">
        <video autoplay loop muted playsinline class="video-bg">
          <source src="/videos/banner.mp4" type="video/mp4">
          <source src="https://assets.mixkit.co/videos/preview/mixkit-underwater-view-of-a-pool-with-blue-water-4330-large.mp4" type="video/mp4">
        </video>
      </div>

      <!-- Overlay de Degradado Vibrante -->
      <div class="hero-v-overlay"></div>

      <!-- CONTENIDO DEL BANNER (Forzado al frente) -->
      <div class="absolute-center full-width text-center" style="z-index: 999; padding: 0 20px;">
        <div class="hero-content text-white q-mx-auto" style="max-width: 1000px">
          <transition appear enter-active-class="animated jackInTheBox">
            <div class="text-h2 text-weight-bolder letter-spacing-custom text-white q-mb-md" style="line-height: 1.1; text-shadow: 0 10px 30px rgba(0,0,0,0.8)">
              SISTEMA INTEGRAL DE <br>
              <span class="text-v-accent">GESTIÓN ACUÁTICA</span>
            </div>
          </transition>

          <transition appear enter-active-class="animated fadeInUp delay-1s">
            <div class="text-h5 text-weight-light text-cyan-1 q-mb-xl opacity-90" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5)">
              Potencia tu escuela con tecnología de alto rendimiento.
            </div>
          </transition>

          <div class="v-search-box q-mx-auto shadow-vivid">
            <q-input v-model="searchSubdomain" placeholder="Escribe el nombre de tu escuela..." dark borderless class="q-px-lg" @keyup.enter="goToSchool">
              <template v-slot:append>
                <q-btn unelevated rounded color="v-accent" text-color="white" label="ENTRAR AHORA" class="text-weight-bolder q-px-xl v-btn-pulse" @click="goToSchool" />
              </template>
            </q-input>
          </div>
        </div>
      </div>

      <!-- ONDA ANIMADA -->
      <div class="v-ocean">
        <div class="v-wave"></div>
        <div class="v-wave"></div>
      </div>
    </section>

    <!-- 2. CARACTERÍSTICAS -->
    <section class="features-section q-py-xl relative-position z-top">
      <div class="container q-mx-auto">
        <div class="text-center q-mb-xl">
          <div class="text-h2 text-weight-bolder text-white text-shadow-vivid">Poder Sin Límites</div>
        </div>
        <div class="row q-col-gutter-xl q-px-md">
          <div v-for="(f, i) in features" :key="i" class="col-12 col-md-4">
            <q-card class="v-feature-card q-pa-xl hover-v-float">
              <div class="v-icon-container q-mb-lg" :style="{ background: f.gradient }">
                <q-icon :name="f.icon" size="50px" color="white" />
              </div>
              <div class="text-h5 text-weight-bolder text-white q-mb-md">{{ f.title }}</div>
              <p class="text-body1 text-grey-3">{{ f.desc }}</p>
            </q-card>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. SECCIÓN PARALLAX INTERMEDIA -->
    <section class="v-parallax-divider">
      <div class="v-parallax-content flex flex-center">
        <div class="text-h2 text-weight-bolder text-white text-center q-pa-md text-shadow-vivid">
          EFICIENCIA QUE FLUYE
        </div>
      </div>
    </section>

    <!-- 4. TESTIMONIOS -->
    <section class="testimonials-vivid q-py-xl relative-position z-top">
      <div class="container q-mx-auto">
        <q-carousel v-model="activeSlide" transition-prev="fade" transition-next="fade" swipeable animated control-color="v-accent" arrows padding height="400px" class="bg-transparent">
          <q-carousel-slide v-for="(t, i) in testimonials" :key="i" :name="i" class="flex flex-center">
            <div class="v-testimonial-card q-pa-xl text-center">
              <div class="text-h4 text-white text-weight-light italic q-mb-md">"{{ t.text }}"</div>
              <div class="text-h6 text-v-accent text-weight-bold">{{ t.author }}</div>
              <div class="text-overline text-grey-4">{{ t.school }}</div>
            </div>
          </q-carousel-slide>
        </q-carousel>
      </div>
    </section>

    <!-- 5. CONTACTO -->
    <section class="v-contact-section q-py-xl relative-position z-top">
      <div class="container q-mx-auto row q-col-gutter-xl q-px-md items-center">
        <div class="col-12 col-md-6">
          <q-card class="v-glass-form q-pa-xl">
            <div class="text-h3 text-weight-bolder text-white q-mb-xl">Contáctanos</div>
            <q-form @submit="submitContact" class="q-gutter-y-lg">
              <q-input v-model="contact.name" label="Nombre" dark standout="bg-v-accent" />
              <q-input v-model="contact.email" label="Correo" type="email" dark standout="bg-v-accent" />
              <q-input v-model="contact.message" label="Mensaje" type="textarea" dark standout="bg-v-accent" />
              <q-btn type="submit" label="ENVIAR" color="v-accent" text-color="white" rounded unelevated size="xl" class="full-width text-weight-bolder v-btn-glow" :loading="loadingContact" />
            </q-form>
          </q-card>
        </div>
        <div class="col-12 col-md-6 text-center text-md-left q-pa-xl text-white">
          <div class="text-h2 text-weight-bolder q-mb-md">Suscríbete</div>
          <p class="text-h6 opacity-80">Recibe consejos de gestión deportiva.</p>
          <div class="v-newsletter-box">
            <q-input v-model="emailSub" placeholder="Tu email..." dark borderless class="q-px-lg">
              <template v-slot:append>
                <q-btn icon="bolt" color="v-accent" round unelevated @click="submitSubscribe" :loading="loadingSub" />
              </template>
            </q-input>
          </div>
        </div>
      </div>
    </section>

    <footer class="v-footer q-pa-xl text-center text-white opacity-50">
      <p>© 2024 TODOS LOS DERECHOS RESERVADOS.</p>
    </footer>

  </q-page>
</template>

<script setup>
import { ref } from 'vue'
import { api } from 'src/boot/axios'
import { Notify } from 'quasar'

const searchSubdomain = ref('')
const activeSlide = ref(0)
const emailSub = ref('')
const contact = ref({ name: '', email: '', message: '' })
const loadingContact = ref(false)
const loadingSub = ref(false)

const features = [
  { title: 'Multi-Tenant', icon: 'hub', gradient: 'linear-gradient(135deg, #6200ea, #ff00ff)', desc: 'Datos aislados para cada escuela.' },
  { title: 'Analítica', icon: 'insights', gradient: 'linear-gradient(135deg, #00e5ff, #00b8d4)', desc: 'Dashboards dinámicos en tiempo real.' },
  { title: 'Automatización', icon: 'bolt', gradient: 'linear-gradient(135deg, #ffab00, #ff6d00)', desc: 'Pagos y recibos con un solo clic.' }
]

const testimonials = [
  { text: 'La mejor herramienta para nuestro centro acuático.', author: 'Ing. Javier Solís', school: 'Acuática Pro' },
  { text: 'Interfaz moderna y muy eficiente.', author: 'Lic. Martha Ruiz', school: 'Swim & Life' }
]

const goToSchool = () => {
  if (!searchSubdomain.value) { Notify.create({ message: 'Escribe el nombre de tu escuela', color: 'negative' }); return; }
  window.location.href = `${window.location.protocol}//${searchSubdomain.value}.${window.location.host}/#/login`;
}

const submitContact = async () => {
  loadingContact.value = true
  try {
    await api.post('/landing/contacto', contact.value)
    Notify.create({ message: 'Enviado', color: 'v-accent' })
    contact.value = { name: '', email: '', message: '' }
  } catch (e) { Notify.create({ message: 'Error', color: 'negative' }) }
  finally { loadingContact.value = false }
}

const submitSubscribe = async () => {
  if (!emailSub.value) return
  loadingSub.value = true
  try {
    await api.post('/landing/suscribirse', { email: emailSub.value })
    Notify.create({ message: 'Suscrito', color: 'v-accent' })
    emailSub.value = ''
  } catch (e) { Notify.create({ message: 'Error', color: 'negative' }) }
  finally { loadingSub.value = false }
}
</script>

<style lang="scss" scoped>
$v-accent: #ff00ff;
$v-cyan: #00e5ff;

.text-v-accent { color: $v-accent; }
.v-aurora-bg {
  background: linear-gradient(-45deg, #0a0a1a, #1a237e, #4a148c, #006064);
  background-size: 400% 400%;
  animation: auroraFlow 20s ease infinite;
}
@keyframes auroraFlow { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }

.v-blob { position: fixed; border-radius: 50%; filter: blur(80px); opacity: 0.15; z-index: 0; pointer-events: none; }
.blob-1 { width: 500px; height: 500px; background: $v-accent; top: -100px; left: -100px; }
.blob-2 { width: 400px; height: 400px; background: $v-cyan; bottom: -50px; right: -50px; }

.hero-section {
  height: 100vh;
  .video-container { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0;
    .video-bg { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.5); } }
  .hero-v-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle, transparent 20%, #0a0a1a 100%); z-index: 1; }
}

.text-shadow-vivid { text-shadow: 0 0 30px rgba(255, 0, 255, 0.4); }
.letter-spacing-custom { letter-spacing: 5px; }

.v-search-box { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(25px); border: 2px solid rgba(255, 255, 255, 0.1); border-radius: 80px; max-width: 750px; padding: 12px; }

.v-feature-card { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 40px; }
.hover-v-float:hover { transform: translateY(-20px); border-color: $v-cyan; }

.v-parallax-divider { height: 400px; background-image: url('https://images.unsplash.com/photo-1519315901367-f34ff9154487?q=80&w=1950'); background-attachment: fixed; background-position: center; background-size: cover; position: relative;
  &::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(10,10,26,0.7); }
}

.v-testimonial-card { max-width: 800px; background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(15px); border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.05); }

.v-glass-form { background: rgba(10, 10, 30, 0.7); backdrop-filter: blur(40px); border-radius: 50px; border: 1px solid rgba($v-cyan, 0.2); }
.v-newsletter-box { background: rgba(255, 255, 255, 0.05); border-radius: 60px; border: 1px solid rgba(255, 255, 255, 0.1); padding: 10px; }

.v-ocean { height: 10%; width: 100%; position: absolute; bottom: 0; left: 0; z-index: 2; }
.v-wave { background: url(https://s3-us-west-2.amazonaws.com/s.cdpn.io/85486/wave.svg) repeat-x; position: absolute; top: -198px; width: 6400px; height: 198px; animation: wave 15s infinite linear; }
@keyframes wave { from { margin-left: 0; } to { margin-left: -1600px; } }

.v-footer { background: #050505; border-top: 1px solid rgba(255, 255, 255, 0.05); }
</style>
