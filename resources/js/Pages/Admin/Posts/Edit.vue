<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            Edit Post
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            Update your blog post
          </p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
          <Link
            href="/admin/posts"
            class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Cancel
          </Link>
        </div>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <div class="bg-white shadow sm:rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <!-- Title -->
            <div class="mb-6">
              <label for="title" class="block text-sm font-medium text-gray-700">
                Post Title
              </label>
              <input
                id="title"
                v-model="form.title"
                type="text"
                required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                :class="{ 'border-red-500': form.errors.title }"
                placeholder="Enter post title"
              />
              <p class="mt-1 text-xs text-gray-500">{{ (form.title || '').length }} characters</p>
              <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">
                {{ form.errors.title }}
              </div>
            </div>

            <!-- Excerpt -->
            <div class="mb-6">
              <label for="excerpt" class="block text-sm font-medium text-gray-700">
                Excerpt
              </label>
              <textarea
                id="excerpt"
                v-model="form.excerpt"
                rows="3"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                :class="{ 'border-red-500': form.errors.excerpt }"
                placeholder="Brief description of the post"
              ></textarea>
              <p class="mt-1 text-xs text-gray-500">{{ (form.excerpt || '').length }} characters</p>
              <div v-if="form.errors.excerpt" class="mt-1 text-sm text-red-600">
                {{ form.errors.excerpt }}
              </div>
            </div>

            <!-- Content -->
            <div class="mb-6">
              <label for="content" class="block text-sm font-medium text-gray-700">
                Content
              </label>
              <textarea
                id="content"
                v-model="form.content"
                rows="15"
                required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                :class="{ 'border-red-500': form.errors.content }"
                placeholder="Write your post content here..."
              ></textarea>
              <div v-if="form.errors.content" class="mt-1 text-sm text-red-600">
                {{ form.errors.content }}
              </div>
            </div>

            <!-- Featured Image -->
            <div class="mb-6">
              <label for="featured_image" class="block text-sm font-medium text-gray-700">
                Featured Image URL
              </label>
              <input
                id="featured_image"
                v-model="form.featured_image"
                type="url"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                :class="{ 'border-red-500': form.errors.featured_image }"
                placeholder="https://example.com/image.jpg"
              />
              <div v-if="form.featured_image" class="mt-2">
                <img :src="form.featured_image" alt="Featured preview" class="h-32 w-full object-cover rounded-md border" />
              </div>
              <div v-if="form.errors.featured_image" class="mt-1 text-sm text-red-600">
                {{ form.errors.featured_image }}
              </div>
            </div>

            <!-- Tags -->
            <div class="mb-6">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Tags
              </label>
              <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                <label
                  v-for="tag in tags"
                  :key="tag.id"
                  class="flex items-center space-x-2 cursor-pointer"
                >
                  <input
                    :id="`tag-${tag.id}`"
                    v-model="form.tags"
                    :value="tag.id"
                    type="checkbox"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <span class="text-sm text-gray-700">{{ tag.name }}</span>
                </label>
              </div>
              <div v-if="form.errors.tags" class="mt-1 text-sm text-red-600">
                {{ form.errors.tags }}
              </div>
            </div>

            <!-- Status -->
            <div class="mb-6">
              <label for="status" class="block text-sm font-medium text-gray-700">
                Status
              </label>
              <select
                id="status"
                v-model="form.status"
                required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                :class="{ 'border-red-500': form.errors.status }"
              >
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
              </select>
              <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">
                {{ form.errors.status }}
              </div>
            </div>

            <!-- SEO Meta Data -->
            <div class="mb-6">
              <h3 class="text-lg font-medium text-gray-900 mb-4">SEO Settings</h3>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label for="meta_title" class="block text-sm font-medium text-gray-700">
                    Meta Title
                  </label>
                  <input
                    id="meta_title"
                    v-model="form.meta_data.meta_title"
                    type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="SEO optimized title"
                  />
                </div>
                <div>
                  <label for="meta_description" class="block text-sm font-medium text-gray-700">
                    Meta Description
                  </label>
                  <textarea
                    id="meta_description"
                    v-model="form.meta_data.meta_description"
                    rows="3"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="SEO optimized description"
                  ></textarea>
                </div>
                <div>
                  <label for="meta_keywords" class="block text-sm font-medium text-gray-700">
                    Meta Keywords
                  </label>
                  <input
                    id="meta_keywords"
                    v-model="form.meta_data.meta_keywords"
                    type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="keyword1, keyword2, keyword3"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-3">
          <Link
            href="/admin/posts"
            class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Cancel
          </Link>
          <button
            type="submit"
            :disabled="form.processing"
            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
          >
            {{ form.processing ? 'Updating...' : 'Update Post' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Pages/Layouts/AdminLayout.vue'

const props = defineProps({
  post: Object,
  tags: Array
})

const form = useForm({
  title: props.post.title,
  excerpt: props.post.excerpt || '',
  content: props.post.content,
  featured_image: props.post.featured_image || '',
  status: props.post.status,
  tags: props.post.tags.map(tag => tag.id),
  meta_data: {
    meta_title: props.post.meta_data?.meta_title || '',
    meta_description: props.post.meta_data?.meta_description || '',
    meta_keywords: props.post.meta_data?.meta_keywords || ''
  }
})

const submit = () => {
  form.put(`/admin/posts/${props.post.slug}`)
}
</script>
