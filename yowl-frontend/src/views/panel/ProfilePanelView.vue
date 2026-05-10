<template>
  <LayoutComponent>
    <div class="flex items-center justify-center mb-8 nunito">
      <div class="flex mx-[15%] w-full rounded-md">
        <div class="overflow-x-auto rounded-lg mt-[5%]">
          <div class="flex justify-start font-bold mb-4 text-2xl">
            <h1>My Profile</h1>
          </div>

          <div class="flex justify-end space-x-2 mb-7">
            <div>
              <button
                type="button"
                @click="showModalUpdateProfile"
                class="cursor-pointer flex justify-center items-center bg-colorviolet text-white p-2 rounded"
              >
                Modify Profile
              </button>
            </div>

            <button
              type="button"
              @click="showModalProfileSuppress"
              class="cursor-pointer flex justify-center items-center bg-red-500 text-white p-2 rounded"
            >
              Delete Account
            </button>
          </div>

          <table class="table-fixed w-full border border-gray-200 rounded-lg mb-4 md:table-fixed">
            <thead class="bg-gray-50">
              <tr class="">
                <th class="px-4 py-2 text-left quicksand">
                  <span>Pseudo</span>
                </th>
              </tr>
            </thead>
            <tbody class="bg-white">
              <tr class="border-b border-gray-200">
                <td class="px-4 py-2">
                  <input
                    type="text"
                    class="border-gray-300 border-2 outline-none py-2 px-2 rounded-md w-full"
                    v-model="pseudos"
                  />
                  <div class="mt-1">
                    <span class="text-red-600 italic" v-if="errors?.pseudo">{{
                  errors.pseudo[0]
                }}</span>
                  </div>

                </td>
              </tr>
            </tbody>
          </table>

          <table class="table-fixed w-full border border-gray-200 rounded-lg mb-4 md:table-fixed">
            <thead class="bg-gray-50">
              <tr class="">
                <th class="px-4 py-2 text-left quicksand">
                  <span>Email</span>
                </th>
              </tr>
            </thead>
            <tbody class="bg-white">
              <tr class="border-b border-gray-200">
                <td class="px-4 py-2">
                  <input
                    type="text"
                    class="border-gray-300 border-2 outline-none py-2 px-2 rounded-md w-full"
                    v-model="email"
                  />
                   <div class="mt-1">
                    <span class="text-red-600 italic" v-if="errors?.email">{{
                  errors.email[0]
                }}</span>
                   </div>

                </td>
              </tr>
            </tbody>
          </table>

          <table class="table-fixed w-full border border-gray-200 rounded-lg mb-10 md:table-fixed">
            <thead class="bg-gray-50">
              <tr class="">
                <th class="px-4 py-2 text-left quicksand">
                  <span>Lastname</span>
                </th>
              </tr>
            </thead>
            <tbody class="bg-white">
              <tr class="border-b border-gray-200">
                <td class="px-4 py-2">
                  <input
                    type="text"
                    class="border-gray-300 border-2 outline-none py-2 px-2 rounded-md w-full"
                    v-model="lastname"
                  />
                   <div class="mt-1">
                     <span class="text-red-600 italic" v-if="errors?.lastname">{{
                  errors.lastname[0]
                }}</span>
                   </div>

                </td>
              </tr>
            </tbody>
          </table>

          <table class="table-fixed w-full border border-gray-200 rounded-lg mb-10 md:table-fixed">
            <thead class="bg-gray-50">
              <tr class="">
                <th class="px-4 py-2 text-left quicksand">
                  <span>Firstname</span>
                </th>
              </tr>
            </thead>
            <tbody class="bg-white">
              <tr class="border-b border-gray-300">
                <td class="px-4 py-2">
                  <input
                    type="text"
                    class="border-gray-300 border-2 outline-none py-2 px-2 rounded-md w-full"
                    v-model="firstname"
                  />
                  <div class="mt-1">
                      <span class="text-red-600 italic " v-if="errors?.firstname">{{
                  errors.firstname[0]
                }}</span>
                  </div>
                </td>

              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <ModalConfirm
        v-show="isModalUpdateProfile"
        @update="submitUpdateProfile"
        @close="closeModalUpdateProfile"
        :type="profil"
        :loading="auth.loading"
      />
      <ModalSuppress
        v-show="isModalSuppress"
        @close="closeModalProfileSuppress"
        :type="profileSuppress"
        :loading="auth.loading"
      />
    </div>
  </LayoutComponent>
</template>
<script setup>
import LayoutComponent from '@/components/panel/LayoutComponent.vue'
import { useAuthStore } from '@/stores/authstore'
import ModalConfirm from '@/components/panel/Modal/ModalConfirm.vue'
import ModalSuppress from '@/components/panel/Modal/ModalSuppress.vue'

import { ref } from 'vue'

import { toast } from 'vue-sonner'
const auth = useAuthStore()

const pseudos = ref('')
const lastname = ref('')
const firstname = ref('')
const email = ref('')

pseudos.value = auth.profile.pseudo
lastname.value = auth.profile.lastname
firstname.value = auth.profile.firstname
email.value = auth.profile.email

const errors = ref({})

async function submitUpdateProfile() {
  try {
    auth.loading = true
    const data = {
      pseudo: pseudos.value,
      lastname: lastname.value,
      firstname: firstname.value,
      email: email.value,
    }
    await auth.updateProfile(data)
    auth.loading = false
    errors.value={}
    toast(`Modification of ${pseudos.value}'s profile with success`)
    closeModalUpdateProfile()
  } catch (error) {
    console.log(error)
    auth.loading = false
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors
    }
     closeModalUpdateProfile()
    toast.error('Modification of profile failed')
  }
}

const profil = 'profile'
const profileSuppress = 'profile'
const isModalUpdateProfile = ref(false)
const isModalSuppress = ref(false)

function showModalUpdateProfile() {
  isModalUpdateProfile.value = true
}
function closeModalUpdateProfile() {
  isModalUpdateProfile.value = false
}

function showModalProfileSuppress() {
  isModalSuppress.value = true
}
function closeModalProfileSuppress() {
  isModalSuppress.value = false
}
</script>
