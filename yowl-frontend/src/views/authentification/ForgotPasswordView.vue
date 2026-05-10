<template>
  <layoutInterface>
    <div class="flex flex-wrap w-full nunito bg-white relative">
      <div
        class="absolute z-30 left-[-6%] top-[-35%] w-30 h-30 lg:w-52 flex justify-center items-center lg:h-52 bg-gradient-to-b from-[#536dfe] from-0% to-[#DD00FD] to-100% rounded-full"
      >
        <div class="bg-white w-36 h-36 p-4 rounded-full"></div>
      </div>
      <div
        class="absolute hidden lg:block bottom-[-35%] right-[-4%] z-20 justify-center lg:w-44 lg:h-44 w-30 h-30 bg-gradient-to-b from-[#536DFE] from-0% via-[#231465] via-25% to-[#ED1E79] to-100% rounded-full"
      ></div>
      <div class="lg:w-[50%] md:w-[70%] w-full mx-auto lg:flex lg:justify-center lg:items-center">
        <img src="../../assets/images/forgot-password.jpg" alt="image" class="lg:w-[70%] w-[100%] h-full rounded-2xl" />
      </div>

      <div class="flex justify-center items-center w-[100%] lg:w-[50%] bg-white">
        <form
          class="md:w-4/5 w-full flex flex-col gap-6 justify-center h-120 mx-auto p-10 rounded-lg"
          @submit.prevent="handleForgotPassword"
        >
          <h2 class="text-2xl font-bold text-gray-800 quicksand">Forgotten password</h2>
          <!-- Email field  -->
          <div class="w-full">
            <div>
              <label for="email" class="font-bold text-lg text-gray-700 mb-1"> Email </label>
            </div>
            <div>
              <input
                type="email"
                id="email"
                name="email"
                v-model="email"
                class="lg:w-[80%] w-full px-3 py-2 border-b border-gray-400 rounded-md outline-none"
                placeholder="your.email@example.com"
                required
              />
            </div>
          </div>

          <!-- Submit button -->
          <button
            type="submit"
            class="font-bold text-sm cursor-pointer bg-purple-700 text-white py-2 px-4 rounded-full w-44 hover:bg-purple-600 focus:outline-none  quicksand"
          >
            Send reset link
          </button>
          <p v-if="message">{{ message }}</p>
          <p v-if="error">{{ error }}</p>
        </form>
      </div>
    </div>
  </layoutInterface>
</template>

<script setup>
import { ref } from 'vue'
import service from '@/services/service'
import layoutInterface from '@/components/layouts/layout-interface.vue'
import { toast } from 'vue-sonner'
const email = ref('')
const message = ref('')
const error = ref('')

const handleForgotPassword = async () => {
  try {
    const params = {
      email: email.value,
    }
    const response = await service.forgotpassword(params)
    console.log("RESPONSE", response)
    message.value = response.message
    toast.success(message)
  } catch (err) {
    console.log(err)
    toast.error(err)
    error.value = 'An error has occurred. Please try again.'
  }
}
</script>
