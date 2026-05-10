<template>
  <LayoutComponent>
    <div class="px-[4%] pt-[6%] nunito">
      <div class="mb-4 text-xl text-gray-700">
        <span
          class="hover:underline cursor-pointer"
          :class="{ active: isActive }"
          @click="showtableusers"
          >Users</span
        >
          |
        <span
          class="hover:underline cursor-pointer"
          :class="{ active: !isActive }"
          @click="showtableusersReport"
          >User suspended</span
        >
      </div>

      <div class="relative overflow-x-auto rounded-md" v-if="isActive">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
          <thead class="text-lg text-gray-700 uppercase bg-gray-50 quicksand">
            <tr>
              <th scope="col" class="px-6 py-3">ID</th>
              <th scope="col" class="px-6 py-3">Pseudo</th>
              <th scope="col" class="px-6 py-3">First name</th>
              <th scope="col" class="px-6 py-3">Last name</th>
              <th scope="col" class="px-6 py-3">Email</th>
              <th scope="col" class="px-6 py-3">Phone number</th>
              <th scope="col" class="px-6 py-3">Birthdate</th>
              <th scope="col" class="px-6 py-3">Role</th>
              <th scope="col" class="px-6 py-3">Action</th>
            </tr>
          </thead>
          <tbody class="text-base" v-if="userStore.usersNotSuspended.length !== 0">
            <tr v-for="user in userStore.usersNotSuspended" :key="user.id" class="bg-white border-b border-gray-200">
              <td class="px-6 py-4">{{ user.id }}</td>
              <td class="px-6 py-4">{{ user.pseudo }}</td>
              <td class="px-6 py-4">{{ user.firstname }}</td>
              <td class="px-6 py-4">{{ user.lastname }}</td>
              <td class="px-6 py-4">{{ user.email }}</td>
              <td class="px-6 py-4">{{ user.phone }}</td>
              <td class="px-6 py-4">{{ user.birth_date }}</td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize"
                      :class="getRoleStyle(user.role)">
                  {{ user.role }}
                </span>
              </td>
              <td class="px-6 py-4">
                <div class="flex gap-2">
                  <button
                    class="bg-red-600 text-slate-200 hover:bg-red-500 rounded-md p-2 text-shadow font-semibold hover:scale-105 transition-transform"
                    @click="showModalSuspend(user?.id, user?.pseudo, true)"
                  >
                    Suspend
                  </button>
                  <button
                    v-if="(auth.user.id !== user.id || user.role !== 'admin') && auth.isAdmin"
                    class="bg-purple-600 text-slate-200 hover:bg-purple-500 rounded-md p-2 text-shadow font-semibold hover:scale-105 transition-transform"
                    @click="showModalRoleChange(user)"
                  >
                    Change Role
                  </button>
                  <span v-else-if="auth.user.id === user.id && user.role === 'admin'" class="text-xs text-gray-500 px-2 py-2">
                    Own account
                  </span>
                  <span v-else-if="!auth.isAdmin" class="text-xs text-red-500 px-2 py-2">
                    Admin required
                  </span>
                </div>
              </td>
            </tr>
          </tbody>
          <tbody v-else>
            <tr>
              <td colspan="9" class="text-center py-4 text-gray-500">No Users</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Table for suspended users -->
      <div v-else>
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
          <thead class="text-lg text-gray-700 uppercase bg-gray-50 quicksand">
            <tr>
              <th scope="col" class="px-6 py-3">ID</th>
              <th scope="col" class="px-6 py-3">Pseudo</th>
              <th scope="col" class="px-6 py-3">First name</th>
              <th scope="col" class="px-6 py-3">Last name</th>
              <th scope="col" class="px-6 py-3">Email</th>
              <th scope="col" class="px-6 py-3">Phone number</th>
              <th scope="col" class="px-6 py-3">Birthdate</th>
              <th scope="col" class="px-6 py-3">Action</th>
            </tr>
          </thead>
          <tbody class="text-base" v-if="userStore.usersSuspended.length !== 0">
            <tr
              v-for="user in userStore.usersSuspended"
              :key="user.id"
              class="bg-white border-b border-gray-200"
            >
              <td class="px-6 py-4">{{ user.id }}</td>
              <td class="px-6 py-4">{{ user.pseudo }}</td>
              <td class="px-6 py-4">{{ user.firstname }}</td>
              <td class="px-6 py-4">{{ user.lastname }}</td>
              <td class="px-6 py-4">{{ user.email }}</td>
              <td class="px-6 py-4">{{ user.phone }}</td>
              <td class="px-6 py-4">{{ user.birth_date }}</td>
              <td class="px-6 py-4">
                <button
                  class="bg-green-600 text-slate-200 hover:bg-green-500 rounded-md p-2 text-shadow font-semibold hover:scale-105 transition-transform cursor-pointer"
                  @click="showModalSuspend(user?.id, user?.pseudo, false)"
                >
                  Activate
                </button>
              </td>
            </tr>
          </tbody>
          <tbody v-else>
            <tr>
              <td colspan="8" class="text-center py-4 text-gray-500">No Users Suspended</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <ModalConfirmSuspension
      v-show="isModalSuspend"
      @close="closeModalSuspend"
      @suspend="suspendUser"
      :pseudo="pseudoUser"
      :suspended="suspendedUser"
    />

    <ModalRoleSelector
      v-if="isModalRoleChange && selectedUser"
      :user="selectedUser"
      @close="closeModalRoleChange"
      @roleChanged="handleRoleChange"
    />
  </LayoutComponent>
</template>

<script setup>
import LayoutComponent from '@/components/panel/LayoutComponent.vue'
import { useAdminUserStore } from '@/stores/user'
import { onMounted, ref } from 'vue'
import ModalConfirmSuspension from '@/components/panel/Modal/ModalConfirmSuspension.vue'
import ModalRoleSelector from '@/components/panel/Modal/ModalRoleSelector.vue'
import { toast } from 'vue-sonner'
import { useAuthStore } from '@/stores/authstore'

const auth = useAuthStore()
const userStore = useAdminUserStore()

onMounted(async () => {
  await userStore.showAllUserNotSuspended()
  await userStore.showAllUserSuspended()
})

const idUser = ref('')
const pseudoUser = ref('')
const isModalSuspend = ref(false)
const isModalRoleChange = ref(false)
const suspendedUser = ref()
const selectedUser = ref(null)

const isActive = ref(true)

function showtableusers() {
  isActive.value = true
}

function showtableusersReport() {
  isActive.value = false
}

function showModalSuspend(id, pseudo, suspended) {
  isModalSuspend.value = true
  idUser.value = id
  pseudoUser.value = pseudo
  suspendedUser.value = suspended
}

function showModalRoleChange(user) {
  selectedUser.value = user
  isModalRoleChange.value = true
}

function getRoleStyle(role) {
  const styles = {
    'user': 'bg-blue-100 text-blue-800',
    'moderator': 'bg-green-100 text-green-800',
    'admin': 'bg-purple-100 text-purple-800'
  }
  return styles[role] || 'bg-gray-100 text-gray-800'
}

async function suspendUser() {
  try {
    userStore.loading = true
    await userStore.suspendUsers(idUser.value)
    userStore.loading = false
    closeModalSuspend()
    if (suspendedUser.value) {
      toast.success(`Account ${pseudoUser.value} suspended successfully`)
    } else {
      toast.success(`Account ${pseudoUser.value} reactivated successfully`)
    }
  } catch (error) {
    toast.error('Suspension failed')
    userStore.loading = false
    console.error('Suspension error:', error)
  }
}

async function handleRoleChange({ userId, newRole, oldRole }) {
  try {
    const response = await userStore.changeRole(userId, newRole)

    // Update local state
    userStore.updateUserRole(userId, newRole)

    closeModalRoleChange()

    // Show success message with improved formatting
    const roleLabels = {
      'user': 'User',
      'moderator': 'Moderator',
      'admin': 'Administrator'
    }

    toast.success(
      response.message ||
      `${selectedUser.value.pseudo} role changed from ${roleLabels[oldRole]} to ${roleLabels[newRole]}`
    )

  } catch (error) {
    const errorMessage = error.response?.data?.message || 'Failed to change user role'
    toast.error(errorMessage)
    console.error('Role change error:', error)
  }
}

function closeModalSuspend() {
  isModalSuspend.value = false
}

function closeModalRoleChange() {
  isModalRoleChange.value = false
  selectedUser.value = null
}
</script>

<style scoped>
.active {
  color: purple;
}
</style>
