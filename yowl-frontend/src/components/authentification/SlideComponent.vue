<template>
  <div class="relative z-50">
    <Carousel
      class="w-full"
      :plugins="[
        Autoplay({
          delay: 5000,
        }),
      ]"
    >
      <CarouselContent>
        <CarouselItem>
          <div
            class="lg:w-full lg:h-screen w-full h-[40%] relative z-50 bg-cover shadow-2xl bg-[url(../assets/images/friends.jpg)]"
            alt="yowl communauty"
          >
            <div
              class="bg-black opacity-[40%] w-full h-full relative flex justify-center items-center"
            ></div>
            <router-link to="/">
              <div
                class="bg-white w-11 h-11 rounded-full opacity-95 cursor-pointer absolute top-0 left-0 mt-8 ml-8 flex justify-center items-center"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="size-6"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18"
                  />
                </svg>
              </div>
            </router-link>
            <div
              class="absolute hidden lg:block top-0 left-0 opacity-100 quicksand mt-[32%] ml-[5%]"
            >
              <div>
                <div class="flex gap-4">
                  <div class="relative bg-white w-[9rem] h-[0.6rem] shadow"></div>
                  <span
                    class="lg:text-[2rem] text-3xl font-semibold whitespace-nowrap text-white mt-[-4%]"
                  >
                    Join the community</span
                  >
                </div>

                <div
                  class="text-white opacity-100 lg:text-xl w-[30%] text-lg tracking-wide z-10 leading-8 font-medium mt-[3%]"
                >
                  YOWL is a young community that shares opinions on anything and everything.
                </div>
              </div>
            </div>
          </div>
        </CarouselItem>
        <CarouselItem>
          <div
            class="lg:w-full lg:h-screen w-full h-[40%] relative z-50 bg-cover shadow-2xl bg-[url(../assets/images/authentic-small.jpg)]"
            alt="yowl communauty"
          >
            <div
              class="bg-black opacity-[30%] w-full h-full relative flex justify-center items-center"
            ></div>
            <router-link to="/">
              <div
                class="bg-white w-11 h-11 rounded-full opacity-95 cursor-pointer absolute top-0 left-0 mt-8 ml-8 flex justify-center items-center"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="size-6"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18"
                  />
                </svg>
              </div>
            </router-link>
            <div
              class="absolute hidden lg:block top-0 left-0 opacity-100 quicksand mt-[32%] ml-[5%]"
            >
              <div>
                <div class="flex gap-4">
                  <div class="relative bg-white w-[9rem] h-[0.6rem] shadow"></div>
                  <span
                    class="lg:text-[2rem] text-3xl font-semibold whitespace-nowrap text-white mt-[-4%]"
                  >
                    Join the community</span
                  >
                </div>

                <div
                  class="text-white opacity-100 lg:text-xl w-[30%] text-lg tracking-wide z-10 leading-8 font-medium mt-[3%]"
                >
                  YOWL is a young community that shares opinions on anything and everything.
                </div>
              </div>
            </div>
          </div>
        </CarouselItem>
      </CarouselContent>
      <CarouselPrevious />
      <CarouselNext />
    </Carousel>
  </div>
</template>

<script setup>
import {
  Carousel,
  CarouselContent,
  CarouselItem,
  CarouselNext,
  CarouselPrevious,
} from '@/components/ui/carousel'
import Autoplay from 'embla-carousel-autoplay'
</script>
