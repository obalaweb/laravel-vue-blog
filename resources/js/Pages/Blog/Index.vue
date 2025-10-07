<template>
  <AppLayout :popular-tags="tags">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Hero Section -->
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to My Blog</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
          Discover amazing articles about technology, programming, and more.
        </p>
      </div>

      <!-- Search and Filters -->
      <div class="mb-8">
        <form @submit.prevent="search" class="flex flex-col sm:flex-row gap-4">
          <div class="flex-1">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search articles..."
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>
          <button
            type="submit"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500"
          >
            Search
          </button>
        </form>
      </div>

      <!-- Tags -->
      <div class="mb-8">
        <h3 class="text-lg font-semibold mb-4">Popular Tags</h3>
        <div class="flex flex-wrap gap-2">
          <Link
            v-for="tag in tags"
            :key="tag.id"
            :href="`/?tag=${tag.slug}`"
            class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200"
            :class="{ 'bg-blue-100 text-blue-700': filters.tag === tag.slug }"
          >
            {{ tag.name }}
          </Link>
        </div>
      </div>

      <!-- Posts Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <article
          v-for="post in posts.data"
          :key="post.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
        >
          <div v-if="post.featured_image" class="aspect-w-16 aspect-h-9">
            <img
              :src="post.featured_image"
              :alt="post.title"
              class="w-full h-48 object-cover"
            />
          </div>
          
          <div class="p-6">
            <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
              <span>{{ post.user.name }}</span>
              <span>•</span>
              <span>{{ formatDate(post.published_at) }}</span>
            </div>
            
            <h2 class="text-xl font-semibold text-gray-900 mb-2">
              <Link :href="`/post/${post.slug}`" class="hover:text-blue-600">
                {{ post.title }}
              </Link>
            </h2>
            
            <p class="text-gray-600 mb-4 line-clamp-3">
              {{ post.excerpt || post.content.substring(0, 150) + '...' }}
            </p>
            
            <div class="flex items-center justify-between">
              <div class="flex flex-wrap gap-1">
                <span
                  v-for="tag in post.tags"
                  :key="tag.id"
                  class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded"
                >
                  {{ tag.name }}
                </span>
              </div>
              
              <div class="flex items-center space-x-4 text-sm text-gray-500">
                <span>{{ post.views_count }} views</span>
                <span>{{ post.likes_count }} likes</span>
              </div>
            </div>
          </div>
        </article>
      </div>

      <!-- Pagination -->
      <div v-if="posts.links" class="mt-8">
        <nav class="flex justify-center">
          <div class="flex space-x-2">
            <Link
              v-for="link in posts.links"
              :key="link.label"
              :href="link.url || '#'"
              v-html="link.label"
              class="px-3 py-2 text-sm border rounded hover:bg-gray-50"
              :class="{
                'bg-blue-600 text-white border-blue-600': link.active,
                'pointer-events-none opacity-50': !link.url
              }"
            />
          </div>
        </nav>
      </div>

      <!-- No Posts Message -->
      <div v-if="posts.data.length === 0" class="text-center py-12">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No posts found</h3>
        <p class="text-gray-600">Try adjusting your search or filters.</p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import AppLayout from '@/Pages/Layouts/AppLayout.vue'

const props = defineProps({
  posts: Object,
  tags: Array,
  filters: Object
})

const searchQuery = ref(props.filters.search || '')

const search = () => {
  router.get('/', { search: searchQuery.value }, {
    preserveState: true,
    replace: true
  })
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

// Watch for changes in filters and update search query
watch(() => props.filters.search, (newValue) => {
  searchQuery.value = newValue || ''
})
</script>

<style scoped>
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
