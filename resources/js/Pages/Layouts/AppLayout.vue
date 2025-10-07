<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <Link href="/" class="text-xl font-bold text-gray-900">
              My Blog
            </Link>
          </div>
          
          <div class="flex items-center space-x-4">
            <Link 
              v-for="item in navigation" 
              :key="item.name"
              :href="item.href" 
              class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium"
              :class="{ 'text-gray-900 bg-gray-100': $page.url.startsWith(item.href) }"
            >
              {{ item.name }}
            </Link>
            
            <div v-if="$page.props.auth && $page.props.auth.user" class="flex items-center space-x-4">
              <Link 
                href="/admin" 
                class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium"
              >
                Admin
              </Link>
              <form @submit.prevent="logout" class="inline">
                <button type="submit" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                  Logout
                </button>
              </form>
            </div>
            
            <div v-else class="flex items-center space-x-4">
              <Link href="/login" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                Login
              </Link>
              <Link href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                Register
              </Link>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main>
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
      <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div>
            <h3 class="text-lg font-semibold mb-4">My Blog</h3>
            <p class="text-gray-300">A modern blog built with Laravel, Inertia.js, and Vue.js</p>
          </div>
          <div>
            <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
            <ul class="space-y-2">
              <li><Link href="/" class="text-gray-300 hover:text-white">Home</Link></li>
              <li><Link href="#" class="text-gray-300 hover:text-white">About</Link></li>
              <li><Link href="#" class="text-gray-300 hover:text-white">Contact</Link></li>
            </ul>
          </div>
          <div>
            <h3 class="text-lg font-semibold mb-4">Categories</h3>
            <ul class="space-y-2">
              <li v-for="tag in popularTags" :key="tag.id" class="text-gray-300 hover:text-white">
                <Link :href="`/?tag=${tag.slug}`">{{ tag.name }}</Link>
              </li>
            </ul>
          </div>
          <div>
            <h3 class="text-lg font-semibold mb-4">Follow Us</h3>
            <div class="flex space-x-4">
              <a href="#" class="text-gray-300 hover:text-white">Twitter</a>
              <a href="#" class="text-gray-300 hover:text-white">Facebook</a>
              <a href="#" class="text-gray-300 hover:text-white">LinkedIn</a>
            </div>
          </div>
        </div>
        <div class="mt-8 pt-8 border-t border-gray-700 text-center text-gray-300">
          <p>&copy; 2025 My Blog. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  popularTags: {
    type: Array,
    default: () => []
  }
})

const navigation = [
  { name: 'Home', href: '/' },
  { name: 'About', href: '#' },
  { name: 'Contact', href: '#' },
]

const logout = () => {
  router.post('/logout')
}
</script>
