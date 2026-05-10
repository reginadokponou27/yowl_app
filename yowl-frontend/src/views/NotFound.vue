<template>
  <layoutInterface>
    <div class="text-center nunito px-4">
      <img src="../assets/images/creative.jpg" class="w-[30%] mx-auto" alt="" />
      <h1
        class="text-5xl font-bold bg-gradient-to-r bg-clip-text from-[#6C63FF] to-[#ED1E79] text-transparent quicksand"
      >
        Error 404- Page not found
      </h1>
      <p class="mt-6 text-lg font-medium text-pretty text-gray-500 sm:text-xl/8 nunito">
        Sorry,we couldn't find the page you're looking for
      </p>
      <div class="mt-10 flex items-center justify-center gap-x-6 mb-8">
        <RouterLink
          to="/"
          class="rounded-md bg-colorviolet px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
          >Go back home</RouterLink
        >
      </div>
    </div>
  </layoutInterface>
</template>

<script setup>
import { RouterLink } from 'vue-router'
import layoutInterface from '@/components/layouts/layout-interface.vue'
</script>
