<template>
  <div class="bg-white rounded-lg shadow p-4 sm:p-6 mt-6 sm:mt-8">
    <div class="mb-4 text-lg sm:text-xl quicksand text-gray-700 font-bold">Most Commented Sites</div>

    <!-- Container avec scroll horizontal sur mobile -->
    <div class="overflow-x-auto -mx-4 sm:mx-0">
      <div class="min-w-full inline-block align-middle">
        <div class="overflow-hidden">
          <table class="min-w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs sm:text-sm lg:text-base text-gray-700 uppercase bg-gray-50 quicksand">
              <tr>
                <th class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 text-left whitespace-nowrap">Domain</th>
                <th class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 text-left whitespace-nowrap">Number of Comments</th>
              </tr>
            </thead>
            <tbody class="text-xs sm:text-sm lg:text-base" v-if="adminUserStore.kpis.mostCommentedPages?.length > 0">
              <tr
                class="bg-white border-b border-gray-200 hover:bg-gray-50 transition-colors"
                v-for="(site, index) in adminUserStore.kpis.mostCommentedPages"
                :key="site.id || index"
              >
                <td class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 w-6 h-6 mr-3">
                      <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-xs font-bold text-blue-600">{{ index + 1 }}</span>
                      </div>
                    </div>
                    <div class="font-medium text-gray-900">
                      {{ site.domain }}
                    </div>
                  </div>
                </td>
                <td class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 whitespace-nowrap">
                  <div class="flex items-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                      {{ site.comment_count || 0 }} comments
                    </span>
                  </div>
                </td>
              </tr>
            </tbody>
            <tbody v-else>
              <tr>
                <td colspan="2" class="px-3 sm:px-4 lg:px-6 py-8 text-center text-gray-500">
                  <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                    </svg>
                    <p class="text-sm font-medium">No commented sites found</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="flex justify-center mt-3 sm:hidden">
      <div class="flex items-center text-xs text-gray-400">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
        </svg>
        <span>Scroll horizontally to see more</span>
        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
        </svg>
      </div>
    </div>
  </div>
</template>
<script setup>
import { useAdminUserStore } from '@/stores/user'
import { onMounted } from 'vue'

const adminUserStore = useAdminUserStore()
onMounted(async () => {
  await adminUserStore.getdashboardKpi()
})
</script>
