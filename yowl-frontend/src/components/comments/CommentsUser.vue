<template>
  <div class="flex-1 p-4 nunito">
    <div class="pt-10 h-screen overflow-y-scroll  space-y-6 no-scrollbar">
      <div class="max-w-4xl mx-auto">
        <div
          class=""
          v-if="commentStore.commentsUser.length !== 0"
        >
          <div class=" bg-[#F5F5F5] rounded-xl p-4 shadow mb-4 nunito flex gap-4" v-for="comment in commentStore.commentsUser" :key="comment.id">
           
            <div class="flex-1 min-w-0 p-3">
              <div class="flex items-start justify-between gap-2 mb-1">
                <div class="flex items-center gap-2 min-w-0">
                  <p class="font-semibold text-gray-900 quicksand truncate">
                    {{ comment.user.pseudo }}
                  </p>
                  <span class="text-sm text-purple-600 font-medium whitespace-nowrap">
                    {{ comment.category?.name }}
                  </span>
                </div>
                <span class="text-xs text-gray-500 whitespace-nowrap flex-shrink-0">
                  {{ formattedDate(comment.updated_at) }}
                </span>
              </div>

              <a
                v-if="comment.page?.url"
                :href="comment.page.url"
                target="_blank"
                class="text-xs text-blue-600 hover:text-blue-800 hover:underline inline-flex items-center gap-1 mb-2"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="w-3 h-3"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"
                  />
                </svg>
                <span class="truncate max-w-md">{{
                  comment.page.page_title || comment.page.url
                }}</span>
              </a>

              <p class="text-lg text-gray-700 dark:text-gray-300 mb-3 break-words">
                {{ comment.content }}
              </p>

              <div
                v-if="comment.images && comment.images.length > 0"
                class="mt-2 mb-3 grid gap-1 overflow-hidden rounded-xl border border-gray-300"
                :class="getImageGridClass(comment.images.length)"
              >
                <img
                  v-for="(image, index) in comment.images"
                  :key="image.id"
                  :src="getImageUrl(image.path)"
                  alt="Comment image"
                  class="w-full h-full object-cover object-center cursor-pointer hover:opacity-90 transition-opacity"
                  @click="openModal(getImageUrl(image.path))"
                />
              </div>

              <div class="flex items-center gap-4 text-xs text-gray-500">
                <div class="flex gap-2">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                    class="w-4 h-4"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z"
                    />
                  </svg>
                  <span>{{ comment.upvotes }}</span>
                </div>
                <div class="flex gap-2">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                    class="w-4 h-4 rotate-180"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z"
                    />
                  </svg>
                  <span>{{ comment.downvotes }}</span>
                </div>

                <template>
                  <router-link
                    :to="{ name: 'comment-detail', params: { id: comment.id } }"
                    class="hover:text-purple-600 flex items-center gap-1 transition-colors"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="1.5"
                      stroke="currentColor"
                      class="w-4 h-4"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"
                      />
                    </svg>
                    <span v-if="comment.replies && comment.replies.length > 0"
                      >{{ comment.replies.length }} Reply(ies), see more</span
                    >
                    <span v-else>Reply</span>
                  </router-link>
                </template>
              </div>
            </div>
          </div>
        </div>
        <div v-else>No Comments yet!</div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useAuthStore } from '@/stores/authstore'
import { useCommentStore } from '@/stores/commentstore'
import { onMounted } from 'vue'

const auth = useAuthStore()
const commentStore = useCommentStore()
onMounted(async () => {
  await commentStore.fetchAllCommentsUser(auth.user?.id)
})

const formattedDate = (comment) => {
  const date = new Date(comment)
  const now = new Date()
  const diffInSeconds = Math.floor((now - date) / 1000)

  if (diffInSeconds < 60) return 'Just now'
  if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} min ago`
  if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}h ago`
  if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)}d ago`

  return date.toLocaleDateString('fr-FR', {
    day: 'numeric',
    month: 'short',
    year: date.getFullYear() !== now.getFullYear() ? 'numeric' : undefined,
  })
}


</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}

.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
