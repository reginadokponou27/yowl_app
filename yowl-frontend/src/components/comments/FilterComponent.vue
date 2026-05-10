<template>
  <div class="hidden lg:block w-[100%] h-full mx-auto ">
    <div
      class="px-7 quicksand font-medium bg-gradient-to-r from-[#F8F9FF] to-[#ECEAFF] bg-opacity-30  py-12 h-auto shadow-md rounded-2xl"
    >
      <div>
        <h1 class="font-semibold mb-2 text-base">Search</h1>
        <form @submit.prevent>
          <div class="relative mb-5">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
              <svg
                class="w-4 h-4 text-gray-500 dark:text-gray-400"
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 20 20"
              >
                <path
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"
                />
              </svg>
            </div>
            <input
              v-model="filters.search"
              type="search"
              id="default-search"
              class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-md outline-none bg-gray-50 focus:ring-blue-500 focus:border-[#7B68EE] dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
              placeholder="Enter the search word here..."
            />
          </div>
          <div class="mb-5">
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
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
          </div>
          <div class="mb-5">
            <label for="date" class="block mb-2 text-base font-semibold text-gray-900 dark:text-white"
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

          <div class="mb-5">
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

</template>

<script setup>
import { reactive, watch, defineProps, defineEmits } from 'vue'

const props = defineProps({
  categories: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['filters-changed'])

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
