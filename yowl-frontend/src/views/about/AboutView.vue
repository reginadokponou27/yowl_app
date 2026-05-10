<script setup lang="ts">
import ContactSection from '@/components/home/ContactSection.vue';
import StatsSection from '@/components/home/StatsSection.vue';
import LayoutInterface from '@/components/layouts/layout-interface.vue';

</script>

<template>
    <LayoutInterface>
        <main class="flex-grow nunito bg-gradient-to-r from-[#F8F9FF] to-[#ECEAFF]">
            <section class="mb-20 px-6 md:px-20 py-16 relative bg-white">
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="md:w-1/2">
                        <h2 class="text-3xl font-bold text-dark mb-6 quicksand">Our Story</h2>
                        <p class="text-gray-700 mb-4"><span class="font-semibold">Yowl</span> was born from a simple idea  — to create a space where people can connect, share and grow through genuine digital experiences. We believe technology should bring people together.</p>
                        <p class="text-gray-700 mb-4">From a small team of passionate developers and designers, Yowl has evolved into a growing community platform that bridges creativity, communication and innovation.</p>
                        <p class="text-gray-700">Our goal is to empower individuals and brands to express themselves freely, while fostering authentic engagement and meaningful collaboration online.</p>
                    </div>
                    <div class="md:w-1/2">
                        <video class="video rounded-lg" ref="video" autoplay>
                            <source src="../../assets/videos/large.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
            </section>
            <section class="mb-20 px-6 md:px-20 py-16">
                <h2 class="text-3xl font-bold text-dark mb-12 text-center quicksand">Meet Our Teams</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="bg-white rounded-2xl shadow overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1590086783191-a0694c7d1e6e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="CEO" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-dark mb-1">Saïd ARIKAMA CHABI</h3>
                            <p class="text-primary-600 font-medium mb-3">CEO & Co-Founder</p>
                            <p class="text-gray-600">Fullstack developper from Epitech Benin</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1573497620053-ea5300f94f21?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="CTO" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-dark mb-1">Samira MVOGO</h3>
                            <p class="text-primary-600 font-medium mb-3">Chief Technology Officer</p>
                            <p class="text-gray-600">Fullstack developper from Epitech Benin</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Chief Ethics Officer" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-dark mb-1">Regina DOKPONOU</h3>
                            <p class="text-primary-600 font-medium mb-3">Chief Ethics Officer</p>
                            <p class="text-gray-600">Fullstack developper from Epitech Benin</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Chief Ethics Officer" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-dark mb-1">Christ BANIDJE</h3>
                            <p class="text-primary-600 font-medium mb-3">Chief Ethics Officer</p>
                            <p class="text-gray-600">Fullstack developper from Epitech Benin</p>
                        </div>
                    </div>
                </div>
            </section>
            <StatsSection />
            <ContactSection />
        </main>
    </LayoutInterface>
</template>
