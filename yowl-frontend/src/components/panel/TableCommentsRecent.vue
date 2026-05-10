<template>
  <div class="bg-white rounded-lg shadow p-4 sm:p-6">
    <div class="mb-4 text-lg sm:text-xl quicksand text-gray-700 font-bold">Recent Comments</div>

    <!-- Container avec scroll horizontal sur mobile -->
    <div class="overflow-x-auto -mx-4 sm:mx-0">
      <div class="min-w-full inline-block align-middle">
        <div class="overflow-hidden">
          <table class="min-w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs sm:text-sm lg:text-base text-gray-700 uppercase bg-gray-50 quicksand">
              <tr>
                <th class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 text-left whitespace-nowrap">Pseudo</th>
                <th class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 text-left whitespace-nowrap">Category Name</th>
                <th class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 text-left whitespace-nowrap">Content</th>
                <th class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 text-left whitespace-nowrap">Upvotes</th>
                <th class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 text-left whitespace-nowrap">Downvotes</th>
              </tr>
            </thead>
            <tbody class="text-xs sm:text-sm lg:text-base" v-if="adminUserStore.kpis.fourMostRecentComments?.length > 0">
              <tr
                class="bg-white border-b border-gray-200 hover:bg-gray-50 transition-colors"
                v-for="comment in adminUserStore.kpis.fourMostRecentComments"
                :key="comment.id"
              >
                <td class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 whitespace-nowrap font-medium text-gray-900">
                  {{ comment.user?.pseudo || 'N/A' }}
                </td>
                <td class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ comment.category?.name || 'Uncategorized' }}
                  </span>
                </td>
                <td class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 max-w-xs">
                  <div class="truncate" :title="comment.content">
                    {{ comment.content }}
                  </div>
                </td>
                <td class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    {{ comment.upvotes || 0 }}
                  </span>
                </td>
                <td class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 whitespace-nowrap">
                  <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    {{ comment.downvotes || 0 }}
                  </span>
                </td>
              </tr>
            </tbody>
            <tbody v-else>
              <tr>
                <td colspan="5" class="px-3 sm:px-4 lg:px-6 py-8 text-center text-gray-500">
                  <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                    <p class="text-sm font-medium">No comments found</p>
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
