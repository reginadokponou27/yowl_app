<template>
  <form @submit.prevent="submitUpdate"
        class="flex flex-col gap-3 bg-white p-3 rounded-lg  shadow-sm">
    <div class="flex items-start gap-3">
      <img :src="userAvatarUrl" alt="Your avatar"
           class="w-10 h-10 rounded-full p-1 ring-2 ring-purple-200">
      <textarea
        v-model="commentForm.content"
        rows="2"
        class="w-full rounded-lg px-3 py-2 text-sm focus:ring-purple-500 focus:border-purple-500 border-gray-300 resize-none outline-none transition"
        required
      ></textarea>
    </div>

    <div v-if="commentForm.images.length > 0" class="flex gap-2 pl-12">
      <img v-for="image in commentForm.images" :key="image.id" :src="getImageUrl(image.path)"
           class="w-16 h-16 object-cover rounded-md"/>
    </div>

    <div class="flex items-center justify-end gap-4">
      <div class="flex items-center justify-end gap-4">
        <input v-model="commentForm.url" type="url" name="url-field" id="url-field"
               placeholder="Parse the target site url here..."
               class="rounded-lg px-3 py-2 text-sm resize-none outline-none focus:ring-1 focus:ring-purple-500">
        <select v-model="commentForm.category_id"
                class="text-sm rounded-lg  border-gray-300 focus:ring-purple-500 focus:border-purple-500"
                required>
          <option :value="null" disabled class="text-black">Select a category</option>
          <option v-for="category in props.categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>
      </div>
      <button
        type="submit"
        :disabled="!hasChanged"
        class="bg-purple-600 rounded-full py-2 px-5 text-white font-semibold cursor-pointer hover:bg-purple-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
      >
      <span v-if="isSubmitting">
        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                  stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
      </span>
        <span v-else>Update</span>
      </button>
    </div>
  </form>
</template>

<script setup>
import {ref, computed} from 'vue';
import YowlService from '@/services/service';
import {toast} from 'vue-sonner';

const props = defineProps({
  comment: {
    type: Object,
    required: true
  },
  categories: {type: Array, required: true}
});

const emit = defineEmits(['updated']);

const newContent = ref(props.comment.content);
const isSubmitting = ref(false);
const selectedImages = ref([])
const imagesPreviews = ref([])

const commentForm = ref({
  content: props.comment.content,
  url: props.comment.page?.url,
  parent_id: props.comment.parent_id,
  category_id: props.comment.category_id,
  images: props.comment.images ?? [],
  page_id: props.comment.page_id
})

const originalComment = props.comment

console.log("Props reçu : ", props.comment)

const hasChanged = computed(() => {
  return (commentForm.value.content !== originalComment.content || commentForm.value.url !== originalComment.page.url || commentForm.value.category_id !== originalComment.category_id)
})

const loggedInUser = ref({pseudo: props.comment.user.pseudo});
const userAvatarUrl = computed(() => `https://ui-avatars.com/api/?name=${encodeURIComponent(loggedInUser.value.pseudo)}`);

async function submitUpdate() {
  if (commentForm.value.content.trim() === '') return;
  isSubmitting.value = true;

  try {
    const formData = new FormData();
    formData.append('content', commentForm.value.content);
    /*    formData.append('parent_id', commentForm.value.parent_id);*/
    formData.append('category_id', commentForm.value.category_id);
    formData.append('url', commentForm.value.url);

    console.log("content when trigger update : ", commentForm.value.content)
    const params = {
      content: commentForm.value.content,
      /*parent_id: commentForm.value.parent_id,*/
      category_id: commentForm.value.category_id,
      url: commentForm.value.url
    }
    console.log("Form Data :", formData)
    console.log("Params :", params)
    console.log("Comment Id:", props.comment.id)
    const response = await YowlService.updateComment(props.comment.id, formData);
    console.log("Data after update the comment : ", response.data)

    emit('updated', response.data);

    newContent.value = '';
    selectedImages.value = [];
    imagesPreviews.value = [];
    toast.success('Your post has been updated!');
  } catch (err) {
    toast.error(err.response?.data?.message || "An error has occurred.");
    console.log("Errors occured :", err.response?.data?.message)
  } finally {
    isSubmitting.value = false;
  }
}

function getImageUrl(imagePath) {
  const baseUrl = import.meta.env.VITE_API_URL.replace('/api', '');
  return `${baseUrl}/storage/${imagePath}`;
}
</script>
