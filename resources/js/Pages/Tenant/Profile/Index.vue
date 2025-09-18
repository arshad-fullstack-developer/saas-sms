<template>
  <TenantLayout :currentDomain="currentDomain">
    <template #header>Profile & Settings</template>
    
    <div class="space-y-6">
      <!-- Profile Section -->
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200 shadow-xl">
        <div class="p-6">
          <h2 class="text-xl font-semibold text-slate-700 mb-6">Profile Information</h2>
          
          <form @submit.prevent="updateProfile" class="space-y-6">
                         <!-- Profile Picture Section -->
             <div class="flex items-center space-x-6">
               <div class="relative">
                 <div class="w-24 h-24 rounded-full flex items-center justify-center text-white text-2xl font-bold shadow-lg overflow-hidden"
                      style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color))">
                   <!-- Debug info -->
                   <div v-if="!currentProfileImage" class="text-xs text-white/80">
                     Debug: profileImage={{ profileImage }}, auth={{ props.auth?.user?.profile_photo_url }}, computed={{ currentProfileImage }}
                   </div>
                   
                   <!-- Show image if available -->
                   <img 
                     v-if="currentProfileImage" 
                     :src="currentProfileImage" 
                     alt="Profile" 
                     class="w-24 h-24 rounded-full object-cover"
                   />
                   <!-- Show initials if no image -->
                   <span v-else>{{ userInitials }}</span>
                 </div>
                 <button
                   type="button"
                   @click="$refs.fileInput.click()"
                   class="absolute -bottom-2 -right-2 w-8 h-8 text-white rounded-full flex items-center justify-center transition-colors duration-200 shadow-lg"
                   style="background-color: var(--primary-color)"
                   :style="{ '--primary-color': siteForm.primary_color || '#3B82F6' }"
                 >
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                   </svg>
                 </button>
                 <input
                   ref="fileInput"
                   type="file"
                   accept="image/*"
                   @change="handleImageUpload"
                   class="hidden"
                 />
                 
                 <!-- Upload Progress Indicator -->
                 <div v-if="imageUploading" class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center">
                   <svg class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                     <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                     <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                   </svg>
                 </div>
               </div>
              
              <div class="flex-1">
                <h3 class="text-lg font-medium text-slate-700 mb-2">{{ form.name || 'Your Name' }}</h3>
                <p class="text-slate-600">{{ form.email || 'your@email.com' }}</p>
                                 <p class="text-sm text-slate-500 mt-1">Click the camera icon to update your profile picture</p>
                 <!-- Temporary debug button -->
                 <button 
                   type="button" 
                   @click="testImageDisplay" 
                   class="mt-2 px-3 py-1 text-white text-xs rounded"
                   style="background-color: var(--accent-color)"
                   :style="{ '--accent-color': siteForm.primary_color || '#3B82F6' }"
                 >
                   Test Image Display
                 </button>
              </div>
            </div>

            <!-- Profile Form Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                <input
                  v-model="form.name"
                  type="text"
                  class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 focus:outline-none focus:ring-2 transition-all duration-200 form-input-primary"
                  placeholder="Enter your full name"
                  required
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                <input
                  v-model="form.email"
                  type="email"
                  class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 focus:outline-none focus:ring-2 transition-all duration-200 form-input-primary"
                  placeholder="Enter your email"
                  required
                />
              </div>
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="form.processing"
                class="text-white px-6 py-3 rounded-xl font-semibold focus:outline-none focus:ring-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg"
                style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));"
              >
                {{ form.processing ? 'Saving...' : 'Save Profile' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Security Section -->
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200 shadow-xl">
        <div class="p-6">
          <h2 class="text-xl font-semibold text-slate-700 mb-6">Security Settings</h2>
          
          <form @submit.prevent="updatePassword" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Current Password</label>
                <div class="relative">
                  <input
                    v-model="passwordForm.current_password"
                    :type="showCurrentPassword ? 'text' : 'password'"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 focus:outline-none focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="Enter current password"
                  />
                  <button
                    type="button"
                    @click="showCurrentPassword = !showCurrentPassword"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors duration-200"
                  >
                    <svg v-if="showCurrentPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                    </svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                  </button>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">New Password</label>
                <div class="relative">
                  <input
                    v-model="passwordForm.password"
                    :type="showNewPassword ? 'text' : 'password'"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 focus:outline-none focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="Enter new password"
                  />
                  <button
                    type="button"
                    @click="showNewPassword = !showNewPassword"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors duration-200"
                  >
                    <svg v-if="showNewPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                    </svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700 mb-2">Confirm New Password</label>
              <div class="relative">
                <input
                  v-model="passwordForm.password_confirmation"
                  :type="showConfirmPassword ? 'text' : 'password'"
                  class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 focus:outline-none focus:ring-2 transition-all duration-200 form-input-primary"
                  placeholder="Confirm new password"
                />
                <button
                  type="button"
                  @click="showConfirmPassword = !showConfirmPassword"
                  class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors duration-200"
                >
                  <svg v-if="showConfirmPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                  </svg>
                  <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                </button>
              </div>
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="passwordForm.processing"
                class="text-white px-6 py-3 rounded-xl font-semibold focus:outline-none focus:ring-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg"
                style="background: linear-gradient(135deg, var(--accent-color), var(--primary-color));"
              >
                {{ passwordForm.processing ? 'Updating...' : 'Update Password' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Site Settings Section -->
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200 shadow-xl">
        <div class="p-6">
          <h2 class="text-xl font-semibold text-slate-700 mb-6">Site & Dashboard Settings</h2>
          
          <!-- Success/Error Messages -->
          <div v-if="siteForm.errors.site_title || siteForm.errors.primary_color" class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
              <li v-if="siteForm.errors.site_title">{{ siteForm.errors.site_title }}</li>
              <li v-if="siteForm.errors.primary_color">{{ siteForm.errors.primary_color }}</li>
            </ul>
          </div>
          
          <form @submit.prevent="updateSiteSettings" class="space-y-6">
            <div class="grid grid-cols-1 gap-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Site Title</label>
                <input
                  v-model="siteForm.site_title"
                  type="text"
                  class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 focus:outline-none focus:ring-2 transition-all duration-200 form-input-primary"
                  placeholder="Enter site title"
                />
              </div>

              <!-- Theme Management Notice -->
              
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="siteForm.processing"
                class="text-white px-6 py-3 rounded-xl font-semibold focus:outline-none focus:ring-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg"
                style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); box-shadow: 0 4px 14px 0 rgba(var(--primary-color-rgb), 0.3);"
                :style="{
                  '--primary-color-rgb': getRgbFromHex(siteForm.primary_color || '#3B82F6')
                }"
              >
                {{ siteForm.processing ? 'Saving...' : 'Save Site Settings' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </TenantLayout>
</template>

<script setup>
import { ref, computed, nextTick, onUnmounted, watch, onMounted } from 'vue'
import { useForm, router, Link } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  auth: Object,
  mustVerifyEmail: Boolean,
  status: String,
  siteSettings: Object,
  currentDomain: String,
})

const showCurrentPassword = ref(false)
const showNewPassword = ref(false)
const showConfirmPassword = ref(false)
const profileImage = ref(props.auth?.user?.profile_photo_url || null)

// Watch for changes in auth user profile photo and update profileImage accordingly
watch(() => props.auth?.user?.profile_photo_url, (newUrl) => {
  console.log('Auth user profile_photo_url changed:', newUrl)
  if (newUrl && !profileImage.value) {
    profileImage.value = newUrl
    console.log('Updated profileImage from auth user:', newUrl)
    // Store in localStorage as backup
    localStorage.setItem('profileImage', newUrl)
  }
}, { immediate: true })

// Also watch for profile_photo_path changes
watch(() => props.auth?.user?.profile_photo_path, (newPath) => {
  console.log('Auth user profile_photo_path changed:', newPath)
  if (newPath && !profileImage.value) {
    const url = `/storage/${newPath}`
    profileImage.value = url
    console.log('Updated profileImage from profile_photo_path:', url)
    // Store in localStorage as backup
    localStorage.setItem('profileImage', url)
  }
}, { immediate: true })

// Try to restore from localStorage on component mount
onMounted(() => {
  const storedImage = localStorage.getItem('profileImage')
  if (storedImage && !profileImage.value) {
    profileImage.value = storedImage
    console.log('Restored profileImage from localStorage:', storedImage)
  }
  
  // Theme is now handled automatically by the dynamic CSS system
  // No need for manual theme application
})

const imageUploading = ref(false)

// Profile form
const form = useForm({
  name: props.auth?.user?.name || '',
  email: props.auth?.user?.email || '',
})

// Password form
const passwordForm = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
})

// Site settings form (only site title, no color management)
const siteForm = useForm({
  site_title: props.siteSettings?.site_title || 'SchoolSaaS',
})

// Helper function to convert hex to RGB (for button styling)
const getRgbFromHex = (hex) => {
  const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
  return result ? `${parseInt(result[1], 16)}, ${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}` : '59, 130, 246';
};

// Watch for site settings changes and update form
watch(() => props.siteSettings, (newSettings) => {
  if (newSettings) {
    siteForm.site_title = newSettings.site_title || 'SchoolSaaS'
  }
}, { immediate: true })

// Computed
const userInitials = computed(() => {
  const name = form.name || 'User'
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
})

// Computed property to get the current profile image URL
const currentProfileImage = computed(() => {
  return profileImage.value || props.auth?.user?.profile_photo_url || null
})

// Methods
const updateProfile = () => {
  form.patch(route('profile.update'))
}

const updatePassword = () => {
  passwordForm.patch(route('profile.update'), {
    onSuccess: () => {
      passwordForm.reset('current_password', 'password', 'password_confirmation')
    },
  })
}

const updateSiteSettings = () => {
  siteForm.put(route('site.settings.update'), {
    onSuccess: () => {
      alert('Site settings updated successfully!')
      console.log('Site settings saved successfully')
    },
    onError: (errors) => {
      console.error('Site settings errors:', errors)
      alert('Failed to update site settings. Please try again.')
    }
  })
}

// Theme is now handled automatically by the middleware
// No need for manual theme application

// Test function to debug image display
const testImageDisplay = () => {
  console.log('Current profileImage value:', profileImage.value)
  console.log('Current auth user profile_photo_url:', props.auth?.user?.profile_photo_url)
  console.log('Form data:', form)
  
  // Try to set a test image
  profileImage.value = 'https://via.placeholder.com/150'
  console.log('Set profileImage to test URL')
  
  // Also try to force a reactive update
  nextTick(() => {
    console.log('After nextTick in test, profileImage value:', profileImage.value)
  })
}

const handleImageUpload = async (event) => {
  const file = event.target.files[0]
  if (file) {
    // Validate file size (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
      alert('Image size should be less than 5MB')
      return
    }

    // Validate file type
    if (!file.type.startsWith('image/')) {
      alert('Please select a valid image file')
      return
    }

    imageUploading.value = true

    try {
      // Create a temporary URL for immediate display
      const tempUrl = URL.createObjectURL(file)
      profileImage.value = tempUrl
      console.log('Set temporary image URL:', tempUrl)
      
      // Create FormData for file upload
      const formData = new FormData()
      formData.append('profile_photo', file)

             // Use Inertia router to handle the upload with automatic CSRF handling
       router.post(route('profile.photo.upload'), formData, {
         onSuccess: (page) => {
           console.log('Upload success, page props:', page.props)
           console.log('Flash data:', page.props.flash)
           console.log('Auth user:', page.props.auth?.user)
           
           // Update the profile image with the uploaded URL
           if (page.props.flash?.profile_photo_url) {
             console.log('Using flash profile_photo_url:', page.props.flash.profile_photo_url)
             profileImage.value = page.props.flash.profile_photo_url
             localStorage.setItem('profileImage', page.props.flash.profile_photo_url)
             alert('Profile photo updated successfully!')
           } else if (page.props.auth?.user?.profile_photo_url) {
             console.log('Using auth user profile_photo_url:', page.props.auth.user.profile_photo_url)
             profileImage.value = page.props.auth.user.profile_photo_url
             localStorage.setItem('profileImage', page.props.auth.user.profile_photo_url)
             alert('Profile photo updated successfully!')
           } else {
             console.log('No profile photo URL found in response')
             // Try to construct the URL manually if we have the path
             if (page.props.auth?.user?.profile_photo_path) {
               const url = `/storage/${page.props.auth.user.profile_photo_path}`
               console.log('Constructed URL manually:', url)
               profileImage.value = url
               localStorage.setItem('profileImage', url)
             }
           }
           
           // Force a reactive update
           nextTick(() => {
             console.log('After nextTick, profileImage value:', profileImage.value)
           })
           
           // Clean up the temporary URL
           if (profileImage.value && profileImage.value.startsWith('blob:')) {
             URL.revokeObjectURL(profileImage.value)
           }
           
           // Refresh the page data to ensure the image persists
           router.reload({ only: ['auth'] })
         },
         onError: (errors) => {
           console.error('Upload errors:', errors)
           alert('Failed to upload image. Please try again.')
           
           // Clean up the temporary URL on error
           if (profileImage.value && profileImage.value.startsWith('blob:')) {
             URL.revokeObjectURL(profileImage.value)
             profileImage.value = null
           }
         },
         onFinish: () => {
           imageUploading.value = false
         }
       })
    } catch (error) {
      console.error('Upload error:', error)
      alert('Failed to upload image. Please try again.')
      imageUploading.value = false
    }
  }
}

// Cleanup function to revoke temporary URLs when component unmounts
onUnmounted(() => {
  if (profileImage.value && profileImage.value.startsWith('blob:')) {
    URL.revokeObjectURL(profileImage.value)
  }
})
</script>
