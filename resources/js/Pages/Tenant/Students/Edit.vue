<template>
  <TenantLayout :currentDomain="currentDomain">
    <template #header>
      <div class="flex items-center space-x-4">
        <Link
          :href="route('tenant.students.show', { domain: currentDomain, student: student.id })"
          class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </Link>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-700">Edit Student</h1>
          <p class="text-slate-500">Update student profile information</p>
        </div>
      </div>
    </template>

    <div class="max-w-4xl mx-auto px-6">
      <form @submit.prevent="submit" class="space-y-8">
        <!-- Student Information Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--primary-color-10)">
                <svg class="w-5 h-5" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Student Information</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  First Name <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.first_name"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.first_name }"
                  placeholder="Enter first name"
                  required
                />
                <p v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">{{ form.errors.first_name }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Last Name <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.last_name"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.last_name }"
                  placeholder="Enter last name"
                  required
                />
                <p v-if="form.errors.last_name" class="mt-1 text-sm text-red-600">{{ form.errors.last_name }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Student ID</label>
                <input
                  v-model="form.student_id"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.student_id }"
                  placeholder="Auto-generated if empty"
                />
                <p v-if="form.errors.student_id" class="mt-1 text-sm text-red-600">{{ form.errors.student_id }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <input
                  v-model="form.email"
                  type="email"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.email }"
                  placeholder="Enter email address"
                />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Phone</label>
                <input
                  v-model="form.phone"
                  type="tel"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.phone }"
                  placeholder="Enter phone number"
                />
                <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Date of Birth <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.date_of_birth"
                  type="date"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.date_of_birth }"
                  required
                />
                <p v-if="form.errors.date_of_birth" class="mt-1 text-sm text-red-600">{{ form.errors.date_of_birth }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Gender <span class="text-red-500">*</span>
                </label>
                <select
                  v-model="form.gender"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.gender }"
                  required
                >
                  <option value="">Select Gender</option>
                  <option value="male">Male</option>
                  <option value="female">Female</option>
                  <option value="other">Other</option>
                </select>
                <p v-if="form.errors.gender" class="mt-1 text-sm text-red-600">{{ form.errors.gender }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Class <span class="text-red-500">*</span>
                </label>
                <select
                  v-model="form.class_id"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.class_id }"
                  required
                >
                  <option value="">Select Class</option>
                  <option v-for="classItem in classes" :key="classItem.id" :value="classItem.id">
                    {{ classItem.name }}
                  </option>
                </select>
                <p v-if="form.errors.class_id" class="mt-1 text-sm text-red-600">{{ form.errors.class_id }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Blood Group</label>
                <select
                  v-model="form.blood_group"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.blood_group }"
                >
                  <option value="">Select Blood Group</option>
                  <option value="A+">A+</option>
                  <option value="A-">A-</option>
                  <option value="B+">B+</option>
                  <option value="B-">B-</option>
                  <option value="AB+">AB+</option>
                  <option value="AB-">AB-</option>
                  <option value="O+">O+</option>
                  <option value="O-">O-</option>
                </select>
                <p v-if="form.errors.blood_group" class="mt-1 text-sm text-red-600">{{ form.errors.blood_group }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Religion</label>
                <input
                  v-model="form.religion"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.religion }"
                  placeholder="Enter religion"
                />
                <p v-if="form.errors.religion" class="mt-1 text-sm text-red-600">{{ form.errors.religion }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Nationality <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.nationality"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.nationality }"
                  placeholder="Enter nationality"
                  required
                />
                <p v-if="form.errors.nationality" class="mt-1 text-sm text-red-600">{{ form.errors.nationality }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Admission Type <span class="text-red-500">*</span>
                </label>
                <select
                  v-model="form.admission_type"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.admission_type }"
                  required
                >
                  <option value="">Select Admission Type</option>
                  <option value="online">Online</option>
                  <option value="offline">Offline</option>
                </select>
                <p v-if="form.errors.admission_type" class="mt-1 text-sm text-red-600">{{ form.errors.admission_type }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Admission Date <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.admission_date"
                  type="date"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.admission_date }"
                  required
                />
                <p v-if="form.errors.admission_date" class="mt-1 text-sm text-red-600">{{ form.errors.admission_date }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                <select
                  v-model="form.status"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.status }"
                >
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                  <option value="graduated">Graduated</option>
                  <option value="transferred">Transferred</option>
                </select>
                <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Address Information Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-green-100">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Address Information</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Address <span class="text-red-500">*</span>
                </label>
                <textarea
                  v-model="form.address"
                  rows="3"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.address }"
                  placeholder="Enter full address"
                  required
                ></textarea>
                <p v-if="form.errors.address" class="mt-1 text-sm text-red-600">{{ form.errors.address }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  City <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.city"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.city }"
                  placeholder="Enter city"
                  required
                />
                <p v-if="form.errors.city" class="mt-1 text-sm text-red-600">{{ form.errors.city }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  State <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.state"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.state }"
                  placeholder="Enter state"
                  required
                />
                <p v-if="form.errors.state" class="mt-1 text-sm text-red-600">{{ form.errors.state }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Postal Code <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.postal_code"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.postal_code }"
                  placeholder="Enter postal code"
                  required
                />
                <p v-if="form.errors.postal_code" class="mt-1 text-sm text-red-600">{{ form.errors.postal_code }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Country <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.country"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.country }"
                  placeholder="Enter country"
                  required
                />
                <p v-if="form.errors.country" class="mt-1 text-sm text-red-600">{{ form.errors.country }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Guardian Information Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-purple-100">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Guardian Information</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div v-for="(guardian, index) in form.guardians" :key="index" class="mb-6 p-4 border border-slate-200 rounded-lg">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-medium text-slate-700">Guardian {{ index + 1 }}</h3>
                <button
                  v-if="form.guardians.length > 1"
                  type="button"
                  @click="removeGuardian(index)"
                  class="text-red-600 hover:text-red-800 text-sm"
                >
                  Remove
                </button>
              </div>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">
                    First Name <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="guardian.first_name"
                    type="text"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                    placeholder="Enter first name"
                    required
                  />
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">
                    Last Name <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="guardian.last_name"
                    type="text"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                    placeholder="Enter last name"
                    required
                  />
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                  <input
                    v-model="guardian.email"
                    type="email"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                    placeholder="Enter email address"
                  />
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">
                    Phone <span class="text-red-500">*</span>
                  </label>
                  <input
                    v-model="guardian.phone"
                    type="tel"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                    placeholder="Enter phone number"
                    required
                  />
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">Occupation</label>
                  <input
                    v-model="guardian.occupation"
                    type="text"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                    placeholder="Enter occupation"
                  />
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">Income</label>
                  <input
                    v-model="guardian.income"
                    type="text"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                    placeholder="Enter income range"
                  />
                </div>
              </div>
            </div>
            
            <button
              type="button"
              @click="addGuardian"
              class="w-full py-2 px-4 border-2 border-dashed border-slate-300 rounded-lg text-slate-600 hover:border-slate-400 hover:text-slate-700 transition-colors duration-200"
            >
              + Add Another Guardian
            </button>
          </div>
        </div>

        <!-- Additional Information Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-orange-100">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Additional Information</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Notes</label>
                <textarea
                  v-model="form.notes"
                  rows="4"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.notes }"
                  placeholder="Any additional notes about the student"
                ></textarea>
                <p v-if="form.errors.notes" class="mt-1 text-sm text-red-600">{{ form.errors.notes }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-3">
          <Link
            :href="route('tenant.students.show', { domain: currentDomain, student: student.id })"
            class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition-all duration-200"
          >
            Cancel
          </Link>
          <button
            type="submit"
            :disabled="form.processing"
            class="px-6 py-2 text-sm font-medium text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
            style="background-color: var(--primary-color); focus:ring-color: var(--primary-color);"
          >
            <span v-if="form.processing" class="flex items-center">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Updating...
            </span>
            <span v-else class="flex items-center">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Update Student
            </span>
          </button>
        </div>
      </form>
    </div>
  </TenantLayout>
</template>

<script setup>
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  student: Object,
  classes: Array,
  currentDomain: String
})

// Extract currentDomain from props
const currentDomain = computed(() => props.currentDomain)

const form = useForm({
  first_name: props.student.first_name || '',
  last_name: props.student.last_name || '',
  student_id: props.student.student_id || '',
  email: props.student.email || '',
  phone: props.student.phone || '',
  date_of_birth: props.student.date_of_birth || '',
  gender: props.student.gender || '',
  class_id: props.student.class_id || '',
  blood_group: props.student.blood_group || '',
  religion: props.student.religion || '',
  nationality: props.student.nationality || '',
  admission_type: props.student.admission_type || '',
  admission_date: props.student.admission_date || '',
  status: props.student.status || 'active',
  address: props.student.address || '',
  city: props.student.city || '',
  state: props.student.state || '',
  postal_code: props.student.postal_code || '',
  country: props.student.country || '',
  notes: props.student.notes || '',
  guardians: props.student.guardians?.length > 0 ? props.student.guardians.map(guardian => ({
    first_name: guardian.first_name || '',
    last_name: guardian.last_name || '',
    email: guardian.email || '',
    phone: guardian.phone || '',
    occupation: guardian.occupation || '',
    income: guardian.income || ''
  })) : [
    {
      first_name: '',
      last_name: '',
      email: '',
      phone: '',
      occupation: '',
      income: ''
    }
  ]
})


const submit = () => {
  form.put(route('tenant.students.update', { domain: currentDomain.value, student: props.student.id }), {
    onSuccess: () => {
      // Success handled by Inertia
    },
    onError: () => {
      // Error handled by Inertia
    }
  })
}

const addGuardian = () => {
  form.guardians.push({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    occupation: '',
    income: ''
  })
}

const removeGuardian = (index) => {
  form.guardians.splice(index, 1)
}
</script>


