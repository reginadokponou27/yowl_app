<script setup>
import { onMounted } from 'vue';

onMounted(() => {
  const elements = document.querySelectorAll('.stat-card')
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('opacity-100', 'translate-y-0')
      }
    })
  }, { threshold: 0.3 })

  elements.forEach((el) => observer.observe((el)))
})
</script>
<template>
    <section class="relative bg-[url(../assets/images/friends-looking-phone.jpg)] bg-cover bg-center text-white mt-20 rounded-[2.5rem] overflow-hidden mx-[5%] shadow-xl nunito pb-10">
      <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>
      <div class="relative z-10 flex flex-col md:flex-row justify-center items-center md:space-x-12 space-y-6 md:space-y-0 md:p-20">
        <div class="stat-card bg-white/10 backdrop-blur-md rounded-2xl p-8 text-center shadow-lg transition-all duration-700 opacity-0 translate-y-8 hover:scale-105 hover:bg-white/20 w-[90%] md:w-[80%]">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-icon lucide-users w-16 h-16 mx-auto mb-4 text-[#FFD700]"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/></svg>
          <h1 class="text-4xl font-extrabold mb-2 quicksand">999M+</h1>
          <p class="text-lg font-medium text-gray-200">Active users</p>
        </div>
        <div class="stat-card bg-white/10 backdrop-blur-md rounded-2xl p-8 text-center shadow-lg transition-all duration-700 opacity-0 translate-y-8 hover:scale-105 hover:bg-white/20 w-[90%] md:w-[80%]">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 mx-auto mb-4 text-[#FFD700]">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
          </svg>
          <h1 class="text-4xl font-extrabold mb-2 quicksand">150k+</h1>
          <p class="text-lg font-medium text-gray-200">Daily messages</p>
        </div>
        <div class="stat-card bg-white/10 backdrop-blur-md rounded-2xl p-8 text-center shadow-lg transition-all duration-700 opacity-0 translate-y-8 hover:scale-105 hover:bg-white/20 w-[90%] md:w-[80%]">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 mx-auto mb-4 text-[#FFD700]">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
          </svg>
          <h1 class="text-4xl font-extrabold mb-2 quicksand">99,9%</h1>
          <p class="text-lg font-medium text-gray-200">User Satisfaction</p>
        </div>
      </div>
    </section>
</template>

<style scoped>
.stat-card {
  transition: all 0.6 ease;
}
</style>
