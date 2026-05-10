<template>
  <div class="grid grid-cols-1 lg:grid-cols-2 h-screen lg:overflow-hidden overflow-auto nunito">
    <div>
      <SlideComponent />
    </div>
    <div class="relative">
      <div
        class="absolute hidden lg:block left-[-8%] top-[-2%] z-10 w-30 h-30 lg:w-44 lg:h-44 bg-gradient-to-t from-[#536DFE] from-0% via-[#231465] via-25% to-[#ED1E79] to-100% rounded-full"
      ></div>
      <div
        class="absolute hidden lg:block bottom-[-5%] right-[-8%] lg:w-44 lg:h-44 w-30 h-30 bg-gradient-to-b from-[#536DFE] from-0% via-[#231465] via-25% to-[#ED1E79] to-100% rounded-full"
      ></div>
      <div class="flex justify-center items-center">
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
        <span class="lg:text-xl text-sm font-normal quicksand"
          >YOWL the best platform to share your opinions</span
        >
      </div>
      <form class="w-[65%] mx-auto" @submit.prevent="submitsignup">
        <div>
          <div class="flex lg:flex-nowrap flex-wrap gap-4">
            <div class="mb-4 w-[100%]">
              <div class="flex gap-1">
                <label for="name" class="">Name</label>
                <span class="text-red-700 text-base">*</span>
              </div>
              <div>
                <input
                  class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
                  type="text"
                  id="name"
                  placeholder="Enter your name"
                  v-model="name"
                />
                <span class="text-red-600 italic" v-if="errors?.lastname">{{
                  errors.lastname[0]
                }}</span>
              </div>
            </div>
            <div class="mb-4 w-[100%]">
              <div class="flex gap-1">
                <label for="firstname" class="">First Name</label>
                <span class="text-red-700 text-base">*</span>
              </div>
              <div>
                <input
                  class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
                  type="text"
                  id="firstname"
                  placeholder="Enter your firstname"
                  v-model="firstname"
                />
                <span class="text-red-600 italic" v-if="errors?.firstname">{{
                  errors.firstname[0]
                }}</span>
              </div>
            </div>
          </div>
          <div class="flex lg:flex-nowrap flex-wrap gap-4">
            <div class="mb-4 w-[100%]">
              <div class="flex gap-1">
                <label for="pseudo" class="">Pseudo</label>
                <span class="text-red-700 text-base">*</span>
              </div>
              <div>
                <input
                  class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
                  type="text"
                  id="pseudo"
                  placeholder="Enter your pseudo"
                  v-model="pseudo"
                />
                <span class="text-red-600 italic" v-if="errors?.pseudo">{{
                  errors.pseudo[0]
                }}</span>
              </div>
            </div>
            <div class="mb-4 w-[100%]">
              <div class="flex gap-1">
                <label for="birthdate" class="">Birth of date</label>
                <span class="text-red-700 text-base">*</span>
              </div>
              <div>
                <input
                  class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
                  type="date"
                  id="birthdate"
                  placeholder="Enter your birthdate"
                  v-model="birthdate"
                />
                <span class="text-red-600 italic" v-if="errors?.birth_date">{{
                  errors.birth_date[0]
                }}</span>
              </div>
            </div>
          </div>
          <div class="flex lg:flex-nowrap flex-wrap gap-4">
            <div class="mb-4 w-[100%]">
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
            <div class="mb-4 w-[100%]">
              <div class="flex gap-1">
                <label for="phone" class="">Phone Number</label>
                <span class="text-red-700 text-base">*</span>
              </div>
              <div>
                <input
                  class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
                  type="phone"
                  id="phone"
                  v-model="phone_number"
                />
                <span class="text-red-600 italic" v-if="errors?.phone">{{ errors.phone[0] }}</span>
              </div>
            </div>
          </div>
          <div class="flex lg:flex-nowrap flex-wrap gap-4">
            <div class="mb-4 w-[100%]">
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
                <label for="password_confirmation" class="">Password Confirmation</label>
                <span class="text-red-700 text-base">*</span>
              </div>
              <div class="relative">
                <input
                  class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2"
                  :type="passwordFieldTypeConfirm"
                  id="password_confirmation"
                  v-model="password_confirmation"
                />
                <span class="text-red-600 italic" v-if="errors?.password_confirmation">{{
                  errors.password_confirmation[0]
                }}</span>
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
        </div>
        <div class="mt-[3%] text-center">
          <button
            type="submit"
            class="bg-colorviolet quicksand hover:shadow-2xl text-white rounded-full lg:w-[20%] md:w-[30%] w-[60%] mb-4 cursor-pointer h-auto p-3 text-center font-medium"
          >
            <div v-if="auth.loading === false">Sign Up</div>

            <div v-else class="inline-flex gap-4">
              <VueSpinner size="20" color="white" />
            </div>
          </button>
        </div>
      </form>

      <div class="text-center mt-[3%] text-lg mb-[5%]">
        <span>Already have an account ? </span>
        <router-link to="/login">
          <span class="hover:underline cursor-pointer">Log in</span></router-link
        >
      </div>
    </div>
    <EmailNotification v-show="isModalNotification" @close="closeModalNotification" />
  </div>
</template>
<script setup>
import { RouterLink } from 'vue-router'
import { ref } from 'vue'
import 'vue-sonner/style.css'
import { toast } from 'vue-sonner'
import SlideComponent from '@/components/authentification/SlideComponent.vue'
import EmailNotification from '../../components/authentification/EmailNotification.vue'
import { VueSpinner } from 'vue3-spinners'
import { useAuthStore } from '@/stores/authstore'

const isModalNotification = ref(false)
const passwordFieldType = ref('password')
const passwordFieldTypeConfirm = ref('password')
function switchVisibility() {
  passwordFieldType.value = passwordFieldType.value === 'password' ? 'text' : 'password'
}
function switchVisibilityConfirm() {
  passwordFieldTypeConfirm.value =
    passwordFieldTypeConfirm.value === 'password' ? 'text' : 'password'
}
const auth = useAuthStore()
const name = ref('')
const firstname = ref('')
const pseudo = ref('')
const birthdate = ref('')
const email = ref('')
const phone_number = ref('')
const password = ref('')
const password_confirmation = ref('')
const errors = ref({})

function closeModalNotification() {
  isModalNotification.value = false
}

async function submitsignup() {
  try {
    auth.loading = true
    const params = {
      lastname: name.value,
      firstname: firstname.value,
      pseudo: pseudo.value,
      birth_date: birthdate.value,
      email: email.value,
      phone: phone_number.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    }
    await auth.signup(params)
    auth.loading = false
    errors.value = {}
    toast.success('Registration successful. Please check your email.')
    isModalNotification.value = true
    name.value = ''
    firstname.value = ''
    pseudo.value = ''
    birthdate.value = ''
    email.value = ''
    phone_number.value = ''
    password.value = ''
    password_confirmation.value = ''
  } catch (error) {
    auth.loading = false
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors
    }
    toast.error('Registration failed')
  }
}
</script>
