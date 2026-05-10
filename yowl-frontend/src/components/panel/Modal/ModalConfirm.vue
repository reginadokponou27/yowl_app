<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center nunito">
    <div
      class="absolute inset-0 bg-black/30 backdrop-blur-sm transition-opacity duration-300 opacity-100"
    ></div>
    <form @submit.prevent="$emit('update')" >
      <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full opacity-100">
        <div class="flex items-center justify-between p-4 md:p-5 rounded-t border-gray-200">
          <div class="flex gap-8 items-start">
            <div class="p-3 rounded-full flex-shrink-0 bg-yellow-100">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-6 h-6 text-yellow-600"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"
                />
              </svg>
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-2xl mb-4">Confirm Modification</div>
              <div class="text-base text-gray-900">
                Are you sure you want to update your profile?
              </div>
              <div class="text-base text-gray-900 mt-2">This action is irreversible.</div>
            </div>
          </div>
        </div>
        <div class="p-6">
          <div class="flex gap-6 w-full justify-end">
            <button
              type="button"
              @click="$emit('close')"
              data-dialog-close="true"
              class="text-gray-900 cursor-pointer border border-gray-300 font-medium text-base rounded-lg px-5 py-2.5"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="text-white font-medium text-base inline-flex gap-2 cursor-pointer justify-center items-center bg-yellow-600 focus:ring-4 focus:outline-none rounded-lg px-5 py-2.5"
            >
              <div v-if="auth.loading === false" class="inline-flex gap-4">Confirm</div>
              <div v-else class="inline-flex gap-4">
                <VueSpinner size="20" color="white" />
              </div>
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>

import { VueSpinner } from 'vue3-spinners'
import { useAuthStore } from '@/stores/authstore';
const auth=useAuthStore()
</script>
