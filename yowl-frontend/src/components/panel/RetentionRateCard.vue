<template>
  <div class="bg-white shadow rounded-lg p-4 sm:p-5 h-auto min-h-[180px] sm:min-h-[200px] flex flex-col justify-between">
    <div class="flex justify-between items-start">
      <div class="flex-1">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 mb-4">
          <div
            class="p-2 sm:p-3 rounded-full flex-shrink-0 w-10 h-10 sm:w-13 sm:h-13 flex justify-center items-center"
            :class="getRetentionColorClass(retentionRate.rate)"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="w-4 h-4 sm:w-6 sm:h-6"
              :class="getRetentionIconColor(retentionRate.rate)"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"
              />
            </svg>
          </div>
          <div class="flex-1">
            <h3 class="text-base sm:text-lg font-semibold text-gray-700 mb-1">Retention Rate</h3>
            <p class="text-2xl sm:text-3xl font-bold quicksand" :class="getRetentionTextColor(retentionRate.rate)">
              {{ formatPercentage(retentionRate.rate) }}%
            </p>
          </div>
        </div>

        <div class="flex items-center justify-center mb-3">
          <div class="relative w-12 h-12 sm:w-16 sm:h-16">
            <svg class="w-12 h-12 sm:w-16 sm:h-16 transform -rotate-90" viewBox="0 0 100 100">
              <circle
                cx="50"
                cy="50"
                r="45"
                stroke="currentColor"
                stroke-width="8"
                fill="transparent"
                class="text-gray-200"
              />
              <circle
                cx="50"
                cy="50"
                r="45"
                stroke="currentColor"
                stroke-width="8"
                fill="transparent"
                :class="getRetentionIconColor(retentionRate.rate)"
                :stroke-dasharray="circumference"
                :stroke-dashoffset="circumference - (retentionRate.rate / 100) * circumference"
                class="transition-all duration-300"
              />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-xs sm:text-sm font-bold" :class="getRetentionTextColor(retentionRate.rate)">
                {{ Math.round(retentionRate.rate) }}%
              </span>
            </div>
          </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-between text-xs sm:text-sm text-gray-600 gap-1 sm:gap-0">
          <span>{{ retentionRate.activeRetainedUsers }} retained</span>
          <span>{{ retentionRate.totalUsersFromPeriod }} from period</span>
        </div>
        <p class="text-xs text-gray-500 mt-1 truncate">{{ retentionRate.period }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  retentionRate: {
    type: Object,
    required: true,
    default: () => ({
      rate: 0,
      activeRetainedUsers: 0,
      totalUsersFromPeriod: 0,
      period: ''
    })
  }
})

const circumference = computed(() => 2 * Math.PI * 45)

const formatPercentage = (value) => {
  return Number(value).toFixed(1)
}

const getRetentionColorClass = (rate) => {
  if (rate >= 80) return 'bg-emerald-100'
  if (rate >= 60) return 'bg-blue-100'
  if (rate >= 40) return 'bg-yellow-100'
  return 'bg-red-100'
}

const getRetentionIconColor = (rate) => {
  if (rate >= 80) return 'text-emerald-600'
  if (rate >= 60) return 'text-blue-600'
  if (rate >= 40) return 'text-yellow-600'
  return 'text-red-600'
}

const getRetentionTextColor = (rate) => {
  if (rate >= 80) return 'text-emerald-600'
  if (rate >= 60) return 'text-blue-600'
  if (rate >= 40) return 'text-yellow-600'
  return 'text-red-600'
}
</script>
