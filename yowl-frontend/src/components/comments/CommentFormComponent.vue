<template>
  <form @submit.prevent="submitReply"
        class="flex flex-col gap-3 bg-white p-3 rounded-lg  shadow-sm">
    <div class="flex items-start gap-3">
      <img :src="userAvatarUrl" alt="Your avatar"
           class="w-10 h-10 rounded-full p-1 ring-2 ring-purple-200">
      <textarea
        v-model="newReplyContent"
        rows="2"
        :placeholder="placeholder"
        class="w-full rounded-lg px-3 py-2 text-sm focus:ring-purple-500 focus:border-purple-500 border-gray-300 resize-none outline-none transition"
        required
      ></textarea>
    </div>

    <div v-if="imagesPreviews.length > 0" class="flex gap-2 pl-12">
      <img v-for="(src, index) in imagesPreviews" :key="index" :src="src"
           class="w-16 h-16 object-cover rounded-md"/>
    </div>

    <div class="flex items-center justify-end gap-4">
      <label class="cursor-pointer text-gray-500 hover:text-purple-600">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
             stroke="currentColor" class="w-6 h-6">
          <path stroke-linecap="round" stroke-linejoin="round"
                d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm16.5-16.5h.008v.008h-.008V4.5Z"/>
        </svg>
        <input type="file" @change="handleImageSelection" multiple accept="image/*" class="hidden">
      </label>


      <button
        type="submit"
        :disabled="isSubmitting || newReplyContent.trim() === ''"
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
        <span v-else>Reply</span>
      </button>
    </div>
  </form>
</template>

<script setup>
import {ref, computed} from 'vue';
import YowlService from '@/services/service';
import {toast} from 'vue-sonner';

const props = defineProps({
  parentId: {type: Number, required: true},
  pageId: {type: Number, required: true},
  categoryId: {type: Number, required: true},
  placeholder: {type: String, default: 'Express yourself...'}
});

const emit = defineEmits(['reply-posted']);

const newReplyContent = ref('');
const isSubmitting = ref(false);

const selectedImages = ref([])
const imagesPreviews = ref([])

const loggedInUser = ref({pseudo: 'You'});
const userAvatarUrl = computed(() => `https://ui-avatars.com/api/?name=${encodeURIComponent(loggedInUser.value.pseudo)}`);

function handleImageSelection(event) {
  selectedImages.value = Array.from(event.target.files)
  imagesPreviews.value = selectedImages.value.map(file => URL.createObjectURL(file))
}

async function submitReply() {
  if (newReplyContent.value.trim() === '') return;
  isSubmitting.value = true;

  try {
    const formData = new FormData();
    formData.append('content', newReplyContent.value);
    formData.append('parent_id', props.parentId);
    formData.append('page_id', props.pageId);
    formData.append('category_id', props.categoryId);

    selectedImages.value.forEach(file => {
      formData.append('images[]', file)
    })

    const response = await YowlService.createComment(formData);

    emit('reply-posted', response.data);

    newReplyContent.value = '';
    selectedImages.value = [];
    imagesPreviews.value = [];
    toast.success('Your reply has been published!');
  } catch (err) {
    toast.error(err.response?.data?.message || "An error has occurred.");
  } finally {
    isSubmitting.value = false;
  }
}
</script>
