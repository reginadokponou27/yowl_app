<script setup>
import { RouterView } from 'vue-router'
import { Toaster } from 'vue-sonner';
import ImageModal from "@/components/ImageModal.vue";
</script>

<template>
  <Toaster  closeButtonPosition="top-left" position="top-right"/>
  <RouterView />
  <ImageModal />

</template>

