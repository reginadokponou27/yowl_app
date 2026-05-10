<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center nunito">
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm transition-opacity duration-300 opacity-100"></div>

    <form @submit.prevent="handleSubmit" class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4">
      <div class="p-6">
        <div class="flex items-start gap-4 mb-6">
          <div class="p-3 rounded-full flex-shrink-0 bg-purple-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-purple-600">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
          </div>

          <div class="flex-1">
            <h3 class="font-semibold text-gray-900 text-xl mb-2">
              Change User Role
            </h3>
            <p class="text-gray-600 mb-4">
              You are about to change the role for user <strong>{{ props.user.pseudo }}</strong>
            </p>
            <p class="text-sm text-gray-500 mb-4">
              Current role: <span class="font-medium capitalize text-purple-600">{{ props.user.role }}</span>
            </p>
          </div>
        </div>

        <div class="mb-6">
          <label class="block text-sm font-medium text-gray-700 mb-3">
            Select new role:
          </label>
          <div class="space-y-3">
            <label v-for="role in availableRoles" :key="role.value"
                   class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
                   :class="{
                     'border-purple-500 bg-purple-50': selectedRole === role.value,
                     'border-gray-300': selectedRole !== role.value,
                     'opacity-50 cursor-not-allowed': role.disabled
                   }">
              <input
                type="radio"
                :value="role.value"
                v-model="selectedRole"
                :disabled="role.disabled"
                class="sr-only">
              <div class="flex items-center w-full">
                <div class="flex-shrink-0 w-4 h-4 rounded-full border-2 mr-3"
                     :class="{
                       'border-purple-500 bg-purple-500': selectedRole === role.value,
                       'border-gray-300': selectedRole !== role.value
                     }">
                  <div v-if="selectedRole === role.value" class="w-full h-full rounded-full bg-white scale-50"></div>
                </div>
                <div class="flex-1">
                  <div class="font-medium" :class="role.disabled ? 'text-gray-400' : 'text-gray-900'">
                    {{ role.label }}
                  </div>
                  <div class="text-sm" :class="role.disabled ? 'text-gray-400' : 'text-gray-500'">
                    {{ role.description }}
                  </div>
                  <div v-if="role.disabled" class="text-xs text-red-500 mt-1">
                    {{ role.disabledReason }}
                  </div>
                </div>
                <div class="flex-shrink-0">
                  <!-- User Icon -->
                  <svg v-if="role.value === 'user'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                  </svg>
                  <!-- Moderator Icon -->
                  <svg v-else-if="role.value === 'moderator'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-green-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.623 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                  </svg>
                  <!-- Admin Icon -->
                  <svg v-else-if="role.value === 'admin'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-purple-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.563.563 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                  </svg>
                </div>
              </div>
            </label>
          </div>
        </div>

        <div v-if="selectedRole && selectedRole !== props.user.role" class="mb-6 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
          <div class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-600 mt-0.5 mr-2 flex-shrink-0">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
            <div class="text-sm text-yellow-800">
              <p class="font-medium">{{ getConfirmationMessage() }}</p>
            </div>
          </div>
        </div>

        <div class="flex gap-3 justify-end">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
            Cancel
          </button>
          <button
            type="submit"
            :disabled="!selectedRole || selectedRole === props.user.role || loading"
            class="px-4 py-2 bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white rounded-lg font-medium transition-colors flex items-center gap-2">
            <VueSpinner v-if="loading" size="16" color="white" />
            <span>{{ loading ? 'Updating...' : 'Confirm Change' }}</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { VueSpinner } from 'vue3-spinners'
import { useAuthStore } from '@/stores/authstore'

const props = defineProps({
  user: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['close', 'roleChanged'])

const auth = useAuthStore()
const selectedRole = ref(props.user.role)
const loading = ref(false)

const availableRoles = computed(() => {
  const currentUserIsCurrentTarget = auth.user.id === props.user.id

  return [
    {
      value: 'user',
      label: 'User',
      description: 'Regular user with basic commenting privileges',
      disabled: false
    },
    {
      value: 'moderator',
      label: 'Moderator',
      description: 'Can moderate comments and manage content',
      disabled: false
    },
    {
      value: 'admin',
      label: 'Administrator',
      description: 'Full access to all system features',
      disabled: currentUserIsCurrentTarget && props.user.role === 'admin',
      disabledReason: currentUserIsCurrentTarget ? 'You cannot change your own admin role' : null
    }
  ]
})

function getConfirmationMessage() {
  const roleLabels = {
    'user': 'User',
    'moderator': 'Moderator',
    'admin': 'Administrator'
  }

  return `This will change ${props.user.pseudo}'s role from ${roleLabels[props.user.role]} to ${roleLabels[selectedRole.value]}.`
}

async function handleSubmit() {
  if (!selectedRole.value || selectedRole.value === props.user.role) return

  loading.value = true

  try {
    emit('roleChanged', {
      userId: props.user.id,
      newRole: selectedRole.value,
      oldRole: props.user.role
    })
  } finally {
    loading.value = false
  }
}
</script>
