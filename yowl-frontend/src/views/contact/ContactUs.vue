<template>
  <layoutInterface>
    <div class="flex w-full nunito bg-white relative">
      <div
        class="absolute z-30 left-[-6%] top-[-45%] w-30 h-30 lg:w-52 flex justify-center items-center lg:h-52 bg-gradient-to-b from-[#536dfe] from-0% to-[#DD00FD] to-100% rounded-full"
      >
        <div class="bg-white w-36 h-36 p-4 rounded-full"></div>
      </div>
      <div
        class="absolute hidden lg:block bottom-[-45%] right-[-4%] z-20 justify-center lg:w-44 lg:h-44 w-30 h-30 bg-gradient-to-b from-[#536DFE] from-0% via-[#231465] via-25% to-[#ED1E79] to-100% rounded-full"
      ></div>
      <div class="w-[50%] hidden p-6  md:flex justify-center items-center">
        <img src="../../assets/images/woman.avif" alt="image" class="rounded-2xl" />
      </div>

      <div class="flex justify-center items-center w-full md:w-[50%] bg-white">
        <form class="w-full flex flex-col gap-6 justify-center px-12 py-4 md:p-8 rounded-lg lg:w-4/5" @submit.prevent="handleCreate">
          <div>
            <h2 class="text-sm font-bold flex quicksand bg-gray-500 rounded-full w-fit px-4 py-1.5 text-white mb-2">Contact Us</h2>
            <h2 class="text-3xl font-bold">Let's Get In Touch.</h2>
          </div>

          <!-- Name field  -->
          <div class="">
            <label for="name" class="font-bold text-lg text-gray-700 mb-1"> Full Name </label>
            <input
              type="text"
              id="name"
              name="name"
              v-model="name"
              class="w-full px-3 py-2 border-b border-gray-400 rounded-md mb-2 outline-none"
              placeholder="Your name"

            />
              <span class="text-red-600 italic" v-if="errors?.name">{{
                  errors.name[0]
                }}</span>
          </div>
          <!-- Email field  -->
          <div class="">
            <label for="email" class="font-bold text-lg text-gray-700 mb-1"> Email </label>
            <input
              type="email"
              id="email"
              name="email"
              v-model="email"
              class="w-full px-3 py-2 border-b border-gray-400 rounded-md mb-2 outline-none"
              placeholder="your.email@example.com"

            />
              <span class="text-red-600 italic" v-if="errors?.email">{{
                  errors.email[0]
                }}</span>
          </div>
          <!-- Message field -->
          <div class="">
            <label for="message" class="font-bold text-lg text-gray-700 mb-1"> Message </label>
            <textarea
              id="message"
              name="message"
              rows="4"
              v-model="message"
              class="w-full px-3 py-2 border border-gray-400 rounded-md mb-2 outline-none"
              placeholder="Your message"

            ></textarea>
              <span class="text-red-600 italic" v-if="errors?.message">{{
                  errors.message[0]
                }}</span>
          </div>
          <!-- Submit button -->
          <button
            type="submit"
            class="font-bold text-lg cursor-pointer bg-purple-700 text-white py-2 px-4 rounded-full w-40 hover:bg-purple-600 focus:outline-none self-center quicksand"
          >

            <div v-if="auth.loading === false"> Send</div>

            <div v-else class="inline-flex gap-4">
              <VueSpinner size="20" color="white" />
            </div>
          </button>
        </form>
      </div>
    </div>
  </layoutInterface>
</template>

<script setup>
import layoutInterface from '@/components/layouts/layout-interface.vue'
import service from '@/services/service'
import { ref } from 'vue'
import { toast } from 'vue-sonner'
import { useAuthStore } from '@/stores/authstore'
import { VueSpinner } from 'vue3-spinners'
const name = ref('')
const email = ref('')
const message = ref('')

const errors = ref({})
const auth =useAuthStore()

const handleCreate = async () => {

  try {
    if (auth.user?.id){
      auth.loading=true
      const params = {
      name: name.value,
      email: email.value,
      message: message.value

    }
    const response = await service.sendContact(params)
     auth.loading=false
    message.value = response.data.message
    errors.value = ''
    name.value=''
    email.value=''
    message.value=''
    toast.success("Message send successfully. You'll be answered later by mail")
    }
    else{
      toast.error("Please log in to contact support")
    }

  } catch (err) {
      auth.loading=false
    toast.error('Message sending failed')

    if (err.response?.status === 422) {
      errors.value = err.response?.data.errors
    }
  }
}
</script>
