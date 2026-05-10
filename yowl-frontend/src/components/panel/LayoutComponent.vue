<template>
  <div class="flex w-full flex-shrink-0 nunito relative">
    <!-- Sidebar -->
    <div
      class="fixed lg:relative lg:basis-[15%] bg-white rounded-tr-xl rounded-br-xl z-40 h-full transition-all duration-300 ease-in-out"
      :class="[
        isMobile ? 'w-64' : 'basis-[15%]',
        isMobile && isSidebarOpen ? 'animate-fade-right animate-duration-300 translate-x-0' : '',
        isMobile && !isSidebarOpen ? 'animate-fade-left animate-duration-300 -translate-x-full' : '',
        !isMobile ? 'translate-x-0' : ''
      ]"
    >
      <SidebarComponent />
    </div>

    <div
      class="flex flex-col h-screen justify-between bg-colorgris transition-all duration-300 ease-in-out relative"
      :class="[
        isMobile ? 'w-full' : 'basis-[85%]',
        isMobile ? 'ml-0' : ''
      ]"
    >
      <div class="relative">
        <button
          v-if="isMobile"
          @click="toggleSidebar"
          class="fixed top-4 left-4 z-50 bg-white p-2 rounded-lg shadow-lg lg:hidden hover:bg-gray-50 transition-colors"
          aria-label="Toggle menu"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="w-6 h-6 text-gray-700 transition-transform duration-300"
            :class="isSidebarOpen ? 'rotate-90' : ''"
          >
            <path
              v-if="!isSidebarOpen"
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"
            />
            <path
              v-else
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>

        <MenuComponent />
      </div>

      <div class="mb-auto h-screen overflow-scroll bg-[#f4f5f9]">
        <slot/>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import MenuComponent from './MenuComponent.vue'
import SidebarComponent from './SidebarComponent.vue'

const isSidebarOpen = ref(false)
const isMobile = ref(false)

const checkMobile = () => {
  isMobile.value = window.innerWidth < 1024 // lg breakpoint
  if (!isMobile.value) {
    isSidebarOpen.value = false
  }
}

const toggleSidebar = () => {
  isSidebarOpen.value = !isSidebarOpen.value
}

const closeSidebar = () => {
  isSidebarOpen.value = false
}

onMounted(() => {
  checkMobile()
  window.addEventListener('resize', checkMobile)
})

onUnmounted(() => {
  window.removeEventListener('resize', checkMobile)
})
</script>
