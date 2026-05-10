<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center nunito">
    <div
      class="absolute inset-0 bg-black/30 backdrop-blur-sm transition-opacity duration-300 opacity-100"
    ></div>
    <form @submit.prevent="$emit('changerole')" v-if="props.isUser">
      <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full opacity-100">
        <div class="flex items-center justify-between p-4 md:p-5 rounded-t border-gray-200">
          <div class="flex gap-8 items-start">
            <div class="p-3 rounded-full flex-shrink-0 bg-red-100">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                fill="currentColor"
                class="bi bi-exclamation-triangle w-6 h-6 text-red-600"
                viewBox="0 0 16 16"
              >
                <path
                  d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.15.15 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.2.2 0 0 1-.054.06.1.1 0 0 1-.066.017H1.146a.1.1 0 0 1-.066-.017.2.2 0 0 1-.054-.06.18.18 0 0 1 .002-.183L7.884 2.073a.15.15 0 0 1 .054-.057m1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767z"
                />
                <path
                  d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"
                />
              </svg>
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-2xl mb-4">
                Confirm assignation of administrative rights
              </div>
              <div class="text-base text-gray-900">
                Are you sure you want to update this user {{ props.pseudo }} with admin's role
                privileges ?
              </div>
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
              class="text-white font-medium text-base inline-flex gap-2 cursor-pointer justify-center items-center bg-red-600 focus:ring-4 focus:outline-none rounded-lg px-5 py-2.5"
            >
              <div v-if="userAdmin.loading === false" class="inline-flex gap-4">Confirm</div>
              <div v-else class="inline-flex gap-4">
                <VueSpinner size="20" color="white" />
              </div>
            </button>
          </div>
        </div>
      </div>
    </form>
    <form @submit.prevent="$emit('changerole')" v-if="!props.isUser">
      <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full opacity-100">
        <div class="flex items-center justify-between p-4 md:p-5 rounded-t border-gray-200">
          <div class="flex gap-8 items-start">
            <div class="p-3 rounded-full flex-shrink-0 bg-green-100">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                fill="currentColor"
                class="bi bi-exclamation-triangle w-6 h-6 text-green-600"
                viewBox="0 0 16 16"
              >
                <path
                  d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.15.15 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.2.2 0 0 1-.054.06.1.1 0 0 1-.066.017H1.146a.1.1 0 0 1-.066-.017.2.2 0 0 1-.054-.06.18.18 0 0 1 .002-.183L7.884 2.073a.15.15 0 0 1 .054-.057m1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767z"
                />
                <path
                  d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"
                />
              </svg>
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-2xl mb-4">
                Confirm assignation of user rights
              </div>
              <div class="text-base text-gray-900">
                  Are you sure you want to update this admin {{ props.pseudo }} with user's role
                privileges ?
              </div>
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
              class="text-white font-medium text-base inline-flex gap-2 cursor-pointer justify-center items-center bg-green-600 focus:ring-4 focus:outline-none rounded-lg px-5 py-2.5"
            >
              <div v-if="userAdmin.loading === false" class="inline-flex gap-4">Confirm</div>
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
import { useAdminUserStore } from '@/stores/user'
const userAdmin = useAdminUserStore()
const props = defineProps({
  pseudo: String,
  isUser: Boolean,
})
</script>
