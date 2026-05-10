<template>
  <form
    class="bg-white mb-[4%] w-[70%] rounded-lg py-4 px-8 shadow-md nunito"
    v-if="props.updateModal"
    @submit.prevent="submitUpdateCategory"
  >
    <div>
      <div class="flex lg:flex-nowrap flex-wrap gap-4">
        <div class="mb-4 w-[100%]">
          <div class="flex gap-1">
            <label for="nameCategory" class="mb-2 quicksand">Name Category</label>
            <span class="text-red-700 text-base">*</span>
          </div>
          <div>
            <input
              class="border border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
              type="text"
              id="nameCategoryUpdate"
              placeholder="Enter category name"
              v-model="nameCategoryUpdate"
            />
            <span class="text-red-600 italic" v-if="errors?.name">{{
              errors.name[0]
            }}</span>
          </div>
        </div>
        <div class="mb-4 w-[100%]">
          <div class="flex gap-1">
            <label for="descriptionCategoryUpdate" class="mb-2 quicksand"
              >Description Category</label
            >
           
          </div>
          <div>
            <input
              class="border border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
              type="text"
              id="descriptionCategoryUpdate"
              placeholder="Enter your description"
              v-model="descriptionCategoryUpdate"
            />
            <span class="text-red-600 italic" v-if="errors?.description">{{
              errors.description[0]
            }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="flex gap-6 w-full">
      <button
        type="button"
        @click="emit('close')"
        data-dialog-close="true"
        class="w-[10%] cursor-pointer border text-black border-gray-300 font-medium text-base rounded-lg"
      >
        Cancel
      </button>
      <button
        type="submit"
        class="text-white w-[10%] font-medium text-base cursor-pointer justify-center items-center bg-colorblue hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-100 rounded-lg px-5 py-2.5"
      >
        <div class="inline-flex gap-4">
          <div class="flex gap-2" v-if="categoryStore.loading === false">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="size-5 text-bold"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Save
          </div>
          <div v-else class="inline-flex gap-4">
            <VueSpinner size="20" color="white" />
          </div>
        </div>
      </button>
    </div>
  </form>

  <form
    class="bg-white mb-[4%] w-[70%] rounded-lg py-4 px-8 shadow-md nunito"
    v-if="props.addModal"
    @submit.prevent="submitPostCategory"
  >
    <div>
      <div class="flex lg:flex-nowrap flex-wrap gap-4">
        <div class="mb-4 w-[100%]">
          <div class="flex gap-1">
            <label for="nameCategory" class="mb-2 quicksand">Name Category</label>
            <span class="text-red-700 text-base">*</span>
          </div>
          <div>
            <input
              class="border border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
              type="text"
              id="nameCategory"
              placeholder="Enter category name"
              v-model="nameCategory"
            />
            <span class="text-red-600 italic" v-if="errors?.name">{{
              errors.name[0]
            }}</span>
          </div>
        </div>
        <div class="mb-4 w-[100%]">
          <div class="flex gap-1">
            <label for="descriptionCategory" class="mb-2 quicksand">Description Category</label>
            
          </div>
          <div>
            <input
              class="border border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
              type="text"
              id="descriptionCategory"
              placeholder="Enter your description"
              v-model="descriptionCategory"
            />
            <span class="text-red-600 italic" v-if="errors?.description">{{
              errors.description[0]
            }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="flex gap-6 w-full">
      <button
        type="button"
        @click="emit('close')"
        data-dialog-close="true"
        class="w-[10%] cursor-pointer border text-black border-gray-300 font-medium text-base rounded-lg"
      >
        Cancel
      </button>
      <button
        type="submit"
        class="text-white w-[10%] font-medium text-base cursor-pointer justify-center items-center bg-colorblue hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-100 rounded-lg px-5 py-2.5"
      >
        <div class="inline-flex gap-4">
          <div class="flex gap-2" v-if="categoryStore.loading === false">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="size-5 text-bold"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Create
          </div>

          <div v-else class="inline-flex gap-4">
            <VueSpinner size="20" color="white" />
          </div>
        </div>
      </button>
    </div>
  </form>
</template>
<script setup>
import { VueSpinner } from 'vue3-spinners'
const emit = defineEmits(['close'])
import { useCategoryStore } from '@/stores/category'
import { ref, watch } from 'vue'
import { toast } from 'vue-sonner'
const errors = ref({})
const nameCategory = ref('')
const descriptionCategory = ref('')
const categoryStore = useCategoryStore()

const nameCategoryUpdate = ref('')
const descriptionCategoryUpdate = ref('')
watch(
  () => categoryStore.listupdateCategory,
  (newValue) => {
    if (newValue) {
      nameCategoryUpdate.value = newValue.name
      descriptionCategoryUpdate.value = newValue.description
    }
  },
  { immediate: true },
)
const props = defineProps({
  addModal: Boolean,
  updateModal: Boolean,
})
async function submitPostCategory() {
  try {
    const params = {
      name: nameCategory.value,
      description: descriptionCategory.value,
    }

    await categoryStore.addCategory(params)
    errors.value ={}
    toast(`Creation of ${nameCategory.value} with success`)
    emit('close')
    nameCategory.value = ''
    descriptionCategory.value = ''
  } catch (error) {
    if (error.response.status === 422) {
      errors.value = error.response.data.errors
    }
  }
}

async function submitUpdateCategory() {
  try {
    const params = {
      name: nameCategoryUpdate.value,
      description: descriptionCategoryUpdate.value,
    }

    await categoryStore.updateCategory(categoryStore.listupdateCategory.id, params)
    errors.value ={}
    toast(`Modification of ${nameCategoryUpdate.value} with success`)
    emit('close')
    nameCategoryUpdate.value = ''
    descriptionCategoryUpdate.value = ''
  } catch (error) {
    console.log(error)
    console.log("error", errors.value)
    if (error.response.status === 422) {
      errors.value = error.response.data.errors
    }
  }
}
</script>
