<template>
  <div class="bg-white shadow rounded-lg p-4 sm:p-5 h-auto min-h-[180px] sm:min-h-[200px] flex flex-col justify-between">
    <div class="flex justify-between items-start">
      <div class="flex-1">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 mb-4">
          <div
            class="p-2 sm:p-3 rounded-full flex-shrink-0 w-10 h-10 sm:w-13 sm:h-13 flex justify-center items-center"
            :class="getEngagementColorClass(engagementRate.rate)"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="w-4 h-4 sm:w-6 sm:h-6"
              :class="getEngagementIconColor(engagementRate.rate)"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.58-5.84a14.98 14.98 0 0 1 12.12 6.16A14.98 14.98 0 0 1 8.41 9.631m5.96-5.96a6 6 0 1 1 5.84 7.38"
              />
            </svg>
          </div>
          <div class="flex-1">
            <h3 class="text-base sm:text-lg font-semibold text-gray-700 mb-1">Engagement Rate</h3>
            <p class="text-2xl sm:text-3xl font-bold quicksand" :class="getEngagementTextColor(engagementRate.rate)">
              {{ formatPercentage(engagementRate.rate) }}%
            </p>
          </div>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-2 mb-3">
          <div
            class="h-2 rounded-full transition-all duration-300"
            :class="getEngagementProgressColor(engagementRate.rate)"
            :style="{ width: `${Math.min(engagementRate.rate, 100)}%` }"
          ></div>
        </div>

        <div class="flex flex-col sm:flex-row justify-between text-xs sm:text-sm text-gray-600 gap-1 sm:gap-0">
          <span>{{ engagementRate.activeUsers }} active users</span>
          <span>{{ engagementRate.totalUsers }} total users</span>
        </div>
        <p class="text-xs text-gray-500 mt-1 truncate">{{ engagementRate.period }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>

const props = defineProps({
  engagementRate: {
    type: Object,
    required: true,
    default: () => ({
      rate: 0,
      activeUsers: 0,
      totalUsers: 0,
      period: ''
    })
  }
})

const formatPercentage = (value) => {
  return Number(value).toFixed(1)
}

const getEngagementColorClass = (rate) => {
  if (rate >= 70) return 'bg-green-100'
  if (rate >= 50) return 'bg-yellow-100'
  if (rate >= 30) return 'bg-orange-100'
  return 'bg-red-100'
}

const getEngagementIconColor = (rate) => {
  if (rate >= 70) return 'text-green-600'
  if (rate >= 50) return 'text-yellow-600'
  if (rate >= 30) return 'text-orange-600'
  return 'text-red-600'
}

const getEngagementTextColor = (rate) => {
  if (rate >= 70) return 'text-green-600'
  if (rate >= 50) return 'text-yellow-600'
  if (rate >= 30) return 'text-orange-600'
  return 'text-red-600'
}

const getEngagementProgressColor = (rate) => {
  if (rate >= 70) return 'bg-green-500'
  if (rate >= 50) return 'bg-yellow-500'
  if (rate >= 30) return 'bg-orange-500'
  return 'bg-red-500'
}
</script>
