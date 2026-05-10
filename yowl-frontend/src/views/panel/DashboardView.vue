<template>
  <LayoutComponent>
    <div class="nunito px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6 lg:pt-8">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 mb-8 sm:mb-12 lg:mb-16">
        <div
          class="bg-white shadow rounded-lg p-4 sm:p-5 h-auto sm:h-[150px] flex flex-col sm:flex-row justify-center items-center gap-3 sm:gap-4"
        >
          <div class="flex flex-col sm:flex-row gap-3 sm:gap-6 lg:gap-10 items-center">
            <div
              class="p-3 rounded-full flex-shrink-0 w-12 h-12 sm:w-13 sm:h-13 flex justify-center items-center bg-purple-100 self-center"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5 sm:w-6 sm:h-6 text-purple-600"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"
                />
              </svg>
            </div>
            <div class="text-center sm:text-left">
              <p class="text-xl sm:text-2xl font-bold mb-2 sm:mb-4 quicksand">{{ adminUserStore.kpis.totalUsers }}</p>
              <p class="text-sm sm:text-base text-gray-600">Total number of users</p>
            </div>
          </div>
        </div>

        <div
          class="bg-white shadow rounded-lg p-4 sm:p-5 h-auto sm:h-[150px] flex flex-col sm:flex-row justify-center items-center gap-3 sm:gap-4"
        >
          <div class="flex flex-col sm:flex-row gap-3 sm:gap-6 lg:gap-10 items-center">
            <div
              class="p-3 rounded-full flex-shrink-0 w-12 h-12 sm:w-13 sm:h-13 flex justify-center items-center bg-blue-100 self-center"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"
                />
              </svg>
            </div>
            <div class="text-center sm:text-left">
              <p class="text-xl sm:text-2xl font-bold mb-2 sm:mb-4 quicksand">
                {{ adminUserStore.kpis.totalComments }}
              </p>
              <p class="text-sm sm:text-base text-gray-600">Total number of comments</p>
            </div>
          </div>
        </div>

        <div
          class="bg-white shadow rounded-lg p-4 sm:p-5 h-auto sm:h-[150px] flex flex-col sm:flex-row justify-center items-center gap-3 sm:gap-4"
        >
          <div class="flex flex-col sm:flex-row gap-3 sm:gap-6 lg:gap-10 items-center">
            <div
              class="p-3 rounded-full flex-shrink-0 w-12 h-12 sm:w-13 sm:h-13 flex justify-center items-center bg-green-100 self-center"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5 sm:w-6 sm:h-6 text-green-600"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"
                />
              </svg>
            </div>
            <div class="text-center sm:text-left">
              <p class="text-xl sm:text-2xl font-bold mb-2 sm:mb-4 quicksand">
                {{ adminUserStore.kpis.totalUsersLast30Days }}
              </p>
              <p class="text-sm sm:text-base text-gray-600">New registrations over the last 30 days</p>
            </div>
          </div>
        </div>

        <div
          class="bg-white shadow rounded-lg p-4 sm:p-5 h-auto sm:h-[150px] flex flex-col sm:flex-row justify-center items-center gap-3 sm:gap-4"
        >
          <div class="flex flex-col sm:flex-row gap-3 sm:gap-6 lg:gap-10 items-center">
            <div
              class="p-3 rounded-full flex-shrink-0 w-12 h-12 sm:w-13 sm:h-13 flex justify-center items-center bg-orange-100 self-center"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5 sm:w-6 sm:h-6 text-orange-600"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"
                />
              </svg>
            </div>
            <div class="text-center sm:text-left">
              <p class="text-xl sm:text-2xl font-bold mb-2 sm:mb-4 quicksand">
                {{ adminUserStore.kpis.totalPagesCommented }}
              </p>
              <p class="text-sm sm:text-base text-gray-600">Total number of sites mentioned</p>
            </div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6 lg:gap-8 mb-8 sm:mb-12 lg:mb-16">
        <EngagementRateCard :engagement-rate="adminUserStore.kpis.engagementRate" />
        <RetentionRateCard :retention-rate="adminUserStore.kpis.retentionRate" />
        <CommentsHealthCard :comments-health-score="adminUserStore.kpis.commentsHealthScore" />
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6 lg:gap-8 mb-8 sm:mb-12 lg:mb-16">
        <div class="flex flex-col text-center p-4 sm:p-6 rounded-lg shadow bg-white">
          <h2 class="font-semibold text-gray-700 mb-4 text-base sm:text-lg">New Users Per Month</h2>
          <div class="flex-grow flex items-center justify-center min-h-[250px] sm:min-h-[300px]">
            <BarChart/>
          </div>
        </div>

        <div class="flex flex-col text-center p-4 sm:p-6 rounded-lg shadow bg-white">
          <h2 class="font-semibold text-gray-700 mb-4 text-base sm:text-lg">Comments by Category</h2>
          <div class="flex-grow flex items-center justify-center min-h-[250px] sm:min-h-[300px]">
            <PieChart/>
          </div>
        </div>

        <div class="flex flex-col text-center p-4 sm:p-6 rounded-lg shadow bg-white lg:col-span-2 xl:col-span-1">
          <h2 class="font-semibold text-gray-700 mb-4 text-base sm:text-lg">Top 5 Domains</h2>
          <div class="flex-grow flex items-center justify-center min-h-[250px] sm:min-h-[300px]">
            <DomainPieChart/>
          </div>
        </div>
      </div>

      <div class="space-y-0">
        <TableComments/>
        <TableMostComment/>
      </div>
    </div>
  </LayoutComponent>
</template>
<script setup>
import LayoutComponent from '@/components/panel/LayoutComponent.vue'
import BarChart from '@/components/panel/BarChart.vue'
import PieChart from '@/components/panel/PieChart.vue'
import DomainPieChart from "@/components/panel/DomainPieChart.vue";
import TableComments from '@/components/panel/TableCommentsRecent.vue'
import TableMostComment from '@/components/panel/TableMostSites.vue'
import EngagementRateCard from '@/components/panel/EngagementRateCard.vue'
import RetentionRateCard from '@/components/panel/RetentionRateCard.vue'
import CommentsHealthCard from '@/components/panel/CommentsHealthCard.vue'
import {useAdminUserStore} from '@/stores/user'
import {onMounted} from 'vue'

const adminUserStore = useAdminUserStore()
onMounted(async () => {
  await adminUserStore.getdashboardKpi()
  console.log("KPIS", adminUserStore.kpis)
})


</script>
