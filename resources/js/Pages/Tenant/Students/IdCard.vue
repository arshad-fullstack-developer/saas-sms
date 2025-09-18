<template>
  <TenantLayout :currentDomain="currentDomain">
    <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Student ID Card</h1>
        <div class="space-x-3">
          <Link :href="route('tenant.students.show', { domain: currentDomain, student: student.id })" class="px-3 py-2 rounded-lg border text-slate-700 hover:bg-slate-50">Back</Link>
          <button @click="printCard" class="px-3 py-2 rounded-lg text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">Print</button>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 print:grid print:grid-cols-2 print:gap-0">
        <!-- Front Side (match screenshot, themed) -->
        <div class="id-card id-card--front">
          <div class="decor decor-top"></div>
          <div class="decor decor-bottom"></div>
          <div class="pattern"></div>
          <div class="card-front__header">
            <div class="card-front__brand">
              <div v-if="schoolLogoUrl" class="brand-image">
                <img :src="schoolLogoUrl" alt="School Logo" class="w-full h-full object-contain" />
              </div>
              <div v-else class="brand-fallback">{{ schoolInitials }}</div>
            </div>
            <div class="card-front__title">
              <div class="school">{{ displaySchoolName }}</div>
              <div class="tagline">SCHOOL TAGLINE</div>
            </div>
          </div>

          <div class="card-front__photo">
            <div class="photo-rect">
              <img v-if="student.photo" :src="`/storage/${student.photo}`" alt="Photo"
                   class="w-full h-full object-cover" />
              <div v-else class="w-full h-full flex items-center justify-center text-2xl font-bold text-slate-500">{{ initials }}</div>
            </div>
          </div>

          <div class="card-front__name">{{ fullName }}</div>
          <div class="card-front__role">STUDENT</div>

          <div class="card-front__contacts">
            <div class="row"><span>ID :</span><b>{{ student.student_id || student.id }}</b></div>
            <div class="row"><span>Email :</span><b>{{ student.email || 'N/A' }}</b></div>
            <div class="row"><span>Phone :</span><b>{{ student.phone || emergencyPhone }}</b></div>
          </div>

          <div class="id-card__bottombar">{{ bottomAddress }}</div>
        </div>

        <!-- Back Side -->
        <div class="id-card id-card--back">
          <div class="decor decor-top"></div>
          <div class="decor decor-bottom"></div>
          <div class="pattern"></div>
          <div class="card-back__qr">
            <div class="qrbox">
              <canvas ref="qrCanvas" class="rounded"></canvas>
            </div>
            <div class="qr-label">{{ displaySchoolName }}</div>
          </div>

          <div class="card-back__content">
            <div class="terms-title">Term & Conditions</div>
            <p class="terms-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat.
            </p>

            <div class="social">
              <span>©</span>
              <span>youraccount</span>
            </div>

            <div class="id-card__dates">
              <div><span>Joined</span><b>{{ formatDate(student.admission_date || student.created_at) }}</b></div>
              <div><span>Expires</span><b>{{ expireDate }}</b></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </TenantLayout>
  
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  student: Object,
  qrPayload: String,
  currentDomain: String,
  school: { type: Object, default: () => ({}) },
  theme: { type: Object, default: () => ({ primary: 'var(--primary-color)', primaryDark: 'var(--primary-color-dark)' }) }
})

const currentDomain = computed(() => props.currentDomain)
const fullName = computed(() => (props.student.full_name || `${props.student.first_name} ${props.student.last_name}`))
const initials = computed(() => fullName.value.split(' ').map(p => p[0]).join('').slice(0,2).toUpperCase())
const schoolName = 'Your School Name'
// Allow passing optional school info from backend later
const school = computed(() => props.school || {})
const displaySchoolName = computed(() => school.value.name || schoolName)
const schoolLogoUrl = computed(() => school.value.logo_url || null)
const schoolInitials = computed(() => String(displaySchoolName.value).split(' ').map(p=>p[0]).join('').slice(0,3).toUpperCase())
const fatherName = computed(() => props.student.guardians && props.student.guardians[0] ? `${props.student.guardians[0].first_name} ${props.student.guardians[0].last_name}` : null)
const emergencyPhone = computed(() => props.student.guardians && props.student.guardians[0]?.phone ? props.student.guardians[0].phone : (props.student.phone || '000-000-000'))
const primaryColor = computed(() => props.theme?.primary || 'var(--primary-color)')
const primaryColorDark = computed(() => props.theme?.primaryDark || 'var(--primary-color-dark)')

const qrCanvas = ref(null)

const printCard = () => {
  window.print()
}

onMounted(async () => {
  // Import QRCode from CDN only, avoiding local package resolution
  try {
    const cdnMod = await import(/* @vite-ignore */ 'https://esm.sh/qrcode@1')
    const QRCode = cdnMod.default || cdnMod
    await QRCode.toCanvas(qrCanvas.value, props.qrPayload, { width: 192, margin: 1 })
  } catch (err) {
    // If library not available, render payload text placeholder
    const ctx = qrCanvas.value.getContext('2d')
    qrCanvas.value.width = 300
    qrCanvas.value.height = 300
    ctx.fillStyle = '#f1f5f9'
    ctx.fillRect(0,0,300,300)
    ctx.fillStyle = '#0f172a'
    ctx.font = '14px monospace'
    ctx.fillText('QR unavailable', 90, 140)
  }
})

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString()
}

const bottomAddress = computed(() => `${(props.student && props.student.address) ? props.student.address : ''}`.slice(0, 96))
const expireDate = computed(() => {
  // 1 year from admission/created
  const base = new Date(props.student.admission_date || props.student.created_at || new Date())
  base.setFullYear(base.getFullYear() + 1)
  return base.toLocaleDateString()
})
</script>

<style>
@media print {
  .print\:block { display: block; }
  .print\:shadow-none { box-shadow: none !important; }
  .print\:border { border: 1px solid #e2e8f0 !important; }
  .print\:rounded-none { border-radius: 0 !important; }
}

.id-card {
  width: 340px;
  height: 540px; /* generous for print readability */
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 10px 25px rgba(2,6,23,0.08);
  margin: 0 auto;
}

.id-card--front { position: relative; }
.id-card--back { position: relative; }

.decor { position: absolute; left: 0; right: 0; height: 70px; z-index: 0; }
.decor-top { top: 0; background: radial-gradient(120px 60px at 20px -10px, rgba(99,102,241,0.9), rgba(99,102,241,0.2) 60%, transparent 61%), radial-gradient(160px 80px at calc(100% - 10px) -16px, rgba(139,92,246,0.85), rgba(139,92,246,0.15) 60%, transparent 61%); }
.decor-bottom { bottom: 0; background: radial-gradient(160px 90px at 12px calc(100% + 10px), rgba(99,102,241,0.9), rgba(99,102,241,0.15) 60%, transparent 61%), radial-gradient(120px 70px at calc(100% - 16px) calc(100% + 10px), rgba(139,92,246,0.85), rgba(139,92,246,0.12) 60%, transparent 61%); }
.pattern { position: absolute; inset: 0; background-image: radial-gradient(circle at center, rgba(15,23,42,0.04) 1px, transparent 1px); background-size: 14px 14px; z-index: 0; }

.id-card__bottombar { background: linear-gradient(90deg, #6366f1, #8b5cf6); color: #fff; font-size: 11px; text-align: center; padding: 10px 12px; position: absolute; bottom: 0; left: 0; right: 0; white-space: normal; word-break: break-word; }

/* Front specifics */
.card-front__header { display: flex; align-items: center; justify-content: space-between; padding: 16px; }
.card-front__logo { color: #6366f1; font-weight: 900; line-height: 1; text-align: left; }
.card-front__brand { display: flex; align-items: center; gap: 8px; }
.brand-image { width: 42px; height: 42px; border-radius: 10px; overflow: hidden; background: #fff; box-shadow: 0 4px 10px rgba(2,6,23,0.08); border: 1px solid #e2e8f0; }
.brand-fallback { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 900; background: linear-gradient(135deg, #6366f1, #8b5cf6); }
.card-front__title { text-align: right; }
.card-front__title .school { font-weight: 900; font-size: 18px; color: #0f172a; letter-spacing: 0.5px; }
.card-front__title .tagline { font-size: 11px; color: #64748b; letter-spacing: 3px; margin-top: 2px; }
.card-front__photo { display: flex; justify-content: center; padding: 10px 16px; }
.photo-rect { width: 210px; height: 155px; border-radius: 14px; overflow: hidden; border: 6px solid #e2e8f0; background: #f8fafc; box-shadow: 0 6px 18px rgba(2,6,23,0.08); }
.card-front__name { text-align: center; margin-top: 12px; font-weight: 900; color: #0f172a; font-size: 22px; letter-spacing: 0.5px; }
.card-front__role { text-align: center; color: #6366f1; font-weight: 900; margin-top: 2px; }
.card-front__contacts { padding: 12px 20px 48px 20px; display: grid; gap: 6px; font-size: 12px; }
.card-front__contacts .row { display: flex; justify-content: center; gap: 6px; color: #475569; }
.card-front__contacts .row b { color: #0f172a; }

/* Back specifics */
.card-back__qr { padding: 16px; text-align: center; }
.qrbox { display: inline-flex; padding: 14px; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; }
.card-back__qr .qr-label { margin-top: 8px; font-weight: 800; color: #0f172a; }
.card-back__content { padding: 10px 16px 16px 16px; text-align: center; }
.terms-title { font-weight: 800; color: #0f172a; margin-top: 6px; }
.terms-text { font-size: 12px; color: #475569; line-height: 1.4; margin-top: 4px; }
.social { margin-top: 10px; display: flex; gap: 8px; align-items: center; justify-content: center; color: #334155; font-size: 12px; }

/* Improve print color fidelity */
:root { print-color-adjust: exact; -webkit-print-color-adjust: exact; }

.id-card__header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 14px;
  background: linear-gradient(135deg, var(--primary-color-10), #ffffff);
}

.id-card__brand {}
.id-card__school { font-weight: 800; color: #0f172a; margin: 0; }
.id-card__subtitle { font-size: 11px; color: #64748b; margin: 2px 0 0 0; }
.id-card__badge { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark)); }

.id-card__wave { height: 48px; }

.id-card__body { padding: 14px; }
.id-card__row { display: grid; grid-template-columns: 84px 1fr; gap: 12px; align-items: center; }
.id-card__photo { width: 84px; height: 104px; border-radius: 12px; overflow: hidden; background: #f1f5f9; border: 1px solid #e2e8f0; }
.id-card__main {}
.id-card__name { font-weight: 800; color: #0f172a; margin: 0; font-size: 16px; }
.id-card__meta { color: #475569; font-size: 12px; margin-top: 2px; }

.id-card__grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px; }
.id-card__field { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 10px; padding: 8px 10px; font-size: 11px; color: #64748b; }
.id-card__field span { display: block; }
.id-card__field b { display: block; font-weight: 700; color: #0f172a; margin-top: 2px; font-size: 12px; }

.id-card__footer { text-align: center; font-size: 10px; color: #64748b; padding: 10px 12px; border-top: 1px dashed #e2e8f0; }

@page { size: A4; margin: 10mm; }
.print\:grid { display: grid; }
</style>


