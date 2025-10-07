<template>
  <div class="min-h-screen bg-gray-50 flex">
    <!-- Sidebar -->
    <div class="hidden lg:flex lg:flex-shrink-0">
      <div class="flex flex-col w-64">
        <div class="flex flex-col h-0 flex-1 bg-gray-900">
          <div class="flex items-center h-16 flex-shrink-0 px-4 bg-gray-800">
            <h1 class="text-xl font-bold text-white">Admin Panel</h1>
          </div>
          
          <div class="flex-1 flex flex-col overflow-y-auto">
            <nav class="flex-1 px-2 py-4 space-y-1">
              <Link
                href="/admin"
                class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
                :class="{ 'bg-gray-700': $page.url === '/admin' }"
              >
                <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                </svg>
                Dashboard
              </Link>
              
              <Link
                href="/admin/posts"
                class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
                :class="{ 'bg-gray-700': $page.url.startsWith('/admin/posts') }"
              >
                <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Posts
              </Link>
              
              <Link
                href="/admin/comments"
                class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
                :class="{ 'bg-gray-700': $page.url.startsWith('/admin/comments') }"
              >
                <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                Comments
              </Link>
              
              <Link
                href="/admin/tags"
                class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
                :class="{ 'bg-gray-700': $page.url.startsWith('/admin/tags') }"
              >
                <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Tags
              </Link>
              
              <Link
                href="/admin/users"
                class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
                :class="{ 'bg-gray-700': $page.url.startsWith('/admin/users') }"
              >
                <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                Users
              </Link>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <!-- Mobile sidebar -->
    <div v-if="sidebarOpen" class="fixed inset-0 z-50 lg:hidden">
      <!-- Backdrop -->
      <div class="fixed inset-0 bg-gray-600 bg-opacity-75 transition-opacity" @click="sidebarOpen = false"></div>
      
      <!-- Sidebar -->
      <div class="fixed inset-y-0 left-0 flex w-64 flex-col bg-gray-900 shadow-xl">
        <!-- Close button -->
        <div class="flex h-16 items-center justify-between px-4 bg-gray-800">
          <h1 class="text-xl font-bold text-white">Admin Panel</h1>
          <button
            @click="sidebarOpen = false"
            class="flex h-8 w-8 items-center justify-center rounded-md text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
        
        <!-- Navigation -->
        <div class="flex-1 overflow-y-auto px-2 py-4">
          <nav class="space-y-1">
            <Link
              href="/admin"
              class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
              :class="{ 'bg-gray-700': $page.url === '/admin' }"
              @click="sidebarOpen = false"
            >
              <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
              </svg>
              Dashboard
            </Link>
            
            <Link
              href="/admin/posts"
              class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
              :class="{ 'bg-gray-700': $page.url.startsWith('/admin/posts') }"
              @click="sidebarOpen = false"
            >
              <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              Posts
            </Link>
            
            <Link
              href="/admin/comments"
              class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
              :class="{ 'bg-gray-700': $page.url.startsWith('/admin/comments') }"
              @click="sidebarOpen = false"
            >
              <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
              </svg>
              Comments
            </Link>
            
            <Link
              href="/admin/tags"
              class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
              :class="{ 'bg-gray-700': $page.url.startsWith('/admin/tags') }"
              @click="sidebarOpen = false"
            >
              <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
              </svg>
              Tags
            </Link>
            
            <Link
              href="/admin/users"
              class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-white hover:bg-gray-700 transition-colors"
              :class="{ 'bg-gray-700': $page.url.startsWith('/admin/users') }"
              @click="sidebarOpen = false"
            >
              <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
              </svg>
              Users
            </Link>
          </nav>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <div class="flex flex-col w-0 flex-1 overflow-hidden">
      <!-- Top navigation -->
      <div class="relative z-10 flex-shrink-0 flex h-16 bg-white shadow">
        <!-- Hamburger button -->
        <button
          @click="sidebarOpen = !sidebarOpen"
          class="px-4 border-r border-gray-200 text-gray-500 hover:text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500 lg:hidden"
        >
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
        
        <!-- Main content area -->
        <div class="flex-1 px-4 flex justify-between items-center">
          <div class="flex-1 flex">
            <!-- Search can go here -->
          </div>
          
          <!-- User info and actions -->
          <div class="flex items-center space-x-2 sm:space-x-4">
            <!-- Desktop: Show full user info -->
            <div class="hidden md:flex items-center space-x-4">
              <span class="text-sm text-gray-700">
                {{ $page.props.auth.user.name }}
              </span>
              <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                {{ $page.props.auth.user.role?.name }}
              </span>
            </div>
            
            <!-- Tablet: Show user initials and role -->
            <div class="hidden sm:flex md:hidden items-center space-x-2">
              <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                <span class="text-xs font-medium text-white">
                  {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                </span>
              </div>
              <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                {{ $page.props.auth.user.role?.name }}
              </span>
            </div>
            
            <!-- Mobile: Show only user initials -->
            <div class="sm:hidden flex items-center space-x-2">
              <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                <span class="text-xs font-medium text-white">
                  {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                </span>
              </div>
            </div>
            
            <!-- View Site link -->
            <Link
              href="/"
              class="hidden sm:block text-sm text-gray-500 hover:text-gray-700"
            >
              View Site
            </Link>
            
            <!-- Logout button -->
            <form @submit.prevent="logout" class="inline">
              <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md p-1">
                <span class="hidden sm:inline">Logout</span>
                <svg class="sm:hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Page content -->
      <main class="flex-1 relative overflow-y-auto focus:outline-none">
        <div class="py-6">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <slot />
          </div>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const sidebarOpen = ref(false)

const logout = () => {
  router.post('/logout')
}
</script>
