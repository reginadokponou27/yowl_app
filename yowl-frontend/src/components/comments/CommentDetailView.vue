<template>
  <HeaderComponent/>
  <div class="p-4 md:p-8 bg-gray-50 min-h-screen">
    <div v-if="isLoading" class="text-center text-gray-500">Loading conversation...</div>
    <div v-else-if="error" class="text-center text-red-500">{{ error }}</div>

    <div v-else-if="comment" class="max-w-3xl mx-auto lg:px:0 md:px-0 px-10">
      <button @click="$router.back()" class="mb-4 text-sm text-purple-600 hover:text-purple-800 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
        </svg>
        Back to list
      </button>

      <h2 class="text-2xl font-bold mb-4 text-gray-800 quicksand ">Conversation</h2>

      <CommentComponent :comment="comment" :categories="categories" :display-replies-inline="true" @comment-updated="handleCommentUpdated" @comment-deleted="handleCommentDeleted" />
    </div>
  </div>

</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import YowlService from '@/services/service';
import CommentComponent from '@/components/comments/CommentComponent.vue';
import HeaderComponent from "@/components/layouts/HeaderComponent.vue";

import { toast } from 'vue-sonner';

const router = useRouter()
const route = useRoute();
const comment = ref(null);
const categories = ref([])
const isLoading = ref(true);
const error = ref(null);

function handleCommentUpdated(updatedComment) {
  comment.value = updatedComment
}

function handleCommentDeleted() {
  toast.success('Comment deleted')
  router.back()
}

onMounted(async () => {
  const commentId = route.params.id;
  try {
    const [commentResponse, categoriesResponse] = await Promise.all([
      YowlService.getCommentById(commentId),
      YowlService.getCategory()
    ])

    const fetchedComment = commentResponse.data;
    if (!fetchedComment.replies) {
      fetchedComment.replies = [];
    }

    comment.value = fetchedComment;
    categories.value = categoriesResponse.data

  } catch (err) {
    error.value = "Unable to load this comment.";
    console.error("API error while loading comment:", err);
  } finally {
    isLoading.value = false;
  }
});
</script>

<style scoped>
.quicksand {
  font-family: 'Quicksand', sans-serif;
}
</style>
