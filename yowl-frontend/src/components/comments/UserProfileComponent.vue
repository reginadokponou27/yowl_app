<template>
    <div class="flex-1 h-full p-4 rounded-2xl shadow-md lg:mx-0 md:mx-10 mx-20  nunito">
        <div class="flex justify-end items-center space-x-5">
            <RouterLink to="/forgot-password" class="bg-colorblue rounded-lg p-2 text-white">Forgot your password?</RouterLink>
            <button type="button" class="bg-red-600 rounded-lg p-2 text-white" @click.prevent="onShowDeleteModal">Delete my account</button>
        </div>
        <div class="flex items-center justify-center">
            <h1 class="uppercase text-gray-400">My Stats</h1>
        </div>
        <div class="flex flex-cols-2 items-center justify-center space-x-5 py-10">
            <div class="flex items-center justify-between bg-gray-100 rounded-2xl py-10 px-20 shadow w-sm">
                <div>
                    <h1>My likes</h1>
                    <span class="text-gray-500 text-2xl">{{ votes?.totalUpVotes }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="green" class="size-12">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                </svg>
            </div>
            <div class="flex items-center justify-between bg-gray-100 rounded-2xl py-10 px-20 shadow w-sm">
                <div>
                    <h1>My dislikes</h1>
                    <span class="text-gray-500 text-2xl">{{ votes?.totalDownVotes }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="red" class="size-12">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.498 15.25H4.372c-1.026 0-1.945-.694-2.054-1.715a12.137 12.137 0 0 1-.068-1.285c0-2.848.992-5.464 2.649-7.521C5.287 4.247 5.886 4 6.504 4h4.016a4.5 4.5 0 0 1 1.423.23l3.114 1.04a4.5 4.5 0 0 0 1.423.23h1.294M7.498 15.25c.618 0 .991.724.725 1.282A7.471 7.471 0 0 0 7.5 19.75 2.25 2.25 0 0 0 9.75 22a.75.75 0 0 0 .75-.75v-.633c0-.573.11-1.14.322-1.672.304-.76.93-1.33 1.653-1.715a9.04 9.04 0 0 0 2.86-2.4c.498-.634 1.226-1.08 2.032-1.08h.384m-10.253 1.5H9.7m8.075-9.75c.01.05.027.1.05.148.593 1.2.925 2.55.925 3.977 0 1.487-.36 2.89-.999 4.125m.023-8.25c-.076-.365.183-.75.575-.75h.908c.889 0 1.713.518 1.972 1.368.339 1.11.521 2.287.521 3.507 0 1.553-.295 3.036-.831 4.398-.306.774-1.086 1.227-1.918 1.227h-1.053c-.472 0-.745-.556-.5-.96a8.95 8.95 0 0 0 .303-.54" />
                </svg>
            </div>
        </div>
        <div class="flex items-center justify-center">
            <h1 class="uppercase text-gray-400">My Infos</h1>
        </div>
        <div class="relative   flex justify-center items-center mb-12 mt-12">
            <img :src="authorAvatarUrl" alt="User avatar" class="w-24 h-24 rounded-full border-4 border-purple-500 shadow-md object-cover"/>
        </div>
        <!-- <h2 class="text-xl font-semibold text-gray-900 ">{{ profile.firstname }} {{ profile.lastname }}</h2>
        <p class="text-gray-500 text-sm">{{ profile.pseudo }}</p>
        <p class="text-gray-500 text-sm">{{ profile.email }}</p> -->
        <form class="w-[65%] mx-auto" @submit.prevent="submitUpdateProfile">
            <div>
                <div class="flex lg:flex-nowrap flex-wrap gap-4">
                    <div class="mb-4 w-[100%]">
                        <div class="flex gap-1">
                            <label for="name" class="">Name</label>
                        </div>
                        <div>
                            <input class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2" type="text" v-model="profile.lastname"/>
                            <span class="text-red-600 italic" v-if="errors?.lastname">
                                {{ errors.lastname[0] }}
                            </span>
                        </div>
                    </div>
                    <div class="mb-4 w-[100%]">
                        <div class="flex gap-1">
                            <label for="firstname" class="">First Name</label>
                        </div>
                        <div>
                            <input class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2" type="text" v-model="profile.firstname"/>
                            <span class="text-red-600 italic" v-if="errors?.firstname">
                                {{ errors.firstname[0] }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap gap-4">
                    <div class="mb-4 w-[100%]">
                        <div class="flex gap-1">
                            <label for="pseudo" class="">Pseudo</label>
                        </div>
                        <div>
                            <input class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2" type="text" v-model="profile.pseudo"/>
                            <span class="text-red-600 italic" v-if="errors?.pseudo">
                                {{ errors.pseudo[0] }}
                            </span>
                        </div>
                    </div>
                    <div class="mb-4 w-[100%]">
                        <div class="flex gap-1">
                            <label for="birthdate" class="">Birth of date</label>
                        </div>
                        <div>
                            <input class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2" type="date" v-model="profile.birth_date" disabled/>
                            <span class="text-red-600 italic" v-if="errors?.birth_date">
                                {{ errors.birth_date[0] }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex lg:flex-nowrap flex-wrap gap-4">
                    <div class="mb-4 w-[100%]">
                        <div class="flex gap-1">
                            <label for="email" class="">Email</label>
                        </div>
                        <div>
                            <input class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2" type="email" v-model="profile.email"/>
                            <span class="text-red-600 italic" v-if="errors?.email">{{ errors.email[0] }}</span>
                        </div>
                    </div>
                    <div class="mb-4 w-[100%]">
                        <div class="flex gap-1">
                            <label for="phone" class="">Phone Number</label>
                        </div>
                        <div>
                            <input class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2" type="phone" v-model="profile.phone"/>
                            <span class="text-red-600 italic" v-if="errors?.phone">{{ errors.phone[0] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-[3%] text-center">
                <button type="submit" class="bg-colorviolet quicksand hover:shadow-2xl text-white rounded-lg lg:w-[20%] md:w-[30%] w-[60%] mb-4 cursor-pointer h-auto p-3 text-center font-medium">
                    <div v-if="isLoading === false">Update</div>
                    
                    <div v-else class="inline-flex gap-4">
                        <VueSpinner size="20" color="white" />
                    </div>
                </button>
            </div>
        </form>
    </div>
    <div v-if="showDeleteModal" tabindex="-1" class="fixed inset-0 flex z-50 justify-center items-center bg-black/50 backdrop-blur-sm">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" @click.prevent="showDeleteModal = false">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="p-4 md:p-5 text-center">
                    <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to delete your profile?</h3>
                    <div class="flex flex-col justify-center items-center px-5 py-1 space-x-1">
                        <label for="" class="text-sm text-gray-500 font-normal">Enter your password</label>
                        <input type="text" v-model="password" class="border-b border-gray-400 p-2 rounded-lg opacity-50 focus:opacity-100 w-full focus:border-black focus:outline-hidden mb-2">
                    </div>
                    <button type="button" class="px-5 py-2.5 text-sm font-medium text-gray-500 bg-white border-gray-300 rounded-lg hover:bg-gray-100 mr-2" @click.prevent="showDeleteModal = false">
                        Cancel
                    </button>
                    <button type="button" class="py-2.5 px-5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700" @click.prevent="deleteProfile">Yes, delete it</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import YowlService from '@/services/service';
import { useAuthStore } from '@/stores/authstore';
import { VueSpinner } from 'vue3-spinners';
import { toast } from 'vue-sonner';
import router from '@/router';

// states variables
const profile = ref([]);
const votes = ref();
const isLoading = ref(true);
const error = ref(null);

onMounted(async () => {
  try {
    const response = await YowlService.getProfile();
    profile.value = response.data;
  } catch (err) {
    console.error("Error retrieving profile:", err);
    error.value = "Unable to load your profile. You must be logged to see your profile.";
  } finally {
    isLoading.value = false;
  }
});

const auth = useAuthStore()
const errors = ref({})
async function submitUpdateProfile() {
  try {
    auth.loading=true
    const params = {
      lastname: profile.value.lastname,
      firstname: profile.value.firstname,
      pseudo: profile.value.pseudo,
      email: profile.value.email,
      phone: profile.value.phone,
    }
    await auth.updateProfile(params)
    toast.success('Update successful')
} catch (error) {
    errors.value = auth.errorauth
    auth.loading=false
    if (error.response?.status === 422) {
        errors.value = error.response.data.errors
    }
    toast.error('Registration failed')
} finally {
    auth.loading=false
}

}

const showDeleteModal = ref(false);

function onShowDeleteModal() {
    showDeleteModal.value = true;
}
const password = ref('');
async function deleteProfile() {
    try {
        const params = {
            "password": password.value
        }
        console.log(params);
        await auth.deleteProfile(params)
        auth.clearAuthData()
        return router.push("/signup")
    } catch (error) {
        errors.value = auth.errorauth
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors
        }
        toast.error("Profile deletion failed")
    } 
}

onMounted(async () => {
  try {
    const response = await YowlService.getVotes();
    votes.value = response.data;
  } catch (err) {
    console.error("Error getting votes:", err);
    error.value = "Your votes aren't availables.";
  } finally {
    isLoading.value = false;
  }
});

// Avatar de l'auteur
const authorAvatarUrl = computed(() => {
  const baseUrl = import.meta.env.VITE_API_URL.replace('/api', '');
  return profile.value.avatar_url
    ? `${baseUrl}/storage/${profile.value.avatar_url}`
    : 'https://ui-avatars.com/api/?name=' + encodeURIComponent(profile.value.pseudo);
});
</script>