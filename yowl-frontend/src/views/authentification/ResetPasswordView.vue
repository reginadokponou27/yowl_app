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
        <img src="../../assets/images/reset-password.jpg" alt="image" class="lg:w-[70%] w-[100%] h-ful rounded-2xl" />
      </div>

      <div class="flex justify-center items-center w-[100%] lg:w-[50%] bg-white">
        <form
          class="md:w-4/5 w-full flex flex-col gap-6 justify-center h-120 mx-auto p-10 rounded-lg"
          @submit.prevent="handleResetPassword"
        >
          <h2 class="text-2xl font-bold text-gray-800 quicksand">Reset password</h2>
          <input type="hidden" v-model="email" />
          <input type="hidden" v-model="token" />
          <div class="flex flex-col gap-4">
            <div class="mb-4 w-[100%]">
              <div class="flex gap-1">
                <label for="password" class="quicksand">New password</label>
                <span class="text-red-700 text-base">*</span>
              </div>
              <div>
                <div class="relative">
                  <input
                    class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full sm:w-full focus:border-black focus:outline-hidden mb-2"
                    :type="passwordFieldType"
                    id="password"
                    v-model="password"
                  />
                  <span class="text-red-600 italic" v-if="errors?.password">{{
                    errors.password[0]
                  }}</span>
                  <button
                    type="button"
                    @click="switchVisibility()"
                    class="focus:outline-none absolute top-0 right-0 mt-3 mr-2"
                  >
                    <div v-if="passwordFieldType === 'text'">
                      <img
                        src="../../assets/images/oeil.png"
                        class="w-5 h-5 cursor-pointer"
                        alt=""
                      />
                    </div>
                    <div v-else>
                      <img
                        src="../../assets/images/cacher.png"
                        class="w-5 h-5 cursor-pointer"
                        alt=""
                      />
                    </div>
                  </button>
                </div>
              </div>
            </div>
            <div class="mb-4 w-[100%]">
              <div class="flex gap-1">
                <label for="password_confirmation" class="quicksand">Confirm new password</label>
                <span class="text-red-700 text-base">*</span>
              </div>
              <div class="relative">
                <input
                  class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
                  :type="passwordFieldTypeConfirm"
                  id="password_confirmation"
                  v-model="password_confirmation"
                />
               
                <button
                  type="button"
                  @click="switchVisibilityConfirm()"
                  class="focus:outline-none absolute top-0 right-0 mt-3 mr-2"
                >
                  <div v-if="passwordFieldTypeConfirm === 'text'">
                    <img src="../../assets/images/oeil.png" class="w-5 h-5 cursor-pointer" alt="" />
                  </div>
                  <div v-else>
                    <img
                      src="../../assets/images/cacher.png"
                      class="w-5 h-5 cursor-pointer"
                      alt=""
                    />
                  </div>
                </button>
              </div>
            </div>
          </div>

          <!-- Submit button -->
          <button
            type="submit"
            class="font-bold text-sm cursor-pointer bg-purple-700 text-white py-2 px-4 rounded-full w-44 hover:bg-purple-600 focus:outline-none  quicksand"
          >
            Reset password
          </button>

        </form>
      </div>
    </div>
  </layoutInterface>
</template>
<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import service from '@/services/service'
import { toast } from 'vue-sonner'
import layoutInterface from '@/components/layouts/layout-interface.vue'
const route = useRoute()
const router = useRouter()

const token = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')
const message = ref('')
const error = ref('')

// When the page loads, we retrieve the token and email from the URL
onMounted(() => {
  token.value = route.query.token || ''
  email.value = route.query.email || ''
})
const errors = ref({})
const passwordFieldType= ref('password')
const passwordFieldTypeConfirm= ref('password')
function switchVisibility() {
  passwordFieldType.value = passwordFieldType.value === 'password' ? 'text' : 'password'
}
function switchVisibilityConfirm() {
  passwordFieldTypeConfirm.value = passwordFieldTypeConfirm.value === 'password' ? 'text' : 'password'
}

const handleResetPassword = async () => {
  message.value = ''
  error.value = ''
  try {
    const params = {
      token: token.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    }
    const response = await service.resetpassword(params)
    message.value = response.data.message
    toast.success('Reset password successful')
    // Redirect to the login page after success
    setTimeout(() => router.push('/login'), 3000)
  } catch (err) {
    error.value = err.response?.data?.message || 'The token may be invalid or has expired.'
    toast.error('Reset password failed')
    if (err.response.status === 422) {
      errors.value = err.response.data.errors
    }
  }
}
</script>
