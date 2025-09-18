<template>
  <TenantLayout :currentDomain="currentDomain">
    <template #header>
      <div class="flex items-center space-x-4">
        <Link
          :href="route('tenant.subjects.index', { domain: currentDomain })"
          class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </Link>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-700">Add New Subject</h1>
          <p class="text-slate-500">Create a new subject for the curriculum</p>
        </div>
      </div>
    </template>

    <div class="max-w-4xl mx-auto px-6">
      <form @submit.prevent="submit" class="space-y-8">
        <!-- Subject Information Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--primary-color-10)">
                <svg class="w-5 h-5" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Subject Information</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Subject Name <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.name }"
                  placeholder="Enter subject name"
                  required
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Subject Code <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.code"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.code }"
                  placeholder="Enter subject code (e.g., MATH101)"
                  required
                />
                <p v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Credits <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.credits"
                  type="number"
                  min="1"
                  max="10"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.credits }"
                  placeholder="Enter credit hours"
                  required
                />
                <p v-if="form.errors.credits" class="mt-1 text-sm text-red-600">{{ form.errors.credits }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Subject Type <span class="text-red-500">*</span>
                </label>
                <select
                  v-model="form.type"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.type }"
                  required
                >
                  <option value="">Select Subject Type</option>
                  <option value="core">Core Subject</option>
                  <option value="elective">Elective</option>
                  <option value="practical">Practical</option>
                  <option value="theoretical">Theoretical</option>
                  <option value="language">Language</option>
                  <option value="science">Science</option>
                  <option value="mathematics">Mathematics</option>
                  <option value="social">Social Studies</option>
                  <option value="arts">Arts</option>
                  <option value="physical">Physical Education</option>
                </select>
                <p v-if="form.errors.type" class="mt-1 text-sm text-red-600">{{ form.errors.type }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Difficulty Level <span class="text-red-500">*</span>
                </label>
                <select
                  v-model="form.difficulty_level"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.difficulty_level }"
                  required
                >
                  <option value="">Select Difficulty Level</option>
                  <option value="beginner">Beginner</option>
                  <option value="intermediate">Intermediate</option>
                  <option value="advanced">Advanced</option>
                  <option value="expert">Expert</option>
                </select>
                <p v-if="form.errors.difficulty_level" class="mt-1 text-sm text-red-600">{{ form.errors.difficulty_level }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Prerequisites
                </label>
                <input
                  v-model="form.prerequisites"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.prerequisites }"
                  placeholder="Enter prerequisite subjects (comma separated)"
                />
                <p v-if="form.errors.prerequisites" class="mt-1 text-sm text-red-600">{{ form.errors.prerequisites }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Department
                </label>
                <input
                  v-model="form.department"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.department }"
                  placeholder="Enter department name"
                />
                <p v-if="form.errors.department" class="mt-1 text-sm text-red-600">{{ form.errors.department }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Instructor
                </label>
                <input
                  v-model="form.instructor"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.instructor }"
                  placeholder="Enter instructor name"
                />
                <p v-if="form.errors.instructor" class="mt-1 text-sm text-red-600">{{ form.errors.instructor }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Subject Details Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-green-100">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Subject Details</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="space-y-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Description <span class="text-red-500">*</span>
                </label>
                <textarea
                  v-model="form.description"
                  rows="4"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.description }"
                  placeholder="Enter detailed description of the subject"
                  required
                ></textarea>
                <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Learning Objectives
                </label>
                <textarea
                  v-model="form.objectives"
                  rows="3"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.objectives }"
                  placeholder="Enter learning objectives for this subject"
                ></textarea>
                <p v-if="form.errors.objectives" class="mt-1 text-sm text-red-600">{{ form.errors.objectives }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Course Outline
                </label>
                <textarea
                  v-model="form.outline"
                  rows="4"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.outline }"
                  placeholder="Enter course outline or syllabus"
                ></textarea>
                <p v-if="form.errors.outline" class="mt-1 text-sm text-red-600">{{ form.errors.outline }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Assessment & Grading Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-purple-100">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Assessment & Grading</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Assessment Method
                </label>
                <select
                  v-model="form.assessment_method"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.assessment_method }"
                >
                  <option value="">Select Assessment Method</option>
                  <option value="exam">Exam Only</option>
                  <option value="assignment">Assignment Only</option>
                  <option value="mixed">Mixed (Exam + Assignment)</option>
                  <option value="project">Project Based</option>
                  <option value="practical">Practical Assessment</option>
                  <option value="continuous">Continuous Assessment</option>
                </select>
                <p v-if="form.errors.assessment_method" class="mt-1 text-sm text-red-600">{{ form.errors.assessment_method }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Grading Scale
                </label>
                <select
                  v-model="form.grading_scale"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.grading_scale }"
                >
                  <option value="">Select Grading Scale</option>
                  <option value="percentage">Percentage (0-100)</option>
                  <option value="letter">Letter Grade (A-F)</option>
                  <option value="gpa">GPA Scale (0-4)</option>
                  <option value="pass_fail">Pass/Fail</option>
                </select>
                <p v-if="form.errors.grading_scale" class="mt-1 text-sm text-red-600">{{ form.errors.grading_scale }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Passing Grade
                </label>
                <input
                  v-model="form.passing_grade"
                  type="number"
                  min="0"
                  max="100"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.passing_grade }"
                  placeholder="Enter passing grade percentage"
                />
                <p v-if="form.errors.passing_grade" class="mt-1 text-sm text-red-600">{{ form.errors.passing_grade }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Maximum Attempts
                </label>
                <input
                  v-model="form.max_attempts"
                  type="number"
                  min="1"
                  max="5"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.max_attempts }"
                  placeholder="Enter maximum attempts allowed"
                />
                <p v-if="form.errors.max_attempts" class="mt-1 text-sm text-red-600">{{ form.errors.max_attempts }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Class Assignment Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-blue-100">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Class Assignment</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-3">
                  Select Classes for this Subject
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 max-h-48 overflow-y-auto border border-slate-200 rounded-lg p-4">
                  <div
                    v-for="classItem in classes"
                    :key="classItem.id"
                    class="flex items-center"
                  >
                    <input
                      :id="`class_${classItem.id}`"
                      type="checkbox"
                      v-model="form.class_ids"
                      :value="classItem.id"
                      class="h-4 w-4 text-slate-600 focus:ring-slate-500 border-slate-300 rounded"
                    />
                    <label :for="`class_${classItem.id}`" class="ml-2 block text-sm text-slate-900">
                      {{ classItem.name }} ({{ classItem.code }})
                    </label>
                  </div>
                </div>
                <p v-if="form.errors.class_ids" class="mt-1 text-sm text-red-600">{{ form.errors.class_ids }}</p>
                <p class="mt-1 text-xs text-slate-500">Select the classes where this subject will be taught</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Status & Settings Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-orange-100">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Status & Settings</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Status <span class="text-red-500">*</span>
                </label>
                <select
                  v-model="form.is_active"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.is_active }"
                  required
                >
                  <option value="">Select Status</option>
                  <option :value="true">Active</option>
                  <option :value="false">Inactive</option>
                </select>
                <p v-if="form.errors.is_active" class="mt-1 text-sm text-red-600">{{ form.errors.is_active }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Academic Year
                </label>
                <input
                  v-model="form.academic_year"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.academic_year }"
                  placeholder="Enter academic year (e.g., 2024-2025)"
                />
                <p v-if="form.errors.academic_year" class="mt-1 text-sm text-red-600">{{ form.errors.academic_year }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Semester
                </label>
                <select
                  v-model="form.semester"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.semester }"
                >
                  <option value="">Select Semester</option>
                  <option value="1">Semester 1</option>
                  <option value="2">Semester 2</option>
                  <option value="3">Semester 3</option>
                  <option value="4">Semester 4</option>
                  <option value="5">Semester 5</option>
                  <option value="6">Semester 6</option>
                  <option value="7">Semester 7</option>
                  <option value="8">Semester 8</option>
                  <option value="yearly">Yearly</option>
                </select>
                <p v-if="form.errors.semester" class="mt-1 text-sm text-red-600">{{ form.errors.semester }}</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Class Level
                </label>
                <select
                  v-model="form.class_level"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.class_level }"
                >
                  <option value="">Select Class Level</option>
                  <option value="primary">Primary (1-5)</option>
                  <option value="middle">Middle (6-8)</option>
                  <option value="secondary">Secondary (9-10)</option>
                  <option value="higher_secondary">Higher Secondary (11-12)</option>
                  <option value="undergraduate">Undergraduate</option>
                  <option value="postgraduate">Postgraduate</option>
                </select>
                <p v-if="form.errors.class_level" class="mt-1 text-sm text-red-600">{{ form.errors.class_level }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-3">
          <Link
            :href="route('tenant.subjects.index', { domain: currentDomain })"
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
              Creating...
            </span>
            <span v-else class="flex items-center">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              Create Subject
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
  currentDomain: String,
  classes: Array
})

// Extract currentDomain from props
const currentDomain = computed(() => props.currentDomain)

const form = useForm({
  name: '',
  code: '',
  credits: '',
  type: '',
  difficulty_level: '',
  prerequisites: '',
  department: '',
  instructor: '',
  description: '',
  objectives: '',
  outline: '',
  assessment_method: '',
  grading_scale: '',
  passing_grade: '',
  max_attempts: '',
  is_active: '',
  academic_year: '',
  semester: '',
  class_level: '',
  class_ids: []
})

const submit = () => {
  form.post(route('tenant.subjects.store', { domain: currentDomain.value }), {
    onSuccess: () => {
      // Success handled by Inertia
    },
    onError: () => {
      // Error handled by Inertia
    }
  })
}
</script>
