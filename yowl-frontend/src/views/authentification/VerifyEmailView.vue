<script setup>
import {ref, onMounted} from "vue";
import axios from "axios";

const isLoading = ref(true);
const successMessage = ref('')
const errorMessage = ref('')

onMounted(async () => {
  try {
    const urlParams = new URLSearchParams(window.location.search);
    const verifyUrl = urlParams.get('verify_url');

    if(!verifyUrl) {
      throw new Error ('Verification URL missing or invalid.')
    }

    const response = await axios.get(verifyUrl);
    successMessage.value = response.data.message;
  } catch (error) {
    errorMessage.value = error.response ? error.response.data.message : error.message;
  } finally {
    isLoading.value = false
  }
})
import SlideComponent from "@/components/authentification/SlideComponent.vue";

</script>

<template>
   <div class="grid grid-cols-1 lg:grid-cols-2 h-screen md:overflow-hidden nunito">
    <div class="hidden lg:block">
      <SlideComponent />
    </div>
  <div class="flex flex-col items-center justify-center h-screen text-center font-sans bg-gray-50">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">Checking your email</h1>

    <div v-if="isLoading" class="p-5 rounded-lg mt-5 w-4/5 bg-blue-50 border border-blue-300 text-blue-800">
      <p>Verification in progress, please wait...</p>
    </div>

    <div v-if="successMessage" class="p-5 rounded-lg mt-5 w-4/5 status-box bg-green-50 border border-green-300 text-green-800">
      <p class="font-semibold">{{ successMessage }}</p>
      <p class="mt-2">You can now log in by clicking <router-link to="/login" class="font-bold text-blue-600 hover:underline">here</router-link>.</p>
    </div>

    <div v-if="errorMessage" class="p-5 rounded-lg mt-5 w-4/5 status-box bg-red-50 border border-red-300 text-red-800">
      <p class="font-semibold">{{ errorMessage }}</p>
      <p class="mt-2">Please try again or contact support if the problem persists.</p>
    </div>
  </div>
   </div>
  
  
</template>

<style scoped>

</style>
