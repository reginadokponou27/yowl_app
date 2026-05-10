import { defineStore } from 'pinia'
import service from '@/services/service'
import { ref } from 'vue'
export const useAdminUserStore = defineStore(
  'user',
  () => {
    const usersNotSuspended = ref([])
    const usersSuspended = ref([])
    const loading = ref(false)
    const kpis = ref({
      totalUsers: 0,
      totalComments: 0,
      commentsToday: 0,
      mostActiveUser: null,
      mostCommentedPage: null,
      fourMostRecentComments: [],
      newUsersPerMonth: [],
      // Nouveaux KPIs
      engagementRate: {
        rate: 0,
        activeUsers: 0,
        totalUsers: 0,
        period: ''
      },
      retentionRate: {
        rate: 0,
        activeRetainedUsers: 0,
        totalUsersFromPeriod: 0,
        period: ''
      },
      commentsHealthScore: {
        score: 0,
        approvedComments: 0,
        totalComments: 0,
        hiddenComments: 0,
        healthLevel: '',
        reportedComments: 0,
        averageScore: 0
      }
    })

    async function showAllUserNotSuspended() {
      try {
        loading.value = true
        const response = await service.getAllUsersNotSuspended()
        usersNotSuspended.value = response.data
        return usersNotSuspended.value
      } catch (error) {
        console.error('Failed to fetch users not suspended:', error)
      } finally {
        loading.value = false
      }
    }
      async function showAllUserSuspended() {
      try {
        loading.value = true
        const response = await service.getAllUsersSuspended()
        usersSuspended.value = response.data
        return usersSuspended.value
      } catch (error) {
        console.error('Failed to fetch users suspended:', error)
      } finally {
        loading.value = false
      }
    }

    async function suspendUsers(userId) {
      const response = await service.suspendUser(userId);
      await showAllUserNotSuspended()
      await showAllUserSuspended()
    }

    async function changeRole(userId, newRole) {
      const response = await service.changeUserRole(userId, newRole)
      return response.data
    }

    function updateUserRole(userId, newRole) {
      for (let i = 0; i < usersNotSuspended.value.length; i++) {
        if (usersNotSuspended.value[i].id === userId) {
          usersNotSuspended.value[i].role = newRole
          break
        }
      }
    }

    async function getdashboardKpi() {
      const response = await service.dashboardkpis()
      kpis.value = response.data
      return kpis.value
    }
    return {
      usersNotSuspended,
      usersSuspended,
      loading,
      kpis,
      showAllUserNotSuspended,
      showAllUserSuspended,
      suspendUsers,
      getdashboardKpi,
      changeRole,
      updateUserRole,
    }
  },
  {
    persist: true,
  },
)
