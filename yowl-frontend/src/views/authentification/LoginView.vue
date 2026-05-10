<template>
  <div class="grid grid-cols-1 lg:grid-cols-2 h-screen md:overflow-hidden nunito">
    <div class="relative">
      <div
        class="absolute hidden lg:block left-[-10%] top-[-2%] w-30 h-30 lg:w-44 z-10 lg:h-44 bg-gradient-to-t from-[#536DFE] from-0% via-[#231465] via-25% to-[#ED1E79] to-100% rounded-full"
      ></div>
      <div
        class="absolute hidden lg:block bottom-[-5%] right-[-8%] justify-center lg:w-44 lg:h-44 w-30 h-30 bg-gradient-to-b from-[#536DFE] from-0% via-[#231465] via-25% to-[#ED1E79] to-100% rounded-full"
      ></div>
      <div class="flex justify-center items-center mt-[20%] md:mt-[10%] lg:mt-[5%]">
        <router-link to="/">
          <img
            src="../../assets/images/logowithtitle.png"
            class="text-center w-[18rem] h-[18rem] ml-[3rem] mb-[-4rem]"
            alt="logo yowl with title"
          />
        </router-link>
      </div>
      <div class="mb-[4%] text-center">
        <span class="text-2xl font-semibold quicksand">Welcome</span>
      </div>
      <div class="mb-[8%] text-center">
        <span class="text-xl font-normal quicksand"
          >YOWL the best platform to share your opinions</span
        >
      </div>
      <form class="w-[50%] mx-auto" @submit.prevent="submitlogin">
        <div>
          <div class="mb-8">
            <div class="flex gap-1">
              <label for="email" class="">Email</label>
              <span class="text-red-700 text-base">*</span>
            </div>
            <div>
              <input
                class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
                type="email"
                id="email"
                v-model="email"
                placeholder="Your email goes here"
              />
              <span class="text-red-600 italic" v-if="errors?.email">{{ errors.email[0] }}</span>
            </div>
          </div>
          <div class="mb-4">
            <div class="flex gap-1">
              <label for="password" class="">Password</label>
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
          <div class="flex justify-end">
            <RouterLink to="/forgot-password">
              <span class="hover:underline">Forgot password?</span>
            </RouterLink>
          </div>
        </div>
        <div class="mt-[3%] text-center">
          <div>
            <button
              type="submit"
              class="bg-colorviolet hover:shadow-2xl text-white rounded-full w-fit mb-4 cursor-pointer h-auto px-6 py-2 text-center font-medium quicksand"
            >
              <div v-if="auth.loading === false">Sign In</div>
              <div v-else class="inline-flex gap-4">
                <VueSpinner size="20" color="white" />
              </div>
            </button>
          </div>
        </div>
      </form>

      <div class="text-center mt-[3%] text-lg mb-[5%]">
        <span>No account ? </span>
        <router-link to="/signup">
          <span class="hover:underline cursor-pointer"
            ><span class="hover:underline cursor-pointer">Sign up</span></span
          ></router-link
        >
      </div>
    </div>
    <div class="hidden lg:block">
      <SlideComponent />
    </div>
  </div>
</template>
<script setup>
import SlideComponent from '@/components/authentification/SlideComponent.vue'
import router from '@/router'
import { useAuthStore } from '@/stores/authstore'
import { ref } from 'vue'
import { toast } from 'vue-sonner'
import { VueSpinner } from 'vue3-spinners'

const email = ref('')
const password = ref('')
const passwordFieldType = ref('password')
const auth = useAuthStore()
function switchVisibility() {
  passwordFieldType.value = passwordFieldType.value === 'password' ? 'text' : 'password'
}

const errors = ref({})

async function submitlogin() {
  try {
    auth.loading = true
    await auth.login({
      email: email.value,
      password: password.value,
    })
    auth.loading = false
    errors.value = {}
    if (auth.isAdmin) {
      router.push('/dashboard')
    } else {
      router.push('/comments')
    }
    toast.success('Connexion successful')
    email.value = ''
    password.value = ''
  } catch (error) {
    toast.error('Connection failed')
    auth.loading = false
    if (error.response && error.response.data && error.response.data.errors) {
      errors.value = error.response.data.errors
    }
    console.log(error)
  }
}
</script>
