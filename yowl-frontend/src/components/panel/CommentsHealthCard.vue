<template>
  <div class="bg-white shadow rounded-lg p-4 sm:p-5 h-auto min-h-[180px] sm:min-h-[200px] flex flex-col justify-between">
    <div class="flex justify-between items-start">
      <div class="flex-1">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 mb-4">
          <div
            class="p-2 sm:p-3 rounded-full flex-shrink-0 w-10 h-10 sm:w-13 sm:h-13 flex justify-center items-center"
            :class="getHealthColorClass(commentsHealthScore.healthLevel)"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="w-4 h-4 sm:w-6 sm:h-6"
              :class="getHealthIconColor(commentsHealthScore.healthLevel)"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
              />
            </svg>
          </div>
          <div class="flex-1">
            <h3 class="text-base sm:text-lg font-semibold text-gray-700 mb-1">Comments Health</h3>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2">
              <p class="text-2xl sm:text-3xl font-bold quicksand" :class="getHealthTextColor(commentsHealthScore.healthLevel)">
                {{ formatScore(commentsHealthScore.score) }}
              </p>
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getHealthBadgeClass(commentsHealthScore.healthLevel)"
              >
                {{ commentsHealthScore.healthLevel }}
              </span>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-1 sm:gap-2 text-xs mb-3">
          <div class="text-center p-1 sm:p-2 rounded bg-green-50">
            <div class="font-bold text-green-600 text-xs sm:text-sm">{{ commentsHealthScore.approvedComments }}</div>
            <div class="text-gray-600 text-xs">Approved</div>
          </div>
          <div class="text-center p-1 sm:p-2 rounded bg-yellow-50">
            <div class="font-bold text-yellow-600 text-xs sm:text-sm">{{ commentsHealthScore.hiddenComments }}</div>
            <div class="text-gray-600 text-xs">Hidden</div>
          </div>
          <div class="text-center p-1 sm:p-2 rounded bg-red-50">
            <div class="font-bold text-red-600 text-xs sm:text-sm">{{ commentsHealthScore.reportedComments }}</div>
            <div class="text-gray-600 text-xs">Reported</div>
          </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-between text-xs sm:text-sm text-gray-600 gap-1 sm:gap-0">
          <span>Avg Score: {{ formatScore(commentsHealthScore.averageScore) }}</span>
          <span>Total: {{ commentsHealthScore.totalComments }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>

const props = defineProps({
  commentsHealthScore: {
    type: Object,
    required: true,
    default: () => ({
      score: 0,
      approvedComments: 0,
      totalComments: 0,
      hiddenComments: 0,
      healthLevel: 'Poor',
      reportedComments: 0,
      averageScore: 0
    })
  }
})

const formatScore = (value) => {
  return Number(value).toFixed(1)
}

const getHealthColorClass = (level) => {
  switch (level?.toLowerCase()) {
    case 'excellent': return 'bg-green-100'
    case 'good': return 'bg-blue-100'
    case 'fair': return 'bg-yellow-100'
    case 'poor': return 'bg-red-100'
    default: return 'bg-gray-100'
  }
}

const getHealthIconColor = (level) => {
  switch (level?.toLowerCase()) {
    case 'excellent': return 'text-green-600'
    case 'good': return 'text-blue-600'
    case 'fair': return 'text-yellow-600'
    case 'poor': return 'text-red-600'
    default: return 'text-gray-600'
  }
}

const getHealthTextColor = (level) => {
  switch (level?.toLowerCase()) {
    case 'excellent': return 'text-green-600'
    case 'good': return 'text-blue-600'
    case 'fair': return 'text-yellow-600'
    case 'poor': return 'text-red-600'
    default: return 'text-gray-600'
  }
}

const getHealthBadgeClass = (level) => {
  switch (level?.toLowerCase()) {
    case 'excellent': return 'bg-green-100 text-green-800'
    case 'good': return 'bg-blue-100 text-blue-800'
    case 'fair': return 'bg-yellow-100 text-yellow-800'
    case 'poor': return 'bg-red-100 text-red-800'
    default: return 'bg-gray-100 text-gray-800'
  }
}
</script>
