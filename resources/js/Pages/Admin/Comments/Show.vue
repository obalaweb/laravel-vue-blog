<template>
  <AdminLayout>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <div class="flex items-center space-x-4">
          <Link
            href="/admin/comments"
            class="text-gray-400 hover:text-gray-600"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </Link>
          <div>
            <h1 class="text-2xl font-semibold text-gray-900">Comment Details</h1>
            <p class="mt-2 text-sm text-gray-700">
              Review and moderate this comment.
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Comment Content -->
      <div class="lg:col-span-2">
        <div class="bg-white shadow rounded-lg p-6">
          <div class="flex items-start justify-between mb-4">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                <span class="text-sm font-medium text-gray-700">
                  {{ comment.name?.charAt(0) || comment.user?.name?.charAt(0) || 'A' }}
                </span>
              </div>
              <div>
                <h3 class="text-lg font-medium text-gray-900">
                  {{ comment.name || comment.user?.name || 'Anonymous' }}
                </h3>
                <p class="text-sm text-gray-500">
                  {{ comment.email || comment.user?.email }}
                </p>
              </div>
            </div>
            <span
              class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
              :class="getStatusClass(comment.status)"
            >
              {{ comment.status }}
            </span>
          </div>

          <div class="prose max-w-none">
            <p class="text-gray-700 whitespace-pre-wrap">{{ comment.content }}</p>
          </div>

          <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="grid grid-cols-2 gap-4 text-sm">
              <div>
                <span class="font-medium text-gray-900">Posted:</span>
                <span class="ml-2 text-gray-600">{{ formatDate(comment.created_at) }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-900">IP Address:</span>
                <span class="ml-2 text-gray-600">{{ comment.ip_address || 'N/A' }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-900">Post:</span>
                <Link
                  :href="`/admin/posts/${comment.post.id}`"
                  class="ml-2 text-blue-600 hover:text-blue-900"
                >
                  {{ comment.post.title }}
                </Link>
              </div>
              <div v-if="comment.parent">
                <span class="font-medium text-gray-900">Reply to:</span>
                <span class="ml-2 text-gray-600">Comment #{{ comment.parent.id }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Replies -->
        <div v-if="comment.replies && comment.replies.length > 0" class="mt-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Replies</h3>
          <div class="space-y-4">
            <div
              v-for="reply in comment.replies"
              :key="reply.id"
              class="bg-gray-50 rounded-lg p-4"
            >
              <div class="flex items-center justify-between mb-2">
                <div class="flex items-center space-x-2">
                  <span class="text-sm font-medium text-gray-900">
                    {{ reply.name || reply.user?.name || 'Anonymous' }}
                  </span>
                  <span
                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                    :class="getStatusClass(reply.status)"
                  >
                    {{ reply.status }}
                  </span>
                </div>
                <span class="text-xs text-gray-500">{{ formatDate(reply.created_at) }}</span>
              </div>
              <p class="text-sm text-gray-700">{{ reply.content }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions Sidebar -->
      <div class="lg:col-span-1">
        <div class="bg-white shadow rounded-lg p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
          
          <form @submit.prevent="updateComment" class="space-y-4">
            <div>
              <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
              <select
                v-model="form.status"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              >
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="spam">Spam</option>
                <option value="trash">Trash</option>
              </select>
            </div>

            <div>
              <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
              <textarea
                v-model="form.content"
                rows="4"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              ></textarea>
            </div>

            <div class="flex space-x-3">
              <button
                type="submit"
                :disabled="form.processing"
                class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
              >
                {{ form.processing ? 'Updating...' : 'Update Comment' }}
              </button>
            </div>
          </form>

          <div class="mt-6 pt-6 border-t border-gray-200">
            <button
              @click="deleteComment"
              class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
            >
              Delete Comment
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Pages/Layouts/AdminLayout.vue'

const props = defineProps({
  comment: Object
})

const form = useForm({
  status: props.comment.status,
  content: props.comment.content
})

const updateComment = () => {
  form.put(`/admin/comments/${props.comment.id}`)
}

const deleteComment = () => {
  if (confirm('Are you sure you want to delete this comment?')) {
    router.delete(`/admin/comments/${props.comment.id}`)
  }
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
