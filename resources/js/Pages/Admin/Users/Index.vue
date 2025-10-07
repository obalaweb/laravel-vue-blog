<template>
  <AdminLayout>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold text-gray-900">Users</h1>
        <p class="mt-2 text-sm text-gray-700">
          Manage blog users and their roles.
        </p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <Link
          href="/admin/users/create"
          class="inline-flex items-center justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
        >
          <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          New User
        </Link>
      </div>
    </div>

    <!-- Filters -->
    <div class="mt-6 bg-white shadow rounded-lg p-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search users..."
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            @keyup.enter="filter"
          />
        </div>
        
        <div>
          <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
          <select
            v-model="roleFilter"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            @change="filter"
          >
            <option value="">All Roles</option>
            <option v-for="role in roles" :key="role.id" :value="role.id">
              {{ role.name }}
            </option>
          </select>
        </div>
        
        <div class="flex items-end">
          <button
            @click="filter"
            class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            Filter
          </button>
        </div>
      </div>
    </div>

    <!-- Users List -->
    <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-md">
      <ul class="divide-y divide-gray-200">
        <li v-for="user in users.data" :key="user.id" class="px-6 py-4">
          <div class="flex items-center space-x-4">
            <div class="flex-shrink-0">
              <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                <span class="text-sm font-medium text-gray-700">
                  {{ user.name.charAt(0).toUpperCase() }}
                </span>
              </div>
            </div>
            
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-900 truncate">
                    {{ user.name }}
                  </p>
                  <p class="text-sm text-gray-500 truncate">
                    {{ user.email }}
                  </p>
                </div>
                <div class="flex items-center space-x-2">
                  <span
                    v-if="user.role"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                  >
                    {{ user.role.name }}
                  </span>
                  <span v-else class="text-xs text-gray-400">No role</span>
                </div>
              </div>
              
              <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                <span>Joined {{ formatDate(user.created_at) }}</span>
                <span v-if="user.bio">{{ user.bio }}</span>
              </div>
            </div>
            
            <div class="flex items-center space-x-2">
              <Link
                :href="`/admin/users/${user.id}`"
                class="text-blue-600 hover:text-blue-900 text-sm font-medium"
              >
                View
              </Link>
              <Link
                :href="`/admin/users/${user.id}/edit`"
                class="text-blue-600 hover:text-blue-900 text-sm font-medium"
              >
                Edit
              </Link>
              <button
                v-if="user.id !== $page.props.auth.user.id"
                @click="deleteUser(user.id)"
                class="text-red-600 hover:text-red-900 text-sm font-medium"
              >
                Delete
              </button>
            </div>
          </div>
        </li>
      </ul>
    </div>

    <!-- Empty State -->
    <div v-if="users.data.length === 0" class="mt-6 text-center">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No users</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by creating a new user.</p>
      <div class="mt-6">
        <Link
          href="/admin/users/create"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          New User
        </Link>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="users.links" class="mt-6">
      <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
        <Link
          v-for="link in users.links"
          :key="link.label"
          :href="link.url || '#'"
          v-html="link.label"
          class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
          :class="{
            'bg-blue-50 border-blue-500 text-blue-600': link.active,
            'bg-white border-gray-300 text-gray-500 hover:bg-gray-50': !link.active && link.url,
            'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed': !link.url
          }"
        />
      </nav>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import AdminLayout from '@/Pages/Layouts/AdminLayout.vue'

const props = defineProps({
  users: Object,
  roles: Array,
  filters: Object
})

const searchQuery = ref(props.filters.search || '')
const roleFilter = ref(props.filters.role_id || '')

const filter = () => {
  router.get('/admin/users', {
    search: searchQuery.value,
    role_id: roleFilter.value
  }, {
    preserveState: true,
    replace: true
  })
}

const deleteUser = (userId) => {
  if (confirm('Are you sure you want to delete this user?')) {
    router.delete(`/admin/users/${userId}`)
  }
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}
</script>
