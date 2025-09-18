<template>
    <div class="min-h-screen" style="background-color: var(--background-color-light)">
        <!-- Navigation -->
        <nav class="relative px-6 py-4 bg-white/80 backdrop-blur-md shadow-sm" style="border-bottom-color: var(--primary-color-20)">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-8">
                    <h1 class="text-2xl font-bold" style="color: var(--primary-color)">SchoolSaaS</h1>
                    <div class="hidden md:flex space-x-6">
                        <a href="#features" class="text-gray-700 transition-colors hover:text-primary">Features</a>
                        <a href="#pricing" class="text-gray-700 transition-colors hover:text-primary">Pricing</a>
                        <a href="#contact" class="text-gray-700 transition-colors hover:text-primary">Contact</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <Link :href="route('saas.login')" class="text-gray-700 transition-colors hover:text-primary">
                        Login
                    </Link>
                    <Link :href="route('saas.register')" 
                          class="text-white px-6 py-2 rounded-lg font-medium transition-all duration-300 transform hover:scale-105 shadow-lg"
                          style="background-color: var(--primary-color)">
                        Get Started
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="relative px-6 py-20">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-8">
                    <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        Modern School
                        <span style="color: var(--primary-color)">
                            Management System
                        </span>
                    </h1>
                    <p class="text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto">
                        Complete student lifecycle management from admission to alumni. 
                        Built for modern educational institutions with powerful analytics and insights.
                    </p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <Link :href="route('saas.register')" 
                          class="text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-2xl"
                          style="background-color: var(--primary-color)">
                        Start Free Trial
                    </Link>
                    <button class="text-gray-600 transition-colors flex items-center space-x-2 hover:text-primary">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Watch Demo</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" class="px-6 py-20 bg-white/60">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Comprehensive Features</h2>
                    <p class="text-xl text-gray-600">Everything you need to manage your school efficiently</p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl p-8 border hover:shadow-xl transition-all duration-300 shadow-lg" style="border-color: var(--primary-color-20); hover:border-color: var(--primary-color-30)">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-6" style="background-color: var(--primary-color)">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Student Management</h3>
                        <p class="text-gray-600">Complete student lifecycle from admission to alumni with comprehensive profiles and records.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border hover:shadow-xl transition-all duration-300 shadow-lg" style="border-color: var(--primary-color-20); hover:border-color: var(--primary-color-30)">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-6" style="background-color: var(--primary-color)">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">QR Attendance</h3>
                        <p class="text-gray-600">Modern QR code-based attendance system with real-time tracking and reporting.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border hover:shadow-xl transition-all duration-300 shadow-lg" style="border-color: var(--primary-color-20); hover:border-color: var(--primary-color-30)">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-6" style="background-color: var(--primary-color)">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Analytics & Reports</h3>
                        <p class="text-gray-600">Powerful insights with comprehensive reports on attendance, performance, and finances.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border hover:shadow-xl transition-all duration-300 shadow-lg" style="border-color: var(--primary-color-20); hover:border-color: var(--primary-color-30)">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-6" style="background-color: var(--primary-color)">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Fee Management</h3>
                        <p class="text-gray-600">Streamlined fee collection with digital receipts and automated payment tracking.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border hover:shadow-xl transition-all duration-300 shadow-lg" style="border-color: var(--primary-color-20); hover:border-color: var(--primary-color-30)">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-6" style="background-color: var(--primary-color)">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Exam Management</h3>
                        <p class="text-gray-600">Complete exam lifecycle with automated grading and comprehensive result analysis.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border hover:shadow-xl transition-all duration-300 shadow-lg" style="border-color: var(--primary-color-20); hover:border-color: var(--primary-color-30)">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-6" style="background-color: var(--primary-color)">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Multi-Tenant SaaS</h3>
                        <p class="text-gray-600">Scalable cloud-based solution with secure tenant isolation and role-based access.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Section -->
        <div id="pricing" class="px-6 py-20 bg-gray-50/60">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Simple, Transparent Pricing</h2>
                    <p class="text-xl text-gray-600">Choose the plan that fits your school's needs</p>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl p-8 border shadow-lg" style="border-color: var(--primary-color-20)">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Basic</h3>
                            <div class="text-4xl font-bold text-gray-900 mb-2">$29<span class="text-lg text-gray-500">/month</span></div>
                            <p class="text-gray-600">Perfect for small schools</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" style="color: var(--primary-color)">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Up to 500 students
                            </li>
                            <li class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" style="color: var(--primary-color)">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Basic reporting
                            </li>
                            <li class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" style="color: var(--primary-color)">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Email support
                            </li>
                        </ul>
                        <Link :href="route('saas.register')" 
                              class="w-full text-white py-3 rounded-xl font-medium transition-all duration-300 block text-center"
                              style="background-color: var(--primary-color)">
                            Get Started
                        </Link>
                    </div>

                    <div class="rounded-2xl p-8 border relative transform scale-105 shadow-xl" style="background-color: var(--primary-color); border-color: var(--primary-color-20)">
                        <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                            <span class="bg-white px-4 py-1 rounded-full text-sm font-medium" style="color: var(--primary-color)">Most Popular</span>
                        </div>
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-white mb-2">Professional</h3>
                            <div class="text-4xl font-bold text-white mb-2">$79<span class="text-lg text-white/80">/month</span></div>
                            <p class="text-white/80">Ideal for growing schools</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center text-white/90">
                                <svg class="w-5 h-5 text-white/70 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Up to 2000 students
                            </li>
                            <li class="flex items-center text-white/90">
                                <svg class="w-5 h-5 text-white/70 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Advanced analytics
                            </li>
                            <li class="flex items-center text-white/90">
                                <svg class="w-5 h-5 text-white/70 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Priority support
                            </li>
                            <li class="flex items-center text-white/90">
                                <svg class="w-5 h-5 text-white/70 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Custom integrations
                            </li>
                        </ul>
                        <Link :href="route('saas.register')" 
                              class="w-full bg-white py-3 rounded-xl font-medium transition-all duration-300 block text-center"
                              style="color: var(--primary-color)">
                            Get Started
                        </Link>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border shadow-lg" style="border-color: var(--primary-color-20)">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Enterprise</h3>
                            <div class="text-4xl font-bold text-gray-900 mb-2">$199<span class="text-lg text-gray-500">/month</span></div>
                            <p class="text-gray-600">For large institutions</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" style="color: var(--primary-color)">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Unlimited students
                            </li>
                            <li class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" style="color: var(--primary-color)">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Custom development
                            </li>
                            <li class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" style="color: var(--primary-color)">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                24/7 dedicated support
                            </li>
                        </ul>
                        <Link :href="route('saas.register')" 
                              class="w-full text-white py-3 rounded-xl font-medium transition-all duration-300 block text-center"
                              style="background-color: var(--primary-color)">
                            Contact Sales
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="px-6 py-12 bg-white border-t mt-8 pt-8 text-center" style="border-top-color: var(--primary-color-20)">
            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-xl font-bold mb-4" style="color: var(--primary-color)">SchoolSaaS</h3>
                        <p class="text-gray-600">Modern school management system for the digital age.</p>
                    </div>
                    <div>
                        <h4 class="text-gray-900 font-semibold mb-4">Product</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">Features</a></li>
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">Pricing</a></li>
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">API</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-gray-900 font-semibold mb-4">Support</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">Documentation</a></li>
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">Help Center</a></li>
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-gray-900 font-semibold mb-4">Company</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">About</a></li>
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">Blog</a></li>
                            <li><a href="#" class="text-gray-600 transition-colors hover:text-primary">Careers</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t mt-8 pt-8 text-center" style="border-top-color: var(--primary-color-20)">
                    <p class="text-gray-600">&copy; 2024 SchoolSaaS. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>
