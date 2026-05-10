<template>
  <div class="bg-gray-100 h-auto z-10 p-4 shadow-md rounded-2xl mb-4 nunito">
    <div class="flex gap-4">
      <img
        :src="authorAvatarUrl"
        alt="Author avatar"
        class="w-10 h-10 rounded-full object-cover flex-shrink-0"
      />

      <div class="flex-1 min-w-0 p-3">
        <div class="flex items-start justify-between gap-2 mb-1">
          <div class="flex items-center gap-2 min-w-0">
            <p class="font-semibold text-black/80 text-md quicksand truncate">
              {{ comment.user.pseudo }}
            </p>
          </div>
          <div class="flex items-center gap-4 min-w-0">
            <span class="text-base text-colorblack font-medium whitespace-nowrap quicksand">
              {{ comment.category?.name }}
            </span>
            <span class="text-base text-gray-500 whitespace-nowrap flex-shrink-0">
              {{ formattedDate }}
            </span>
          </div>
        </div>

        <a
          v-if="comment.page?.url"
          :href="comment.page.url"
          target="_blank"
          class="text-xs text-blue-900 hover:text-blue-800 hover:underline inline-flex items-center gap-1 mb-2 w-full"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="w-3 h-3 flex-shrink-0"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"
            />
          </svg>
          <span class="break-all">{{ comment.page.page_title || comment.page.url }}</span>
        </a>

        <div
          v-if="comment.commented_text_snippet"
          class="mt-2 mb-3 p-3 bg-gray-50 border-l-4 border-purple-400 rounded-r-md flex items-start gap-2"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="currentColor"
            class="w-5 h-5 text-purple-500 flex-shrink-0 mt-0.5"
          >
            <path
              fill-rule="evenodd"
              d="M4.804 21.644A6.707 6.707 0 006 21.75a6.721 6.721 0 003.583-1.029c.774.182 1.584.279 2.417.279 5.322 0 9.75-3.97 9.75-9 0-5.03-4.428-9-9.75-9s-9.75 3.97-9.75 9c0 2.409 1.025 4.587 2.674 6.192.232.226.277.428.254.543a3.73 3.73 0 01-.814 1.686.75.75 0 00.44 1.223zM8.25 10.875a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25zM10.875 12a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875-1.125a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25z"
              clip-rule="evenodd"
            />
          </svg>
          <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Target content commented:</p>
            <p class="text-sm text-gray-700 italic">{{ comment.commented_text_snippet }}</p>
          </div>
        </div>

        <p class="text-lg text-gray-700 dark:text-gray-300 break-words mt-4 mb-4">
          {{ comment.content }}
        </p>

        <div
          v-if="comment.images && comment.images.length > 0"
          class="mt-2 mb-3 grid gap-1 overflow-hidden rounded-md border border-gray-100"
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

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-xs text-gray-500 mt-10">
          <div class="flex items-center flex-wrap gap-x-4 gap-y-2">
            <div class="flex items-center gap-4">
              <button
                @click="upvote"
                :class="['hover:text-purple-600 text-base flex items-center gap-1 transition-colors cursor-pointer', userVote === 1 ? 'text-purple-600 font-semibold' : '']"
              >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                </svg>
                <span>{{ upvoteCount }}</span>
              </button>
              <button
                @click="downvote"
                :class="['hover:text-red-600 text-base flex items-center gap-1 transition-colors cursor-pointer', userVote === -1 ? 'text-red-600 font-semibold' : '']"
              >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 rotate-180">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                </svg>
                <span>{{ downvoteCount }}</span>
              </button>
            </div>

            <div v-if="isOwner" class="flex items-center gap-4">
              <button @click="isUpdating = !isUpdating" :class="['hover:text-green-700 text-base cursor-pointer flex items-center gap-1 transition-colors', isUpdating ? 'text-red-600' : 'text-green-500']">
                <svg v-if="!isUpdating" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                <span>{{ isUpdating ? 'Cancel' : 'Edit' }}</span>
              </button>
              <button @click="deleteComment" class="hover:text-red-600 flex text-base cursor-pointer items-center gap-1 transition-colors text-red-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                <span>Delete</span>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-start md:justify-end flex-wrap gap-x-4 gap-y-2">
            <template v-if="displayRepliesInline">
              <button @click="toggleReplyForm" class="hover:text-purple-600 flex items-center gap-1 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
                <span>Reply</span>
              </button>
              <button v-if="comment.replies && comment.replies.length > 0" @click="toggleReplies" class="hover:text-purple-600 flex items-center gap-1 text-base font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
                <span>{{ areRepliesVisible ? 'Hide' : 'See' }} {{ comment.replies.length }} reply(ies)</span>
              </button>
            </template>
            <template v-else>
              <router-link :to="{ name: 'comment-detail', params: { id: comment.id } }" class="bg-colorblue rounded-lg py-2 px-4 text-white cursor-pointer hover:bg-blue-700 flex items-center text-base gap-1 transition-colors">
                <span v-if="comment.replies && comment.replies.length > 0">{{ comment.replies.length }} Reply(ies)</span>
                <span v-else>Reply</span>
              </router-link>
            </template>
            <button @click="report" class="hover:text-red-600 flex items-center gap-1 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
              </svg>
              <span class="text-base">Report</span>
            </button>
          </div>
        </div>


        <div v-if="isReplyFormVisible" class="mt-4">
          <CommentFormComponent
            :parent-id="comment.id"
            :page-id="comment.page_id"
            :category-id="comment.category_id"
            :placeholder="`In reply to ${comment.user.pseudo}...`"
            @reply-posted="addNewReply"
          />
        </div>
      </div>
    </div>
    <div
      v-if="displayRepliesInline && areRepliesVisible"
      class="mt-4 border-l-2 border-gray-200 pl-4 space-y-4"
    >
      <CommentComponent
        v-for="reply in comment.replies"
        :key="reply.id"
        :comment="reply"
        :categories="props.categories"
        :display-replies-inline="true"
        @comment-deleted="handleReplyDeleted"
      />
    </div>
    <div v-if="isUpdating" class="mt-4 border-l-2 border-gray-200 pl-4 space-y-4">
      <CommentUpdateComponent
        :comment="comment"
        :categories="props.categories"
        @updated="handleUpdate"
      />
    </div>
  </div>
</template>

<script setup>
import { defineProps, computed, ref } from 'vue'
import YowlService from '@/services/service'
import { toast } from 'vue-sonner'
import { useAuthStore } from '@/stores/authstore.js'
import { useImageModal } from '@/composables/useImageModal.js'
import CommentFormComponent from '@/components/comments/CommentFormComponent.vue'
import CommentUpdateComponent from '@/components/comments/CommentUpdateComponent.vue'

const props = defineProps({
  comment: {
    type: Object,
    required: true,
  },
  displayRepliesInline: {
    type: Boolean,
    default: false,
  },
  categories: { type: Array, required: true },
})

const { openModal } = useImageModal()

const emit = defineEmits(['comment-deleted', 'comment-updated'])
const authStore = useAuthStore()

const isOwner = computed(() => {
  return authStore.user?.id === props.comment.user_id
})

const isUpdating = ref(false)

async function deleteComment() {
  if (!confirm('Are you sure you want to delete this comment? This action cannot be undone.')) {
    return
  }
  try {
    await YowlService.deleteComment(props.comment.id)
    toast.success('Comment deleted')
    emit('comment-deleted', props.comment.id)
  } catch (err) {
    console.log(err)
    toast.error('Unable to delete the comment.')
  }
}

function handleReplyDeleted(deletedId) {
  const index = props.comment.replies.findIndex((reply) => reply.id === deletedId)
  if (index !== -1) {
    props.comment.replies.splice(index, 1)
  }
}

function handleUpdate(updatedComment) {
  isUpdating.value = false
  emit('comment-updated', updatedComment)
}

const areRepliesVisible = ref(false)
const isReplyFormVisible = ref(false)

function toggleReplies() {
  areRepliesVisible.value = !areRepliesVisible.value
}

function toggleReplyForm() {
  isReplyFormVisible.value = !isReplyFormVisible.value
}

function addNewReply(newReply) {
  if (!props.comment.replies) {
    props.comment.replies = []
  }
  props.comment.replies.unshift(newReply)
  isReplyFormVisible.value = false
  areRepliesVisible.value = true
}

// Reactive variables for counters
const upvoteCount = ref(props.comment.upvotes || 0)
const downvoteCount = ref(props.comment.downvotes || 0)
const userVote = ref(props.comment.user_vote ? props.comment.user_vote.vote_type : null)

// Author avatar
const authorAvatarUrl = computed(() => {
  const baseUrl = import.meta.env.VITE_API_URL.replace('/api', '')
  return props.comment.user.avatar_url
    ? `${baseUrl}/storage/${props.comment.user.avatar_url}`
    : 'https://ui-avatars.com/api/?name=' + encodeURIComponent(props.comment.user.pseudo)
})

function getImageUrl(imagePath) {
  const baseUrl = import.meta.env.VITE_API_URL.replace('/api', '')
  return `${baseUrl}/storage/${imagePath}`
}

function getImageGridClass(imageCount) {
  if (imageCount === 1) {
    return 'grid-cols-1 max-h-96'
  } else if (imageCount === 2) {
    return 'grid-cols-2 max-h-48'
  } else if (imageCount === 3) {
    return 'grid-cols-2 grid-rows-2 [&>img:first-child]:col-span-2 [&>img:first-child]:row-span-1 max-h-72'
  } else {
    return 'grid-cols-2 grid-rows-2 max-h-96'
  }
}

// format the date
const formattedDate = computed(() => {
  const date = new Date(props.comment.updated_at)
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
})

// Actions
const upvote = async () => {
  try {
    const response = await YowlService.upvoteComment(props.comment.id)
    upvoteCount.value = response.data.comment.upvotes
    downvoteCount.value = response.data.comment.downvotes

    // Update user voting status
    if (response.data.message === 'Vote canceled') {
      userVote.value = null
    } else {
      userVote.value = 1
    }

    toast.success(response.data.message)
  } catch (error) {
    toast.error(error.response?.data?.message || 'Une erreur est survenue.')
  }
}

const downvote = async () => {
  try {
    const response = await YowlService.downvoteComment(props.comment.id)
    upvoteCount.value = response.data.comment.upvotes
    downvoteCount.value = response.data.comment.downvotes

    if (response.data.message === 'Vote canceled') {
      userVote.value = null
    } else {
      userVote.value = -1
    }

    toast.success(response.data.message)
  } catch (error) {
    toast.error(error.response?.data?.message || 'An error has occurred.')
  }
}

const report = async () => {
  const reasons = ['spam', 'harassment', 'inappropriate', 'other']
  const reason = prompt(
    `Why are you reporting this comment?\n\nValid Reasons:\n- spam\n- harassment\n- inappropriate\n- other`,
  )

  if (reason && reasons.includes(reason.toLowerCase())) {
    try {
      const response = await YowlService.reportComment(props.comment.id, reason.toLowerCase())
      toast.success(response.data.message)
    } catch (error) {
      toast.error(error.response?.data?.message || 'Une erreur est survenue.')
    }
  } else if (reason) {
    toast.error('Invalid reason. Please use: spam, harassment, inappropriate, or other.')
  }
}
</script>

<script>
export default {
  name: 'CommentComponent',
}
</script>
