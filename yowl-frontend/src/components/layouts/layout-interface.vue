<template>
  <div
    class="min-h-screen flex flex-col justify-between  overflow-hidden relative text-gray-800"
  >
    <HeaderComponent />
    <slot />
    <FooterComponent />
  </div>
</template>
<script setup>
import HeaderComponent from './HeaderComponent.vue'
import FooterComponent from './FooterComponent.vue'
</script>
