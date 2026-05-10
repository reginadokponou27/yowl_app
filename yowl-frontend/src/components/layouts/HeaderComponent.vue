<template>
  <div>
    <header class="bg-white shadow-lg md:rounded-sm w-full h-[80px] relative quicksand z-50 ">
      <div class="flex justify-between items-center px-4 h-full">
        <div>
          <RouterLink to="/">
            <img src="../../assets/images/logowithtitle.svg" alt="logo" class="size-25" />
          </RouterLink>
        </div>

        <div class="lg:flex lg:justify-center gap-x-5 hidden">
          <RouterLink to="/" class="nav-link  hover:scale-120 transition-all duration-300" active-class="!text-[#8224E3] ">Home</RouterLink>
          <RouterLink v-if="auth?.isAuthenticated" to="/comments" class="nav-link hover:scale-120 transition-all duration-300" active-class="!text-[#8224E3] ">Yowl Space</RouterLink>
          <RouterLink to="/about" class="nav-link hover:scale-120 transition-all duration-300" active-class="!text-[#8224E3] ">About YOWL</RouterLink>
          <RouterLink to="/contact" class="nav-link hover:scale-120 transition-all duration-300" active-class="!text-[#8224E3] ">Contact</RouterLink>
        </div>

        <div class="lg:flex gap-4 lg:items-center hidden">
          <template v-if="!auth?.isAuthenticated">
            <RouterLink
              to="/login"
              class="px-8 py-3 rounded-full border-2 border-[#6C63FF] text-[#6C63FF] font-semibold cursor-pointer hover:shadow-xl hover:scale-105 transition-all duration-300"
              >Sign In</RouterLink
            >
            <RouterLink
              to="/signup"
              class="px-8 py-3 rounded-full bg-gradient-to-r from-[#6C63FF] to-[#ED1E79] text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300"
              >Sign Up</RouterLink
            >
          </template>
          <div v-else class="relative flex items-center justify-center">
            <button @click="toggleUserMenu" class="focus:outline-none">
              <img
                :src="auth.user?.avatar_url || '/src/assets/icons/utilisateur.png'"
                alt="User Avatar"
                class="w-10 h-10 cursor-pointer rounded-full object-cover border-2 border-gray-200"
              />
            </button>
            <div
              v-if="isUserMenuOpen"
              @click="closeUserMenu"
              class="absolute right-0 top-12 mt-2 py-2 w-48 bg-white rounded-md shadow-xl z-20"
            >
              <div v-if="auth.isAdmin">
                <RouterLink
                  to="/profile-admin"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >Admin Dashboard</RouterLink
                >
              </div>
              <div v-else-if="auth.isModerator">
                <RouterLink
                  to="/profile-admin"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >Moderator Dashboard</RouterLink
                >
              </div>
              <div v-else>
                <RouterLink
                  to="/comments"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >YOWL Space</RouterLink
                >
              </div>

              <a
                @click.prevent="handleLogout"
                href="#"
                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                >Logout</a
              >
            </div>
          </div>
        </div>

        <button @click="toggleMobileMenu" class="text-black p-2 lg:hidden">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="black"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="size-8"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"
            />
          </svg>
        </button>

        <div
          v-if="isMobileMenuOpen"
          class="lg:hidden absolute top-[80px] flex justify-center items-center w-full left-0 animate-fade-down animate-ease-in-out bg-white shadow-lg"
        >
          <div class="flex flex-col gap-4 p-4 text-center">
            <RouterLink to="/" @click="closeMobileMenu" active-class="!text-[#8224E3] " class="nav-link hover:scale-120 transition-all duration-300" >Home</RouterLink>
            <RouterLink v-if="auth?.isAuthenticated" to="/comments" class="nav-link hover:scale-120 transition-all duration-300"  @click="closeMobileMenu"
              active-class="!text-[#8224E3] ">All Comments</RouterLink
            >
            <RouterLink to="/about" @click="closeMobileMenu" active-class="!text-[#8224E3] " class="nav-link hover:scale-120 transition-all duration-300" >About YOWL</RouterLink>
            <RouterLink to="/contact" @click="closeMobileMenu" active-class="!text-[#8224E3] " class="nav-link hover:scale-120 transition-all duration-300" >Contact</RouterLink>

            <div class="border-t pt-4">
              <template v-if="!auth?.isAuthenticated">
                <div class="flex flex-col gap-4">
                  <RouterLink
                    to="/login"
                    class="px-8 py-3 rounded-full border-2 border-[#6C63FF] text-[#6C63FF] font-semibold"
                    >Sign In</RouterLink
                  >
                  <RouterLink
                    to="/signup"
                    class="px-8 py-3 rounded-full bg-gradient-to-r from-[#6C63FF] to-[#ED1E79] text-white font-semibold shadow-lg"
                    >Sign Up</RouterLink
                  >
                </div>
              </template>
              <template v-else>
                <div class="flex flex-col gap-2 items-center">
                  <img
                    :src="auth.user?.avatar_url || '/src/assets/icons/utilisateur.png'"
                    alt="User Avatar"
                    class="w-10 h-10 cursor-pointer rounded-full object-cover border-2 border-gray-200 mb-2"
                  />
                   <div v-if="auth.isAdmin">
                <RouterLink
                  to="/profile-admin"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  @click="closeMobileMenu"
                  >Admin Dashboard</RouterLink
                >
              </div>
              <div v-else-if="auth.isModerator">
                <RouterLink
                  to="/profile-admin"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  @click="closeMobileMenu"
                  >Moderator Dashboard</RouterLink
                >
              </div>
              <div v-else>
                <RouterLink
                  to="/comments"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  @click="closeMobileMenu"
                  >YOWL Space</RouterLink
                >
              </div>
                  <a @click.prevent="handleLogout" href="#" class="w-full py-2 text-red-500"
                    >Logout</a
                  >
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>
    </header>
  </div>
</template>

<script setup>
import { RouterLink } from 'vue-router'
import { ref, onUnmounted, onMounted } from 'vue'
import { useAuthStore } from '@/stores/authstore'

const auth = useAuthStore()

const isMobileMenuOpen = ref(false)
const isUserMenuOpen = ref(false)

const toggleMobileMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
  isUserMenuOpen.value = false
}

const closeMobileMenu = () => {
  isMobileMenuOpen.value = false
}

const toggleUserMenu = () => {
  isUserMenuOpen.value = !isUserMenuOpen.value
  isMobileMenuOpen.value = false
}

const closeUserMenu = () => {
  isUserMenuOpen.value = false
}

const handleLogout = () => {
  auth.logout()
  closeMobileMenu()
  closeUserMenu()
}

const handleClickOutside = (event) => {
  if (!event.target.closest('header')) {
    closeMobileMenu()
    closeUserMenu()
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>
