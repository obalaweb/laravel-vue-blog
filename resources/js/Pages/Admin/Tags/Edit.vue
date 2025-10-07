<template>
  <AdminLayout>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <div class="flex items-center space-x-4">
          <Link
            href="/admin/tags"
            class="text-gray-400 hover:text-gray-600"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </Link>
          <div>
            <h1 class="text-2xl font-semibold text-gray-900">Edit Tag</h1>
            <p class="mt-2 text-sm text-gray-700">
              Update the tag information.
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-6 max-w-2xl">
      <form @submit.prevent="submit" class="space-y-6">
        <div class="bg-white shadow rounded-lg p-6">
          <div class="space-y-6">
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700">
                Tag Name <span class="text-red-500">*</span>
              </label>
              <input
                v-model="form.name"
                type="text"
                required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                :class="{ 'border-red-300': errors.name }"
                placeholder="e.g., Laravel, Vue.js, Tutorial"
              />
              <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
            </div>

            <div>
              <label for="description" class="block text-sm font-medium text-gray-700">
                Description
              </label>
              <textarea
                v-model="form.description"
                rows="3"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                :class="{ 'border-red-300': errors.description }"
                placeholder="Optional description for this tag..."
              ></textarea>
              <p v-if="errors.description" class="mt-1 text-sm text-red-600">{{ errors.description }}</p>
            </div>

            <div>
              <label for="color" class="block text-sm font-medium text-gray-700">
                Color <span class="text-red-500">*</span>
              </label>
              <div class="mt-1 flex items-center space-x-4">
                <input
                  v-model="form.color"
                  type="color"
                  required
                  class="h-10 w-20 border border-gray-300 rounded-md cursor-pointer"
                  :class="{ 'border-red-300': errors.color }"
                />
                <input
                  v-model="form.color"
                  type="text"
                  required
                  class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                  :class="{ 'border-red-300': errors.color }"
                  placeholder="#3B82F6"
                />
              </div>
              <p v-if="errors.color" class="mt-1 text-sm text-red-600">{{ errors.color }}</p>
              <p class="mt-1 text-sm text-gray-500">
                Choose a color to represent this tag visually.
              </p>
            </div>

            <!-- Preview -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Preview</label>
              <div class="flex items-center space-x-2">
                <div
                  class="w-4 h-4 rounded-full"
                  :style="{ backgroundColor: form.color }"
                ></div>
                <span
                  class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
                  :style="{ 
                    backgroundColor: form.color + '20',
                    color: form.color
                  }"
                >
                  {{ form.name }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <div class="flex justify-end space-x-3">
          <Link
            href="/admin/tags"
            class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Cancel
          </Link>
          <button
            type="submit"
            :disabled="form.processing"
            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
          >
            {{ form.processing ? 'Updating...' : 'Update Tag' }}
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
  tag: Object,
  errors: Object
})

const form = useForm({
  name: props.tag.name,
  description: props.tag.description || '',
  color: props.tag.color
})

const submit = () => {
  form.put(`/admin/tags/${props.tag.slug}`)
}
</script>
