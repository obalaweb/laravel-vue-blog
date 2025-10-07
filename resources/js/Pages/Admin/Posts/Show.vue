<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            {{ post.title }}
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            by {{ post.user.name }} • {{ formatDate(post.created_at) }}
          </p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
          <Link
            :href="route('admin.posts.edit', post.id)"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700"
          >
            Edit Post
          </Link>
          <Link
            :href="route('admin.posts.index')"
            class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50"
          >
            Back to Posts
          </Link>
        </div>
      </div>

      <!-- Post Details -->
      <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
          <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
            <div>
              <dt class="text-sm font-medium text-gray-500">Status</dt>
              <dd class="mt-1 text-sm text-gray-900">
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
              </dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Published At</dt>
              <dd class="mt-1 text-sm text-gray-900">
                {{ post.published_at ? formatDate(post.published_at) : 'Not published' }}
              </dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Views</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ post.views_count }}</dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Likes</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ post.likes_count }}</dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Comments</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ post.comments.length }}</dd>
            </div>
            
            <div>
              <dt class="text-sm font-medium text-gray-500">Created</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ formatDate(post.created_at) }}</dd>
            </div>
          </dl>
        </div>
      </div>

      <!-- Featured Image -->
      <div v-if="post.featured_image" class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Featured Image</h3>
          <img
            :src="post.featured_image"
            :alt="post.title"
            class="max-w-full h-auto rounded-lg"
          />
        </div>
      </div>

      <!-- Excerpt -->
      <div v-if="post.excerpt" class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Excerpt</h3>
          <p class="text-gray-700">{{ post.excerpt }}</p>
        </div>
      </div>

      <!-- Content -->
      <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Content</h3>
          <div class="prose max-w-none" v-html="post.content"></div>
        </div>
      </div>

      <!-- Tags -->
      <div v-if="post.tags.length > 0" class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Tags</h3>
          <div class="flex flex-wrap gap-2">
            <span
              v-for="tag in post.tags"
              :key="tag.id"
              class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800"
            >
              {{ tag.name }}
            </span>
          </div>
        </div>
      </div>

      <!-- SEO Meta Data -->
      <div v-if="post.meta_data" class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">SEO Meta Data</h3>
          <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-1">
            <div v-if="post.meta_data.meta_title">
              <dt class="text-sm font-medium text-gray-500">Meta Title</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ post.meta_data.meta_title }}</dd>
            </div>
            <div v-if="post.meta_data.meta_description">
              <dt class="text-sm font-medium text-gray-500">Meta Description</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ post.meta_data.meta_description }}</dd>
            </div>
            <div v-if="post.meta_data.meta_keywords">
              <dt class="text-sm font-medium text-gray-500">Meta Keywords</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ post.meta_data.meta_keywords }}</dd>
            </div>
          </dl>
        </div>
      </div>

      <!-- Comments -->
      <div v-if="post.comments.length > 0" class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Comments ({{ post.comments.length }})</h3>
          <div class="space-y-4">
            <div
              v-for="comment in post.comments"
              :key="comment.id"
              class="border-l-4 border-gray-200 pl-4"
            >
              <div class="flex items-center space-x-2 mb-2">
                <span class="text-sm font-medium text-gray-900">
                  {{ comment.user ? comment.user.name : comment.name }}
                </span>
                <span class="text-xs text-gray-500">
                  {{ formatDate(comment.created_at) }}
                </span>
                <span
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                  :class="{
                    'bg-green-100 text-green-800': comment.status === 'approved',
                    'bg-yellow-100 text-yellow-800': comment.status === 'pending',
                    'bg-red-100 text-red-800': comment.status === 'spam'
                  }"
                >
                  {{ comment.status }}
                </span>
              </div>
              <p class="text-sm text-gray-700">{{ comment.content }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import AdminLayout from '@/Pages/Layouts/AdminLayout.vue'

const props = defineProps({
  post: Object
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>
