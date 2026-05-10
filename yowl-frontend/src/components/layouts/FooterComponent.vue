<template>
    <footer class="bg-colorblack quicksand z-30">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-200">© 2025 Yowl — Comment freely, everywhere.</div>
            <div class="flex justify-center items-center">
                <img src="../../assets/images/logowithtitle.png" alt="logo" class="w-45 mt-[-3%]">
            </div>
            <div class="flex items-center gap-4">
                <router-link to="/about" class="text-sm text-[#F5F5F5] hover:underline">About</router-link>
                <router-link to="/contact" class="text-sm text-[#F5F5F5] hover:underline">Contact</router-link>
                <router-link to="/legal-mentions" class="text-sm text-[#F5F5F5] hover:underline">Legal mentions</router-link>
                <router-link to="/confidentiality-policy" class="text-sm text-[#F5F5F5] hover:underline">Confidentiality policies</router-link>
            </div>

        </div>
    </footer>
</template>

<script setup>

import { RouterLink } from 'vue-router';


</script>