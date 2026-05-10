<template>
  <div v-if="isVisible" @click="closeModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4 transition-opacity duration-300">
    <button @click.stop="closeModal" class="absolute top-4 right-4 text-white text-3xl font-bold">&times;</button>
    <img
      :src="imageUrl"
      alt="Image en grand"
      @click.stop
      class="max-w-full max-h-full object-contain rounded-lg shadow-xl"
    >
  </div>
</template>

<script setup>
import { useImageModal } from '@/composables/useImageModal';

const { isVisible, imageUrl, closeModal } = useImageModal();
</script>
