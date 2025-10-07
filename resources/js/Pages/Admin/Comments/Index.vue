<template>
  <AdminLayout>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold text-gray-900">Comments</h1>
        <p class="mt-2 text-sm text-gray-700">
          Manage blog comments and moderate user feedback.
        </p>
      </div>
    </div>

    <!-- Filters -->
    <div class="mt-6 bg-white shadow rounded-lg p-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search comments..."
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            @keyup.enter="filter"
          />
        </div>
        
        <div>
          <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
          <select
            v-model="statusFilter"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            @change="filter"
          >
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="spam">Spam</option>
            <option value="trash">Trash</option>
          </select>
        </div>
        
        <div>
          <label for="post" class="block text-sm font-medium text-gray-700">Post</label>
          <select
            v-model="postFilter"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            @change="filter"
          >
            <option value="">All Posts</option>
            <option v-for="post in posts" :key="post.id" :value="post.id">
              {{ post.title }}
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

    <!-- Bulk Actions -->
    <div v-if="selectedComments.length > 0" class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
      <div class="flex items-center justify-between">
        <span class="text-sm text-blue-700">
          {{ selectedComments.length }} comment(s) selected
        </span>
        <div class="flex space-x-2">
          <select
            v-model="bulkAction"
            class="border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          >
            <option value="">Bulk Actions</option>
            <option value="approve">Approve</option>
            <option value="spam">Mark as Spam</option>
            <option value="trash">Move to Trash</option>
            <option value="delete">Delete</option>
          </select>
          <button
            @click="performBulkAction"
            :disabled="!bulkAction"
            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Apply
          </button>
        </div>
      </div>
    </div>

    <!-- Comments List -->
    <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-md">
      <ul class="divide-y divide-gray-200">
        <li v-for="comment in comments.data" :key="comment.id" class="px-6 py-4">
          <div class="flex items-start space-x-4">
            <input
              v-model="selectedComments"
              :value="comment.id"
              type="checkbox"
              class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                  <span class="text-sm font-medium text-gray-900">
                    {{ comment.name || comment.user?.name || 'Anonymous' }}
                  </span>
                  <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="getStatusClass(comment.status)"
                  >
                    {{ comment.status }}
                  </span>
                </div>
                <span class="text-sm text-gray-500">
                  {{ formatDate(comment.created_at) }}
                </span>
              </div>
              
              <div class="mt-1">
                <p class="text-sm text-gray-600 line-clamp-2">
                  {{ comment.content }}
                </p>
              </div>
              
              <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                <span>Post: {{ comment.post?.title }}</span>
                <span v-if="comment.user">User: {{ comment.user.name }}</span>
                <span v-else>Guest: {{ comment.email }}</span>
              </div>
            </div>
            
            <div class="flex items-center space-x-2">
              <Link
                :href="`/admin/comments/${comment.id}`"
                class="text-blue-600 hover:text-blue-900 text-sm font-medium"
              >
                View
              </Link>
            </div>
          </div>
        </li>
      </ul>
    </div>

    <!-- Pagination -->
    <div v-if="comments.links" class="mt-6">
      <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
        <Link
          v-for="link in comments.links"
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
import { Link, router, useForm } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import AdminLayout from '@/Pages/Layouts/AdminLayout.vue'

const props = defineProps({
  comments: Object,
  posts: Array,
  filters: Object
})

const searchQuery = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')
const postFilter = ref(props.filters.post_id || '')
const selectedComments = ref([])
const bulkAction = ref('')

const filter = () => {
  router.get('/admin/comments', {
    search: searchQuery.value,
    status: statusFilter.value,
    post_id: postFilter.value
  }, {
    preserveState: true,
    replace: true
  })
}

const performBulkAction = () => {
  if (!bulkAction.value || selectedComments.value.length === 0) return

  const form = useForm({
    action: bulkAction.value,
    comment_ids: selectedComments.value
  })

  form.post('/admin/comments/bulk-action', {
    onSuccess: () => {
      selectedComments.value = []
      bulkAction.value = ''
    }
  })
}

const getStatusClass = (status) => {
  const classes = {
    pending: 'bg-yellow-100 text-yellow-800',
    approved: 'bg-green-100 text-green-800',
    spam: 'bg-red-100 text-red-800',
    trash: 'bg-gray-100 text-gray-800'
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>
