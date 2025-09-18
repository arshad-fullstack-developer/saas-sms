<template>
  <TenantLayout :currentDomain="currentDomain">
    <div class="max-w-3xl mx-auto px-6 py-8 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Create Exam</h1>
        <div class="space-x-3">
          <Link :href="route('tenant.exams.index', { domain: currentDomain })" class="px-3 py-2 rounded-lg border text-slate-700 hover:bg-slate-50">Back</Link>
        </div>
      </div>

      <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
            <input v-model="form.name" type="text" class="input input-bordered w-full" />
            <p v-if="form.errors.name" class="text-sm text-red-600 mt-1">{{ form.errors.name }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Code</label>
            <input v-model="form.code" type="text" class="input input-bordered w-full" />
            <p v-if="form.errors.code" class="text-sm text-red-600 mt-1">{{ form.errors.code }}</p>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
          <textarea v-model="form.description" class="textarea textarea-bordered w-full" rows="3"></textarea>
          <p v-if="form.errors.description" class="text-sm text-red-600 mt-1">{{ form.errors.description }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Start Date</label>
            <input v-model="form.start_date" type="date" class="input input-bordered w-full" />
            <p v-if="form.errors.start_date" class="text-sm text-red-600 mt-1">{{ form.errors.start_date }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">End Date</label>
            <input v-model="form.end_date" type="date" class="input input-bordered w-full" />
            <p v-if="form.errors.end_date" class="text-sm text-red-600 mt-1">{{ form.errors.end_date }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Type</label>
            <input v-model="form.type" type="text" class="input input-bordered w-full" placeholder="Midterm / Final" />
            <p v-if="form.errors.type" class="text-sm text-red-600 mt-1">{{ form.errors.type }}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Total Marks</label>
            <input v-model.number="form.total_marks" type="number" class="input input-bordered w-full" />
            <p v-if="form.errors.total_marks" class="text-sm text-red-600 mt-1">{{ form.errors.total_marks }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Passing Marks</label>
            <input v-model.number="form.passing_marks" type="number" class="input input-bordered w-full" />
            <p v-if="form.errors.passing_marks" class="text-sm text-red-600 mt-1">{{ form.errors.passing_marks }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Class</label>
            <select v-model="form.class_id" class="select select-bordered w-full">
              <option :value="null">All Classes</option>
              <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
            <p v-if="form.errors.class_id" class="text-sm text-red-600 mt-1">{{ form.errors.class_id }}</p>
          </div>
        </div>

        <div class="flex justify-end">
          <button type="submit" class="px-4 py-2 rounded-lg text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">Save Exam</button>
        </div>
      </form>
    </div>
  </TenantLayout>
</template>

<script setup>
import { computed } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  currentDomain: String,
  classes: Array,
})

const currentDomain = computed(() => props.currentDomain)

const form = useForm({
  name: '',
  code: '',
  description: '',
  start_date: '',
  end_date: '',
  type: '',
  status: 'scheduled',
  total_marks: 100,
  passing_marks: 40,
  class_id: null,
})

const submit = () => {
  form.post(route('tenant.exams.store', { domain: currentDomain.value }))
}
</script>

<style scoped>
.input, .textarea, .select { border-color: #e2e8f0; }
</style>


