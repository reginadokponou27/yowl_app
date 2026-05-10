<template>
  <div class="flex flex-col overflow-hidden relative">
    <HeaderComponent />
    <main class="flex justify-center bg-[#f9fafb] relative min-h-screen w-full">
      <div class="lg:hidden w-full h-auto z-30 fixed bottom-0 left-0 right-0">
        <div class="quicksand font-medium w-full max-w-sm bg-colorviolet py-3 px-4 h-auto mx-auto mb-4 shadow-lg rounded-2xl">
          <div class="flex justify-center gap-2 sm:gap-4">
            <div
              :class="{ 'bg-white': showComments }"
              class="py-2 px-3 rounded-lg hover:bg-[#e2d4f7] transition-all duration-200"
            >
              <button
                type="button"
                class="flex flex-col items-center space-y-1 cursor-pointer transition"
                @click.prevent="onShowComments"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-columns-gap size-5 sm:size-6"
                  :class="showComments ? 'text-purple-700' : 'text-white'"
                  viewBox="0 0 16 16"
                >
                  <path
                    d="M6 1v3H1V1zM1 0a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V1a1 1 0 0 0-1-1zm14 12v3h-5v-3zm-5-1a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1zM6 8v7H1V8zM1 7a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1zm14-6v7h-5V1zm-5-1a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V1a1 1 0 0 0-1-1z"
                  />
                </svg>
                <span
                  class="text-xs font-medium"
                  :class="showComments ? 'text-purple-700' : 'text-white'"
                >
                  Space
                </span>
              </button>
            </div>
            <div
              :class="{ 'bg-white': showUserPosts }"
              class="py-2 px-3 rounded-lg hover:bg-[#e2d4f7] transition-all duration-200"
            >
              <button
                type="button"
                class="flex flex-col items-center space-y-1 cursor-pointer transition"
                @click.prevent="onShowUserPosts"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="size-5 sm:size-6"
                  :class="showUserPosts ? 'text-purple-700' : 'text-white'"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"
                  />
                </svg>
                <span
                  class="text-xs font-medium"
                  :class="showUserPosts ? 'text-purple-700' : 'text-white'"
                >
                  Posts
                </span>
              </button>
            </div>
            <div
              :class="{ 'bg-white': showUserProfil }"
              class="py-2 px-3 rounded-lg hover:bg-[#e2d4f7] transition-all duration-200"
            >
              <button
                type="button"
                class="flex flex-col items-center space-y-1 cursor-pointer transition"
                @click.prevent="onShowUserProfil"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-person-fill size-5 sm:size-6"
                  :class="showUserProfil ? 'text-purple-700' : 'text-white'"
                  viewBox="0 0 16 16"
                >
                  <path
                    d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"
                  />
                </svg>
                <span
                  class="text-xs font-medium"
                  :class="showUserProfil ? 'text-purple-700' : 'text-white'"
                >
                  Profile
                </span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="w-full max-w-7xl mx-auto px-4 py-6 lg:py-8">
        <div class="hidden lg:flex gap-8">
          <div class="w-64 flex-shrink-0">
            <div class="sticky top-8">
              <div class="quicksand font-medium bg-white bg-opacity-90 backdrop-blur-sm py-6 px-6 shadow-lg rounded-2xl">
                <div class="space-y-4">
                  <div
                    :class="{ 'bg-[#e2d4f7] text-purple-700': showComments }"
                    class="py-3 px-4 rounded-lg hover:bg-[#e2d4f7] hover:text-purple-700 transition-all duration-200"
                  >
                    <button
                      type="button"
                      class="flex items-center space-x-4 cursor-pointer transition w-full"
                      @click.prevent="onShowComments"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-columns-gap text-[#6b7280] size-6"
                        viewBox="0 0 16 16"
                      >
                        <path
                          d="M6 1v3H1V1zM1 0a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V1a1 1 0 0 0-1-1zm14 12v3h-5v-3zm-5-1a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1zM6 8v7H1V8zM1 7a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1zm14-6v7h-5V1zm-5-1a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V1a1 1 0 0 0-1-1z"
                        />
                      </svg>
                      <h1 class="text-lg font-semibold">Yowl Space</h1>
                    </button>
                  </div>
                  <div
                    :class="{ 'bg-[#e2d4f7] text-purple-700': showUserPosts }"
                    class="py-3 px-4 rounded-lg hover:bg-[#e2d4f7] hover:text-purple-700 transition-all duration-200"
                  >
                    <button
                      type="button"
                      class="flex items-center space-x-4 cursor-pointer transition w-full"
                      @click.prevent="onShowUserPosts"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        class="text-[#6b7280] size-6"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"
                        />
                      </svg>
                      <h1 class="text-lg font-semibold">My Posts</h1>
                    </button>
                  </div>
                  <div
                    :class="{ 'bg-[#e2d4f7] text-purple-700': showUserProfil }"
                    class="py-3 px-4 rounded-lg hover:bg-[#e2d4f7] hover:text-purple-700 transition-all duration-200"
                  >
                    <button
                      type="button"
                      class="flex items-center space-x-4 cursor-pointer transition w-full"
                      @click.prevent="onShowUserProfil"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-person-fill text-[#6b7280] size-6"
                        viewBox="0 0 16 16"
                      >
                        <path
                          d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"
                        />
                      </svg>
                      <h1 class="text-lg font-semibold">Profile</h1>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

<!--          Desktop-->
          <div class="flex-1 min-w-0">
            <div v-if="showComments" class="flex gap-6">
              <div class="flex-1 min-w-0">
                <CommentsComponent
                  :comments="comments"
                  :is-loading="isLoading"
                  :error="error"
                  :categories="categories"
                  @comment-posted="fetchComments"
                  @comment-deleted="handleCommentDeleted"
                  @comment-updated="fetchComments"
                />
              </div>
              <div class="w-90 flex-shrink-0">
                <div class="sticky top-8">
                  <FilterComponent :categories="categories" @filters-changed="applyFilters" />
                </div>
              </div>
            </div>

            <!-- Post desktop -->
            <div v-if="showUserPosts" class="space-y-4">
              <CommentComponent
                v-for="comment in commentStore.commentsUser"
                :key="comment.id"
                :comment="comment"
                :categories="categories"
                @comment-deleted="handleCommentDeletedComment"
                @comment-updated="fetchComments"
              />
            </div>

            <!-- Profil desktop -->
            <div v-if="showUserProfil">
              <UserProfileComponent />
            </div>
          </div>
        </div>

        <!-- Layout mobile -->
        <div class="lg:hidden pb-24">
          <!-- Section commentaires mobile -->
          <div v-if="showComments">
            <CommentsComponent
              :comments="comments"
              :is-loading="isLoading"
              :error="error"
              :categories="categories"
              :show-filters-mobile="showFiltersMobile"
              @comment-posted="fetchComments"
              @comment-deleted="handleCommentDeleted"
              @comment-updated="fetchComments"
              @toggle-filters="toggleFiltersMobile"
            />

            <!-- filters mobile -->
            <div
              v-if="showFiltersMobile"
              class="mt-4 bg-white rounded-lg shadow-lg border border-gray-200 overflow-hidden transition-all duration-300"
            >
              <div class="p-4 bg-gray-50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                  <h3 class="text-lg font-semibold text-gray-800">Filters</h3>
                  <button
                    @click="toggleFiltersMobile"
                    class="p-2 hover:bg-gray-200 rounded-full transition-colors"
                  >
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                  </button>
                </div>
              </div>
              <div class="p-4">
                <FilterComponent
                  :categories="categories"
                  @filters-changed="applyFiltersMobile"
                  :is-mobile="true"
                />
              </div>
            </div>
          </div>

          <div v-if="showUserPosts" class="space-y-4">
            <CommentComponent
              v-for="comment in commentStore.commentsUser"
              :key="comment.id"
              :comment="comment"
              :categories="categories"
              @comment-deleted="handleCommentDeletedComment"
              @comment-updated="handleCommentUpdatedComment"
            />
          </div>

          <div v-if="showUserProfil">
            <UserProfileComponent />
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { debounce } from 'lodash-es'
import CommentsComponent from '@/components/comments/CommentsComponent.vue'
import UserProfileComponent from '@/components/comments/UserProfileComponent.vue'
import FilterComponent from '@/components/comments/FilterComponent.vue'
import CommentComponent from '@/components/comments/CommentComponent.vue'
import YowlService from '@/services/service'
import { useCommentStore } from '@/stores/commentstore'
import { useAuthStore } from '@/stores/authstore'
import HeaderComponent from '@/components/layouts/HeaderComponent.vue'

const comments = ref([])
const categories = ref([])
const isLoading = ref(false)
const error = ref(null)
const showComments = ref(true)
const showUserProfil = ref(false)
const showUserPosts = ref(false)
const showFiltersMobile = ref(false)

const commentStore = useCommentStore()
const auth = useAuthStore()
onMounted(async () => {
  await commentStore.fetchAllCommentsUser(auth.user?.id)
})

const emit = defineEmits(['comment-deleted', 'comment-updated'])
function handleCommentDeletedComment(deletedId) {
  emit('comment-deleted', deletedId)
}

function handleCommentUpdatedComment(updatedComment) {
  emit('comment-updated', updatedComment)
}
async function fetchComments(filters = {}) {
  isLoading.value = true
  error.value = null
  try {
    const response = await YowlService.getComments(filters)
    comments.value = response.data
  } catch (err) {
    console.log(err)
    error.value = 'Unable to load the comments'
  } finally {
    isLoading.value = false
  }
}

async function fetchCategories() {
  try {
    const response = await YowlService.getCategory()
    categories.value = response.data
  } catch (err) {
    console.log(err)
    console.error('Unable to load the categories')
  }
}

const applyFilters = debounce((filters) => {
  fetchComments(filters)
}, 300)

const applyFiltersMobile = debounce((filters) => {
  fetchComments(filters)
  showFiltersMobile.value = false
}, 300)

function handleCommentDeleted(deletedId) {
  const index = comments.value.findIndex((c) => c.id === deletedId)
  if (index !== -1) {
    comments.value.splice(index, 1)
  }
}

function onShowUserPosts() {
  showComments.value = false
  showUserProfil.value = false
  showUserPosts.value = true
}

function onShowUserProfil() {
  showComments.value = false
  showUserProfil.value = true
  showUserPosts.value = false
}

function onShowComments() {
  showComments.value = true
  showUserProfil.value = false
  showUserPosts.value = false
}

function toggleFiltersMobile() {
  showFiltersMobile.value = !showFiltersMobile.value
}

onMounted(() => {
  fetchComments()
  fetchCategories()
})
</script>
