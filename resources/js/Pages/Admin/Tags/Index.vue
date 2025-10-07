<template>
  <AdminLayout>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold text-gray-900">Tags</h1>
        <p class="mt-2 text-sm text-gray-700">
          Manage blog tags and categories.
        </p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <Link
          href="/admin/tags/create"
          class="inline-flex items-center justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
        >
          <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          New Tag
        </Link>
      </div>
    </div>

    <!-- Search -->
    <div class="mt-6 bg-white shadow rounded-lg p-6">
      <div class="max-w-md">
        <label for="search" class="block text-sm font-medium text-gray-700">Search Tags</label>
        <div class="mt-1 relative rounded-md shadow-sm">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search tags..."
            class="block w-full pr-10 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            @keyup.enter="search"
          />
          <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Tags Grid -->
    <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="tag in tags.data"
        :key="tag.id"
        class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition-shadow"
      >
        <div class="p-6">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <div
                class="w-4 h-4 rounded-full"
                :style="{ backgroundColor: tag.color }"
              ></div>
              <h3 class="text-lg font-medium text-gray-900">
              <Link
                :href="`/admin/tags/${tag.slug}`"
                class="hover:text-blue-600"
              >
                {{ tag.name }}
              </Link>
              </h3>
            </div>
            <div class="flex items-center space-x-2">
              <Link
                :href="`/admin/tags/${tag.slug}/edit`"
                class="text-blue-600 hover:text-blue-900 text-sm font-medium"
              >
                Edit
              </Link>
              <button
                @click="deleteTag(tag.slug)"
                class="text-red-600 hover:text-red-900 text-sm font-medium"
              >
                Delete
              </button>
            </div>
          </div>
          
          <p v-if="tag.description" class="mt-2 text-sm text-gray-600">
            {{ tag.description }}
          </p>
          
          <div class="mt-4 flex items-center justify-between">
            <span class="text-sm text-gray-500">
              {{ tag.posts_count }} {{ tag.posts_count === 1 ? 'post' : 'posts' }}
            </span>
            <span class="text-xs text-gray-400">
              Created {{ formatDate(tag.created_at) }}
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="tags.data.length === 0" class="mt-6 text-center">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No tags</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by creating a new tag.</p>
      <div class="mt-6">
        <Link
          href="/admin/tags/create"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          New Tag
        </Link>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="tags.links" class="mt-6">
      <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
        <Link
          v-for="link in tags.links"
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
  tags: Object,
  filters: Object
})

const searchQuery = ref(props.filters.search || '')

const search = () => {
  router.get('/admin/tags', {
    search: searchQuery.value
  }, {
    preserveState: true,
    replace: true
  })
}

const deleteTag = (tagSlug) => {
  if (confirm('Are you sure you want to delete this tag?')) {
    router.delete(`/admin/tags/${tagSlug}`)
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
