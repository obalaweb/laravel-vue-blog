<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            Posts
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            Manage your blog posts
          </p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
          <Link
            href="/admin/posts/create"
            class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Post
          </Link>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white shadow rounded-lg p-6">
        <form @submit.prevent="filter" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
          <div>
            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
            <input
              id="search"
              v-model="searchQuery"
              type="text"
              placeholder="Search posts..."
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
          </div>
          
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select
              id="status"
              v-model="statusFilter"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            >
              <option value="">All Status</option>
              <option value="published">Published</option>
              <option value="draft">Draft</option>
              <option value="archived">Archived</option>
            </select>
          </div>
          
          <div class="flex items-end">
            <button
              type="submit"
              class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              Filter
            </button>
          </div>
        </form>
      </div>

      <!-- Posts Table -->
      <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
          <li v-for="post in posts.data" :key="post.id">
            <div class="px-4 py-4 sm:px-6">
              <div class="flex items-center justify-between">
                <div class="flex-1 min-w-0">
                  <div class="flex items-center space-x-3">
                    <h3 class="text-lg font-medium text-gray-900 truncate">
                      <Link :href="`/admin/posts/${post.slug}`" class="hover:text-blue-600">
                        {{ post.title }}
                      </Link>
                    </h3>
                    <span
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                      :class="{
                        'bg-green-100 text-green-800': post.status === 'published',
                        'bg-yellow-100 text-yellow-800': post.status === 'draft',
                        'bg-gray-100 text-gray-800': post.status === 'archived'
                      }"
                    >
                      {{ post.status }}
                    </span>
                  </div>
                  
                  <div class="mt-2 flex items-center text-sm text-gray-500">
                    <div class="flex items-center space-x-4">
                      <span>by {{ post.user.name }}</span>
                      <span>•</span>
                      <span>{{ formatDate(post.created_at) }}</span>
                      <span v-if="post.published_at">•</span>
                      <span v-if="post.published_at">Published {{ formatDate(post.published_at) }}</span>
                    </div>
                  </div>
                  
                  <div class="mt-2 flex items-center text-sm text-gray-500">
                    <div class="flex items-center space-x-4">
                      <span>{{ post.views_count }} views</span>
                      <span>{{ post.likes_count }} likes</span>
                      <span>{{ post.comments_count || 0 }} comments</span>
                    </div>
                  </div>
                  
                  <div v-if="post.tags.length > 0" class="mt-2">
                    <div class="flex flex-wrap gap-1">
                      <span
                        v-for="tag in post.tags"
                        :key="tag.id"
                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800"
                      >
                        {{ tag.name }}
                      </span>
                    </div>
                  </div>
                </div>
                
                <div class="flex items-center space-x-2">
                  <Link
                    :href="`/admin/posts/${post.slug}/edit`"
                    class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                  >
                    Edit
                  </Link>
                  <button
                    @click="deletePost(post.slug)"
                    class="text-red-600 hover:text-red-900 text-sm font-medium"
                  >
                    Delete
                  </button>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>

      <!-- Pagination -->
      <div v-if="posts.links" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
        <div class="flex-1 flex justify-between sm:hidden">
          <Link
            v-if="posts.prev_page_url"
            :href="posts.prev_page_url"
            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
          >
            Previous
          </Link>
          <Link
            v-if="posts.next_page_url"
            :href="posts.next_page_url"
            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
          >
            Next
          </Link>
        </div>
        
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
          <div>
            <p class="text-sm text-gray-700">
              Showing {{ posts.from }} to {{ posts.to }} of {{ posts.total }} results
            </p>
          </div>
          <div>
            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
              <Link
                v-for="link in posts.links"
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
        </div>
      </div>

      <!-- No Posts Message -->
      <div v-if="posts.data.length === 0" class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No posts</h3>
        <p class="mt-1 text-sm text-gray-500">Get started by creating a new post.</p>
        <div class="mt-6">
          <Link
            href="/admin/posts/create"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            New Post
          </Link>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import AdminLayout from '@/Pages/Layouts/AdminLayout.vue'

const props = defineProps({
  posts: Object,
  filters: Object
})

const searchQuery = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')

const filter = () => {
  router.get('/admin/posts', {
    search: searchQuery.value,
    status: statusFilter.value
  }, {
    preserveState: true,
    replace: true
  })
}

const deletePost = (postSlug) => {
  if (confirm('Are you sure you want to delete this post?')) {
    router.delete(`/admin/posts/${postSlug}`)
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
