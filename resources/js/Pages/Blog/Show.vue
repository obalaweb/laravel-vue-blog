<template>
  <AppLayout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Breadcrumb -->
      <nav class="mb-8">
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
          <li><Link href="/" class="hover:text-gray-700">Home</Link></li>
          <li>/</li>
          <li class="text-gray-900">{{ post.title }}</li>
        </ol>
      </nav>

      <!-- Article Header -->
      <header class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ post.title }}</h1>
        
        <div class="flex items-center space-x-4 text-sm text-gray-500 mb-4">
          <div class="flex items-center space-x-2">
            <img
              v-if="post.user.avatar"
              :src="post.user.avatar"
              :alt="post.user.name"
              class="w-8 h-8 rounded-full"
            />
            <span>{{ post.user.name }}</span>
          </div>
          <span>•</span>
          <span>{{ formatDate(post.published_at) }}</span>
          <span>•</span>
          <span>{{ post.views_count }} views</span>
        </div>

        <div class="flex flex-wrap gap-2 mb-6">
          <span
            v-for="tag in post.tags"
            :key="tag.id"
            class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm"
          >
            {{ tag.name }}
          </span>
        </div>

        <div v-if="post.featured_image" class="mb-8">
          <img
            :src="post.featured_image"
            :alt="post.title"
            class="w-full h-64 object-cover rounded-lg"
          />
        </div>
      </header>

      <!-- Article Content -->
      <article class="prose prose-lg max-w-none mb-12">
        <div v-html="post.content"></div>
      </article>

      <!-- Social Sharing -->
      <div class="mb-12 p-6 bg-gray-50 rounded-lg">
        <h3 class="text-lg font-semibold mb-4">Share this article</h3>
        <div class="flex space-x-4">
          <button
            @click="shareOnTwitter"
            class="flex items-center space-x-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
            </svg>
            <span>Twitter</span>
          </button>
          
          <button
            @click="shareOnFacebook"
            class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
            <span>Facebook</span>
          </button>
          
          <button
            @click="shareOnLinkedIn"
            class="flex items-center space-x-2 px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
            </svg>
            <span>LinkedIn</span>
          </button>
        </div>
      </div>

      <!-- Flash Messages -->
      <div v-if="$page.props.flash?.success" class="mb-6 p-4 rounded-md border border-green-200 bg-green-50 text-green-800">
        {{$page.props.flash.success}}
      </div>
      <div v-if="commentForm.errors && Object.keys(commentForm.errors).length" class="mb-6 p-4 rounded-md border border-red-200 bg-red-50 text-red-800">
        <ul class="list-disc pl-5">
          <li v-for="(msg, key) in commentForm.errors" :key="key">{{ msg }}</li>
        </ul>
      </div>

      <!-- Comments Section -->
      <div class="mb-12">
        <h3 class="text-2xl font-bold mb-6">Comments ({{ post.approved_comments.length }})</h3>
        
        <!-- Comment Form -->
        <form @submit.prevent="submitComment" class="mb-8">
          <div class="bg-white p-6 rounded-lg shadow-sm border">
            <h4 class="text-lg font-semibold mb-4">Leave a Comment</h4>
            
            <div v-if="!$page.props.auth.user" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input
                  v-model="commentForm.name"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input
                  v-model="commentForm.email"
                  type="email"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                />
              </div>
            </div>
            
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1">Comment</label>
              <textarea
                v-model="commentForm.content"
                rows="4"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="Write your comment here..."
              ></textarea>
            </div>
            
            <button
              type="submit"
              :disabled="commentForm.processing"
              class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
            >
              {{ commentForm.processing ? 'Posting...' : 'Post Comment' }}
            </button>
          </div>
        </form>

        <!-- Comments List -->
        <div class="space-y-6">
          <div
            v-for="comment in post.approved_comments"
            :key="comment.id"
            class="bg-white p-6 rounded-lg shadow-sm border"
          >
            <div class="flex items-start space-x-4">
              <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                  <span class="text-gray-600 font-medium">
                    {{ comment.user ? comment.user.name.charAt(0) : comment.name.charAt(0) }}
                  </span>
                </div>
              </div>
              
              <div class="flex-1">
                <div class="flex items-center space-x-2 mb-2">
                  <h5 class="font-semibold text-gray-900">
                    {{ comment.user ? comment.user.name : comment.name }}
                  </h5>
                  <span class="text-sm text-gray-500">
                    {{ formatDate(comment.created_at) }}
                  </span>
                </div>
                
                <p class="text-gray-700 mb-4">{{ comment.content }}</p>
                
                <button
                  @click="replyToComment(comment.id)"
                  class="text-sm text-blue-600 hover:text-blue-800"
                >
                  Reply
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Related Posts -->
      <div v-if="relatedPosts.length > 0">
        <h3 class="text-2xl font-bold mb-6">Related Posts</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <article
            v-for="relatedPost in relatedPosts"
            :key="relatedPost.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
          >
            <div v-if="relatedPost.featured_image" class="aspect-w-16 aspect-h-9">
              <img
                :src="relatedPost.featured_image"
                :alt="relatedPost.title"
                class="w-full h-32 object-cover"
              />
            </div>
            
            <div class="p-4">
              <h4 class="font-semibold text-gray-900 mb-2">
                <Link :href="`/post/${relatedPost.slug}`" class="hover:text-blue-600">
                  {{ relatedPost.title }}
                </Link>
              </h4>
              
              <p class="text-sm text-gray-600 line-clamp-2">
                {{ relatedPost.excerpt || relatedPost.content.substring(0, 100) + '...' }}
              </p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import AppLayout from '@/Pages/Layouts/AppLayout.vue'

const props = defineProps({
  post: Object,
  relatedPosts: Array
})

const commentForm = useForm({
  content: '',
  name: '',
  email: '',
  parent_id: null
})

const submitComment = () => {
  commentForm.post(`/post/${props.post.slug}/comment`, {
    onSuccess: () => {
      commentForm.reset()
    }
  })
}

const replyToComment = (parentId) => {
  commentForm.parent_id = parentId
  // Scroll to comment form
  document.querySelector('form').scrollIntoView({ behavior: 'smooth' })
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const shareOnTwitter = () => {
  const url = `https://twitter.com/intent/tweet?text=${encodeURIComponent(props.post.title)}&url=${encodeURIComponent(window.location.href)}`
  window.open(url, '_blank')
}

const shareOnFacebook = () => {
  const url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}`
  window.open(url, '_blank')
}

const shareOnLinkedIn = () => {
  const url = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(window.location.href)}`
  window.open(url, '_blank')
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
