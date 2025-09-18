<template>
  <TenantLayout :currentDomain="currentDomain">
    <template #header>
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <Link
            :href="route('tenant.students.index', { domain: currentDomain })"
            class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </Link>
          <div class="relative">
            <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-xl">
              <span class="text-white font-bold text-xl">{{ getInitials(student.full_name || student.first_name + ' ' + student.last_name) }}</span>
            </div>
            <div :class="[
              'absolute -bottom-2 -right-2 w-6 h-6 rounded-full border-4 border-white',
              getStatusIndicator(student.status)
            ]"></div>
          </div>
          <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
              {{ student.full_name || student.first_name + ' ' + student.last_name }}
            </h1>
            <p class="text-slate-500 mt-1">Student ID: {{ student.student_id || student.id }}</p>
          </div>
        </div>
        
        <div class="flex items-center space-x-3">
          <span :class="[
            'px-4 py-2 text-sm font-semibold rounded-2xl',
            getStatusClass(student.status)
          ]">
            {{ student.status || 'active' }}
          </span>
          <Link
            :href="route('tenant.students.idcard', { domain: currentDomain, student: student.id })"
            class="px-3 py-2 rounded-xl text-white hover:shadow-lg transition"
            style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))"
          >
            ID Card
          </Link>
        </div>
      </div>
    </template>

    <div class="max-w-7xl mx-auto px-6 space-y-8">
      <!-- Quick Stats Row -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
          <div class="absolute inset-0 bg-gradient-to-br from-green-50 to-emerald-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-slate-600 mb-1">Overall Grade</p>
                <p class="text-3xl font-bold text-slate-800">{{ student.grade || 'A-' }}</p>
                <p class="text-xs text-green-600 mt-2 flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                  Current performance
                </p>
              </div>
              <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
          <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-indigo-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-slate-600 mb-1">Attendance</p>
                <p class="text-3xl font-bold text-slate-800">{{ attendanceStats?.attendance_percentage || 0 }}%</p>
                <p class="text-xs text-blue-600 mt-2 flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                  Overall rate
                </p>
              </div>
              <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
          <div class="absolute inset-0 bg-gradient-to-br from-purple-50 to-pink-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-slate-600 mb-1">Performance</p>
                <p class="text-3xl font-bold text-slate-800">{{ student.performance || 0 }}%</p>
                <p class="text-xs text-purple-600 mt-2 flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                  Academic score
                </p>
              </div>
              <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
          <div class="absolute inset-0 bg-gradient-to-br from-orange-50 to-red-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-slate-600 mb-1">Days Enrolled</p>
                <p class="text-3xl font-bold text-slate-800">{{ calculateDaysEnrolled(student.created_at) }}</p>
                <p class="text-xs text-orange-600 mt-2 flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                  Since enrollment
                </p>
              </div>
              <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Student Info -->
        <div class="lg:col-span-2 space-y-8">
          <!-- Personal Information Directory -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--primary-color-10)">
                  <svg class="w-5 h-5" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Personal Information</h2>
              </div>
            </div>
            
            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Full Name</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.full_name || student.first_name + ' ' + student.last_name || 'Not provided' }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Date of Birth</label>
                    <p class="text-lg font-semibold text-slate-800">{{ formatDate(student.date_of_birth) }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Gender</label>
                    <p class="text-lg font-semibold text-slate-800 capitalize">{{ student.gender || 'Not specified' }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Age</label>
                    <p class="text-lg font-semibold text-slate-800">{{ calculateAge(student.date_of_birth) }} years old</p>
                  </div>
                </div>
                
                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Email</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.email || 'Not provided' }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Phone</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.phone || 'Not provided' }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Blood Group</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.blood_group || 'Not specified' }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Nationality</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.nationality || 'Not specified' }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Academic Information Directory -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-indigo-100">
                  <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                  </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Academic Information</h2>
              </div>
            </div>
            
            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Class & Section</label>
                    <div class="flex items-center space-x-2">
                      <span class="px-3 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-xl">
                        {{ student.current_class?.name || 'Unassigned' }}
                      </span>
                    </div>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Enrollment Date</label>
                    <p class="text-lg font-semibold text-slate-800">{{ formatDate(student.admission_date || student.created_at) }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Admission Type</label>
                    <p class="text-lg font-semibold text-slate-800 capitalize">{{ student.admission_type || 'Not specified' }}</p>
                  </div>
                </div>
                
                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Current Status</label>
                    <span :class="[
                      'px-4 py-2 text-sm font-semibold rounded-2xl',
                      getStatusClass(student.status)
                    ]">
                      {{ student.status || 'active' }}
                    </span>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Last Updated</label>
                    <p class="text-lg font-semibold text-slate-800">{{ formatDate(student.updated_at) }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Religion</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.religion || 'Not specified' }}</p>
                  </div>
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
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-slate-500 mb-2">Address</label>
                  <p class="text-lg font-semibold text-slate-800">{{ student.address || 'Not provided' }}</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">City</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.city || 'Not provided' }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">State</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.state || 'Not provided' }}</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-slate-500 mb-2">Postal Code</label>
                    <p class="text-lg font-semibold text-slate-800">{{ student.postal_code || 'Not provided' }}</p>
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-slate-500 mb-2">Country</label>
                  <p class="text-lg font-semibold text-slate-800">{{ student.country || 'Not provided' }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column - Sidebar -->
        <div class="space-y-8">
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
              <div v-if="student.guardians && student.guardians.length > 0" class="space-y-4">
                <div v-for="(guardian, index) in student.guardians" :key="index" class="p-4 bg-slate-50 rounded-lg">
                  <h4 class="font-medium text-slate-900 mb-2">{{ guardian.first_name }} {{ guardian.last_name }}</h4>
                  <div class="space-y-2 text-sm">
                    <div v-if="guardian.email">
                      <span class="text-slate-500">Email:</span>
                      <span class="ml-2 text-slate-700">{{ guardian.email }}</span>
                    </div>
                    <div v-if="guardian.phone">
                      <span class="text-slate-500">Phone:</span>
                      <span class="ml-2 text-slate-700">{{ guardian.phone }}</span>
                    </div>
                    <div v-if="guardian.occupation">
                      <span class="text-slate-500">Occupation:</span>
                      <span class="ml-2 text-slate-700">{{ guardian.occupation }}</span>
                    </div>
                  </div>
                </div>
              </div>
              <div v-else class="text-center py-4">
                <p class="text-slate-500">No guardian information available</p>
              </div>
            </div>
          </div>

          <!-- Quick Actions Directory -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-orange-100">
                  <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                  </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Quick Actions</h2>
              </div>
            </div>
            
            <div class="p-6">
              <div class="space-y-3">
                <button class="w-full text-left px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-all duration-300 flex items-center space-x-3 group">
                  <svg class="w-5 h-5 text-slate-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                  <span>Generate Report</span>
                </button>
                
                <button class="w-full text-left px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-all duration-300 flex items-center space-x-3 group">
                  <svg class="w-5 h-5 text-slate-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                  <span>Send Message</span>
                </button>
                
                <button class="w-full text-left px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-all duration-300 flex items-center space-x-3 group">
                  <svg class="w-5 h-5 text-slate-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  <span>Schedule Meeting</span>
                </button>
                
                <button class="w-full text-left px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-all duration-300 flex items-center space-x-3 group">
                  <svg class="w-5 h-5 text-slate-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                  </svg>
                  <span>View Transcript</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Notes Directory -->
          <div v-if="student.notes" class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-yellow-100">
                  <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Notes</h2>
              </div>
            </div>
            
            <div class="p-6">
              <p class="text-slate-700">{{ student.notes }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </TenantLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  student: Object,
  attendanceStats: Object,
  currentDomain: String
})

// Extract currentDomain from props
const currentDomain = computed(() => props.currentDomain)

// Helper functions
const getInitials = (name) => {
  if (!name) return '??'
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
}

const getStatusClass = (status) => {
  switch (status) {
    case 'active':
      return 'bg-green-100 text-green-800'
    case 'inactive':
      return 'bg-gray-100 text-gray-800'
    case 'graduated':
      return 'bg-blue-100 text-blue-800'
    case 'transferred':
      return 'bg-yellow-100 text-yellow-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}

const getStatusIndicator = (status) => {
  switch (status) {
    case 'active':
      return 'bg-green-500'
    case 'inactive':
      return 'bg-gray-400'
    case 'graduated':
      return 'bg-blue-500'
    case 'transferred':
      return 'bg-yellow-500'
    default:
      return 'bg-gray-400'
  }
}

const formatDate = (date) => {
  if (!date) return 'Not provided'
  return new Date(date).toLocaleDateString()
}

const calculateAge = (dateOfBirth) => {
  if (!dateOfBirth) return 'N/A'
  const today = new Date()
  const birthDate = new Date(dateOfBirth)
  let age = today.getFullYear() - birthDate.getFullYear()
  const monthDiff = today.getMonth() - birthDate.getMonth()
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
    age--
  }
  return age
}

const calculateDaysEnrolled = (enrollmentDate) => {
  if (!enrollmentDate) return 'N/A'
  const today = new Date()
  const enrollment = new Date(enrollmentDate)
  const diffTime = Math.abs(today - enrollment)
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
  return diffDays
}

</script>