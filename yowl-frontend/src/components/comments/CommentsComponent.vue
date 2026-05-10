<template>
  <div class="px-4 pb-4 nunito lg:w-full">
    <div class="h-screen">
      <form
        @submit.prevent="submitPrincipalComment"
        class="flex flex-col gap-3 bg-gray-100 p-3 rounded-2xl shadow-md mb-8"
      >
        <div class="flex items-start gap-4">
          <img
            src="https://ui-avatars.com/api/?name=Vous"
            alt="User profile"
            class="w-10 h-10 rounded-full p-1 ring-1 ring-[#7B68EE]"
          />
          <textarea
            v-model="newCommentContent"
            rows="3"
            placeholder="Say something..."
            class="flex-1 rounded-md px-3 py-2 text-sm bg-gray-50 border border-gray-300 resize-none outline-none focus:ring-1 focus:ring-[#7B68EE] mb-4 placeholder:text-black/80 placeholder:text-lg placeholder:quicksand"
            required
          ></textarea>
        </div>

        <div v-if="imagePreviews.length > 0" class="flex flex-wrap gap-2 pl-12 mt-2">
          <div
            v-for="(src, index) in imagePreviews"
            :key="index"
            class="relative w-20 h-20 rounded-md overflow-hidden group"
          >
            <img :src="src" class="w-full h-full object-cover" />
            <button
              @click.prevent="removeImage(index)"
              class="absolute top-0 right-0 bg-red-500 text-white rounded-full p-1 text-xs opacity-0 group-hover:opacity-100 transition-opacity"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke="currentColor"
                class="w-3 h-3"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
        <div class="flex justify-between w-[100%]">
          <div class="flex gap-4 w-[50%] justify-start">
            <div class="flex justify-center items-center">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="currentColor"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-7 text-[#6b7280] cursor-pointer hover:text-purple-600 mr-auto"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm16.5-16.5h.008v.008h-.008V4.5Z"
                />
              </svg>
              <input
                type="file"
                @change="handleImageSelection"
                multiple
                accept="image/*"
                class="hidden"
              />
            </div>
            <input
              v-model="newUrl"
              type="url"
              name="url-field"
              id="url-field"
              placeholder="Parse the target site url here..."
              class="rounded-lg px-3 py-2 text-black w-[50%] resize-none outline-none focus:ring-1 focus:ring-purple-500 placeholder:text-lg"
            />
          </div>
          <div class="flex gap-4 w-[50%] justify-end">
            <select
              v-model="selectedCategoryId"
              class="cursor-pointer w-[30%] bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
              required
            >
              <option :value="null" disabled>Select a category</option>
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="bg-colorblue rounded-lg py-2 px-5 text-white cursor-pointer hover:bg-purple-700 disabled:bg-gray-400"
            >
              Post
            </button>
          </div>
        </div>
      </form>
      <div
        class="lg:hidden border-gray-300 flex flex-col w-full overflow-hidden mt-5"
        id="mobile-filter-container"
      >
        <div class="flex flex-row w-full form-border-bottom h-[54.16px]" id="mobile-filter-toggle">
          <div class="w-full mt-4 text-[21px] pb-5">Filters</div>
          <span
            class="transition-transform group-open:-rotate-180 self-center"
            id="mobile-filter-arrow"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 20 20"
              stroke-width="1.5"
              stroke="currentColor"
              class="size-5 text-black stroke-3 mr-1"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M19.5 8.25l-7.5 7.5-7.5-7.5"
              />
            </svg>
          </span>
        </div>

        <div class="w-[100%] h-full mb-4">
          <div
            class="px-4 quicksand font-medium bg-white bg-opacity-30 py-8 h-auto shadow-md rounded-2xl"
          >
            <div>
              <form @submit.prevent>
                <div class="flex mb-5 gap-4 justify-between">
                  <div class="w-[50%]">
                    <label
                      for="date"
                      class="block mb-2 text-base font-semibold text-gray-900 dark:text-white"
                      >Search</label
                    >

                    <input
                      v-model="filters.search"
                      type="search"
                      id="default-search"
                      class="block w-full p-2.5 text-sm text-gray-900 border border-gray-300 rounded-md outline-none bg-gray-50 focus:ring-blue-500 focus:border-[#7B68EE] dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                      placeholder="Enter the search word here..."
                    />
                  </div>
                  <div class="w-[50%]">
                    <label
                      for="category"
                      class="block mb-2 text-base font-semibold text-gray-900 dark:text-white"
                      >Category</label
                    >
                    <select
                      v-model="filters.category"
                      id="category"
                      class="cursor-pointer bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-[#7B68EE] block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    >
                      <option value="">All categories</option>
                      <option
                        v-for="category in categories"
                        :key="category.id"
                        :value="category.id"
                      >
                        {{ category.name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="mb-5 gap-4 flex justify-between">
                  <div class="w-[50%]">
                    <label
                      for="date"
                      class="block mb-2 text-base font-semibold text-gray-900 dark:text-white"
                      >Date</label
                    >
                    <select
                      v-model="filters.date"
                      id="date"
                      class="cursor-pointer bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-[#7B68EE] block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    >
                      <option value="" selected>Recent</option>
                      <option value="week">Last week</option>
                      <option value="month">Last month</option>
                      <option value="year">Last year</option>
                    </select>
                  </div>

                  <div class="w-[50%]">
                    <label
                      for="has_images"
                      class="block mb-2 text-base font-semibold text-gray-900 dark:text-white"
                      >Images</label
                    >
                    <select
                      v-model="filters.has_images"
                      id="has_images"
                      class="cursor-pointer bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-[#7B68EE] block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    >
                      <option value="">All comments</option>
                      <option value="with">With images</option>
                      <option value="without">Without images</option>
                    </select>
                  </div>
                </div>

                <div class="flex items-center justify-center">
                  <button
                    @click="clearFilters"
                    class="px-5 py-2 w-auto bg-[#e2d4f7] rounded-md text-[#6f2bd9] font-bold cursor-pointer hover:bg-purple-300"
                  >
                    Clear all filter
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="overflow-y-scroll h-full space-y-6 no-scrollbar">
        <div v-if="isLoading" class="text-center text-gray-500">Loading comments...</div>
        <div v-else-if="error" class="text-center text-red-500">{{ error }}</div>
        <div v-else-if="comments.length === 0" class="text-center text-gray-500">
          No comments to display.
        </div>

        <CommentComponent
          v-else
          v-for="comment in comments"
          :key="comment.id"
          :comment="comment"
          :categories="props.categories"
          @comment-deleted="handleCommentDeleted"
          @comment-updated="handleCommentUpdated"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, defineProps, defineEmits, reactive, watch } from 'vue'
import YowlService from '@/services/service'
import { toast } from 'vue-sonner'
import CommentComponent from './CommentComponent.vue'

const props = defineProps({
  comments: { type: Array, required: true },
  isLoading: { type: Boolean, required: true },
  error: { type: String, default: null },
  categories: { type: Array, required: true },
})

const emit = defineEmits([
  'comment-posted',
  'comment-deleted',
  'comment-updated',
  'filters-changed',
])

const newCommentContent = ref('')
const selectedCategoryId = ref(null)
const isSubmitting = ref(false)
const newUrl = ref('')
const selectedImages = ref([])
const imagePreviews = ref([])

document.addEventListener('DOMContentLoaded', function () {
  let isMobileFilterExpended = false
  const filterContainer = document.getElementById('mobile-filter-container')
  const filterToggle = document.getElementById('mobile-filter-toggle')
  const filterArrow = document.getElementById('mobile-filter-arrow')
  filterToggle.addEventListener('click', () => {
    if (isMobileFilterExpended) {
      filterArrow.style.transform = 'rotate(0deg)'
      filterContainer.style.height = '54.16px'
    } else {
      filterArrow.style.transform = 'rotate(180deg)'
      filterContainer.style.height = 'auto'
    }
    isMobileFilterExpended = !isMobileFilterExpended
  })
})

function handleImageSelection(event) {
  selectedImages.value = Array.from(event.target.files)
  imagePreviews.value = imagePreviews.value.concat(
    selectedImages.value.map((file) => URL.createObjectURL(file)),
  )
}

function removeImage(index) {
  URL.revokeObjectURL(imagePreviews.value[index])
  imagePreviews.value.splice(index, 1)
  selectedImages.value.splice(index, 1)
}

async function submitPrincipalComment() {
  if (!newCommentContent.value || !selectedCategoryId.value) {
    toast.error('Please fill in the content and select a category.')
    return
  }
  isSubmitting.value = true

  try {
    const formData = new FormData()
    formData.append('content', newCommentContent.value)
    formData.append('category_id', selectedCategoryId.value)
    formData.append('url', newUrl.value ? newUrl.value : window.location.href)
    selectedImages.value.forEach((file) => {
      formData.append('images[]', file)
    })

    await YowlService.createComment(formData)
    toast.success('Comment successfully posted!')

    emit('comment-posted')

    newCommentContent.value = ''
    newUrl.value = ''
    selectedCategoryId.value = null
    selectedImages.value = []
    imagePreviews.value = []
  } catch (err) {
    console.log(err)
    toast.error('An error occurred during publication.')
  } finally {
    isSubmitting.value = false
  }
}

function handleCommentDeleted(deletedId) {
  emit('comment-deleted', deletedId)
}

function handleCommentUpdated(updatedComment) {
  emit('comment-updated', updatedComment)
}

const initialFilters = {
  search: '',
  category: '',
  date: '',
  has_images: '',
}

const filters = reactive({ ...initialFilters })

watch(filters, (newFilters) => {
  emit('filters-changed', newFilters)
})

function clearFilters() {
  Object.assign(filters, initialFilters)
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
