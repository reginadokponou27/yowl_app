<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center nunito">
      <div
      class="absolute inset-0 bg-black/30 backdrop-blur-sm transition-opacity duration-300 opacity-100"
    ></div>
    <div class="bg-white p-6 rounded-lg max-w-md w-full mx-4 relative opacity-100">
      <h3 class="text-lg font-bold mb-4">Send Response Email</h3>

      <form @submit.prevent="sendResponse">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Response to {{ name }}:
          </label>
          <textarea
            v-model="response"
            class="w-full p-3 border border-gray-300 rounded-md resize-none"
            rows="6"
            placeholder="Type your response here..."
            required
          ></textarea>
        </div>

        <div class="flex justify-end space-x-3">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 text-gray-600 bg-gray-200 rounded-md hover:bg-gray-300"
            :disabled="isLoading"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
            :disabled="isLoading || !response.trim()"
          >
            {{ isLoading ? 'Sending...' : 'Send Response' }}
          </button>
        </div>
      </form>
    </div>
  </div>

  
</template>

<script setup>
import { ref, defineProps, defineEmits } from 'vue'
import { useAuthStore } from '@/stores/authstore'

const props = defineProps({
  id: Number,
  name: String,
  loading: Boolean
})

const emit = defineEmits(['close'])
const auth = useAuthStore()
const response = ref('')
const isLoading = ref(false)

async function sendResponse() {
  if (!response.value.trim()) return

  try {
    isLoading.value = true

    // Utilisez le store comme dans le reste de l'application
    await auth.updateContact(props.id, { response: response.value })

    response.value = ''
    emit('close')
    alert('Response sent successfully!')
  } catch (error) {
    console.error('Error sending response:', error)
    alert('Error sending response. Please try again.')
  } finally {
    isLoading.value = false
  }
}
</script>
