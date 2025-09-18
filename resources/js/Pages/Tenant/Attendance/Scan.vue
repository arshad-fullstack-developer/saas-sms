<template>
  <TenantLayout :currentDomain="currentDomain">
    <div class="max-w-5xl mx-auto px-6 py-8 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Scan Attendance</h1>
        <div class="space-x-3">
          <Link :href="route('tenant.attendance.index', { domain: currentDomain })" class="px-3 py-2 rounded-lg border text-slate-700 hover:bg-slate-50">Back</Link>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-indigo-100">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8V6a3 3 0 013-3h2m8 0h2a3 3 0 013 3v2M3 16v2a3 3 0 003 3h2m8 0h2a3 3 0 003-3v-2M8 12h.01M12 12h.01M16 12h.01" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Camera Scanner</h2>
            </div>
            <div class="flex items-center space-x-2">
              <select v-model="selectedDeviceId" class="select select-bordered select-sm">
                <option v-for="d in devices" :key="d.deviceId" :value="d.deviceId">{{ d.label || 'Camera' }}</option>
              </select>
              <button @click="toggleTorch" class="btn btn-sm" :disabled="!torchSupported">{{ torchOn ? 'Torch Off' : 'Torch On' }}</button>
            </div>
          </div>

          <div class="p-6">
            <div class="aspect-video bg-slate-100 rounded-xl overflow-hidden relative">
              <video ref="video" autoplay muted playsinline class="w-full h-full object-cover"></video>
              <canvas ref="canvas" class="hidden"></canvas>
            </div>
            <p class="mt-3 text-sm text-slate-500">Point the camera at the QR code on the student's ID card. Scans auto-submit.</p>
            <div v-if="envWarning" class="mt-3 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded px-3 py-2">
              {{ envWarning }}
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-lg font-semibold text-slate-800">Last Scan</h2>
          </div>
          <div class="p-6 space-y-3">
            <div v-if="lastError" class="alert alert-error text-sm whitespace-pre-wrap">{{ lastError }}</div>
            <div v-if="lastResult" class="rounded-lg border p-4">
              <div class="text-xs text-slate-500">Payload</div>
              <pre class="text-xs whitespace-pre-wrap">{{ lastResult }}</pre>
            </div>
            <button type="button" @click="stopScanner" class="btn btn-ghost btn-sm">Stop</button>
            <button type="button" @click="startScanner" class="btn btn-primary btn-sm">Start</button>
          </div>
        </div>
      </div>
    </div>
  </TenantLayout>
  
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, computed, watch } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  currentDomain: String,
})

const currentDomain = computed(() => props.currentDomain)

const video = ref(null)
const canvas = ref(null)
const stream = ref(null)
const devices = ref([])
const selectedDeviceId = ref('')
const torchSupported = ref(false)
const torchOn = ref(false)
const scanning = ref(false)
const lastResult = ref('')
const lastError = ref('')
const envWarning = ref('')

let decodeInterval = null

async function enumerateCameras() {
  try {
    const list = await navigator.mediaDevices.enumerateDevices()
    devices.value = list.filter(d => d.kind === 'videoinput')
    if (!selectedDeviceId.value && devices.value.length) {
      selectedDeviceId.value = devices.value[0].deviceId
    }
  } catch (e) {
    lastError.value = 'Cannot access camera devices.'
  }
}

async function startScanner() {
  try {
    await stopScanner()
    lastError.value = ''
    // Feature checks
    if (!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia)) {
      throw new Error('Camera API not available in this browser.')
    }
    const constraints = {
      video: selectedDeviceId.value
        ? { deviceId: { exact: selectedDeviceId.value } }
        : { facingMode: { ideal: 'environment' } },
      audio: false,
    }
    const s = await navigator.mediaDevices.getUserMedia(constraints)
    stream.value = s
    video.value.srcObject = s
    await video.value.play()

    // Torch capability
    const track = s.getVideoTracks()[0]
    const capabilities = track.getCapabilities?.() || {}
    torchSupported.value = !!capabilities.torch

    if (decodeInterval) clearInterval(decodeInterval)
    scanning.value = true
    decodeInterval = setInterval(decodeFrame, 400)
    // Refresh device list after permission granted
    await enumerateCameras()
  } catch (e) {
    const name = e && e.name ? e.name : 'Error'
    const msg = e && e.message ? e.message : String(e)
    if (name === 'NotAllowedError') {
      lastError.value = 'Camera permission was denied. Please allow camera access and try again.'
    } else if (name === 'NotFoundError' || name === 'OverconstrainedError') {
      lastError.value = 'No suitable camera found. Try switching devices or check system camera settings.'
    } else if (name === 'NotReadableError') {
      lastError.value = 'Camera is in use by another application. Close other apps using the camera and retry.'
    } else {
      lastError.value = `${name}: ${msg}`
    }
  }
}

async function stopScanner() {
  scanning.value = false
  if (decodeInterval) {
    clearInterval(decodeInterval)
    decodeInterval = null
  }
  if (stream.value) {
    stream.value.getTracks().forEach(t => t.stop())
    stream.value = null
  }
}

function toggleTorch() {
  try {
    const track = stream.value?.getVideoTracks?.()[0]
    if (!track) return
    torchOn.value = !torchOn.value
    track.applyConstraints({ advanced: [{ torch: torchOn.value }] })
  } catch (e) {
    // ignore
  }
}

async function decodeFrame() {
  if (!video.value || !canvas.value) return
  const ctx = canvas.value.getContext('2d')
  canvas.value.width = video.value.videoWidth
  canvas.value.height = video.value.videoHeight
  ctx.drawImage(video.value, 0, 0, canvas.value.width, canvas.value.height)
  try {
    const cdn = await import(/* @vite-ignore */ 'https://esm.sh/jsqr@1.4.0')
    const jsQR = cdn.default || cdn
    const imageData = ctx.getImageData(0, 0, canvas.value.width, canvas.value.height)
    const code = jsQR(imageData.data, imageData.width, imageData.height)
    if (code && code.data) {
      await stopScanner()
      lastResult.value = code.data
      // POST to backend
      router.post(route('tenant.attendance.scan.store', { domain: currentDomain.value }), { payload: code.data }, {
        onSuccess: () => {
          // Redirect back to index after marking
          router.visit(route('tenant.attendance.index', { domain: currentDomain.value }))
        },
        onError: (errors) => {
          lastError.value = errors.payload || 'Failed to record attendance.'
          // Restart scanning after a short delay
          setTimeout(startScanner, 1200)
        }
      })
    }
  } catch (e) {
    // loading error; show once
    if (!lastError.value) lastError.value = 'QR library failed to load.'
  }
}

onMounted(async () => {
  if (!window.isSecureContext && !/^https?:\/\/(localhost|127\.0\.0\.1)/i.test(window.location.href)) {
    envWarning.value = 'Camera access requires a secure origin (HTTPS) or localhost. Please use https:// or run on localhost.'
  }
  await enumerateCameras()
})

onBeforeUnmount(stopScanner)

watch(selectedDeviceId, async () => {
  lastError.value = ''
  if (scanning.value) {
    await startScanner()
  }
})
</script>

<style scoped>
.select { border-color: #e2e8f0; }
.btn-primary { background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark)); color: #fff; }
</style>


