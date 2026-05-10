<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center">
    <div
      class="absolute inset-0 bg-black/30 backdrop-blur-sm transition-opacity duration-300 opacity-100"
    ></div>

    <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full opacity-100">
      <div class="flex self-start w-full justify-end">
        <button
          type="button"
          @click="$emit('close')"
          data-dialog-close="true"
          class="text-gray-900 cursor-pointer mt-4 mr-4 absolute"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="size-6"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div class="flex items-center justify-between p-4 md:p-5 rounded-t border-gray-200">
        <div class="flex gap-8 items-start mt-4">
          <div class="p-3 rounded-full flex-shrink-0 bg-green-100">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="w-6 h-6 text-green-600"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
          </div>
          <div>
           <div>
             <span class="text-gray-900 quicksand text-lg">
              A verification email has been sent to your inbox. 
            </span>
           </div>
           <div>
             <span class="text-gray-900 quicksand text-lg font-bold mt-1">
              Please check your inbox.
            </span>
           </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup></script>
