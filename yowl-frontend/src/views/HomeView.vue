<script setup>
import ContactSection from '@/components/home/ContactSection.vue'
import StatsSection from '@/components/home/StatsSection.vue'
import layoutInterface from '@/components/layouts/layout-interface.vue'

</script>

<template>
  <layoutInterface>
    <main class="flex-grow nunito bg-gradient-to-r from-[#F8F9FF] to-[#ECEAFF]">
      <section class="text-center py-10 px-6 md:mx-auto relative bg-white">
        <div class="flex flex-col justify-center items-center">
          <p class="text-sm uppercase tracking-wider text-[#5E35B1] mb-4">WELCOME TO</p>
          <h1
            class="text-5xl md:text-7xl font-extrabold quicksand text-transparent bg-clip-text bg-gradient-to-r from-[#231465] to-[#ED1E79] mb-6 transition-transform duration-300 hover:scale-105"
          >
            YOWL
          </h1>
        </div>
        <dotlottie-wc
          class="absolute hidden lg:block"
          src="https://lottie.host/b919fe4f-5c74-49a7-8afb-a3891139f179/SFjSLJheLp.lottie"
          style="width: 300px; height: 300px;"
          autoplay
          loop
        ></dotlottie-wc>
        <p class="max-w-3xl mx-auto text-lg md:text-xl text-gray-600 leading-relaxed">
          Comment on <strong>anything</strong> across the web. Share your thoughts, spark
          discussions, and see what others are saying — anywhere online.
        </p>
        <p>"The web, finally social everywhere."</p>
        <div class="mt-8 flex flex-col md:flex-row justify-center items-center gap-4">
          <router-link
            to="/signup"
            class="px-8 py-3 rounded-full bg-gradient-to-r from-[#6C63FF] to-[#ED1E79] text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300"
            >Try Yowl</router-link
          >
          <button
            href="#howitworks"
            class="px-8 py-3 rounded-full border-2 border-[#6C63FF] text-[#6C63FF] font-semibold cursor-pointer hover:shadow-xl hover:scale-105 transition-all duration-300"
          >
            See how it works
          </button>
        </div>
        <!-- <dotlottie-wc class="absolute mr-60" src="https://lottie.host/cdc098ca-df4b-41f6-825a-804d0cdda8cc/HDGhGolfeb.lottie" style="width: 300px;height: 300px" autoplay loop></dotlottie-wc> -->
        <div class="relative flex justify-center mt-12">
          <!-- <img src="@/assets/images/socialmedia_tech.png" alt="Comment logo" class="scale-x-[-1] w-auto h-60 absolute"/> -->
          <!-- <div class="w-full md:w-3/5 lg:w2/5 rounded-2xl shadow-2xl overflow-hidden bg-white"> -->
          <img
            src="@/assets/images/comments.jpg"
            alt="Comments"
            class="rounded-2xl shadow-xl hover:scale-105 transition-transform duration-500"
          />
          <!-- </div> -->
        </div>
      </section>

      <section class="bg-[#F5F5F5] py-16 px-12 md:px-20">
        <div class="grid lg:grid-cols-2 items-center max-w-6xl gap-10 mx-auto">
          <div class="text-left max-w-lg">
            <h3 class="text-2xl md:text-3xl font-bold mb-4 quicksand">User chat</h3>
            <p class="text-gray-600 mb-6 leading-relaxed">
              Without a user chat feature, a network might feel incomplete — but don't worry, we got
              it covered.
              <br /><br />
              Yowl lets you interact directly with anyone in the community, wherever you are online
              — seamlessly integrated into your favorite platforms.
            </p>

            <router-link
              to="/signup"
              class="px-8 py-3 rounded-full bg-gradient-to-r from-[#6C63FF] to-[#ED1E79] text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300"
              >Join us now</router-link
            >
          </div>

          <div class="w-[70%] mx-auto">
            <div class="lg:block hidden">
              <div class="flex h-full gap-6">
                <div class="flex flex-col w-[50%] h-[100%] gap-6">
                  <div>
                    <img
                      class="rounded-xl shadow-md hover:scale-105 transition-transform duration-500"
                      src="../assets/images/girl-listening-music.jpg"
                      alt="yowl image"
                    />
                  </div>
                  <div>
                    <img
                      class="rounded-xl shadow-md hover:scale-105 transition-transform duration-500"
                      src="../assets/images/communauty.jpg"
                      alt="yowl image"
                    />
                  </div>
                </div>
                <div class="flex flex-col w-[50%] h-[100%] gap-6">
                  <div>
                    <img
                      class="rounded-xl shadow-md hover:scale-105 transition-transform duration-500"
                      src="../assets/images/african-american.jpg"
                      alt="yowl image"
                      srcset=""
                    />
                  </div>
                  <div>
                    <img
                      class="rounded-xl shadow-md hover:scale-105 transition-transform duration-500"
                      src="../assets/images/portrait.jpg"
                      alt="yowl image"
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section id="howitworks" class="px-12 md:px-20 py-16">
        <div class="max-w-6xl mx-auto">
          <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl md:text-4xl font-bold text-[#231465] quicksand">How it work?</h2>
            <p class="text-gray-600 hidden sm:block">
              Install the extension to your browser or use the web app — comment any page in one
              click.
            </p>
          </div>

          <div class="grid md:grid-cols-3 grid-cols-1 gap-6">
            <div class="bg-white shadow rounded-2xl p-8 hover:-translate-y-2 transition-transform">
              <div class="text-3xl font-bold text-[#6C63FF] mb-3">1</div>
              <h3 class="font-semibold mb-2">Install Yowl</h3>
              <p class="text-sm text-gray-600">
                Add the YOWL extension to your browser or use the web app — takes less than 30s.
              </p>
            </div>
            <div class="bg-white shadow rounded-2xl p-8 hover:-translate-y-2 transition-transform">
              <div class="text-3xl font-bold text-[#6C63FF] mb-3">2</div>
              <h3 class="font-semibold mb-2">Browse anything</h3>
              <p class="text-sm text-gray-600">
                Articles, videos, shops, forums — Everything is commentable.
              </p>
            </div>
            <div class="bg-white shadow rounded-2xl p-8 hover:-translate-y-2 transition-transform">
              <div class="text-3xl font-bold text-[#6C63FF] mb-3">3</div>
              <h3 class="font-semibold mb-2">Yowl it!</h3>
              <p class="text-sm text-gray-600">
                Open the YOWL bubble and leave your comment — Your thoughts are visible by the
                entire YOWL community.
              </p>
            </div>
          </div>
        </div>
      </section>
      <section class="px-12 md:mx-auto py-16">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">
          <div>
            <h3 class="text-3xl font-bold text-[#231465] mb-4 quicksand">Why Yowl?</h3>
            <p class="text-gray-600 mb-6">
              Yowl brings conversations to the places they belong — on the content. No more hunting
              for discussions or limited comment sections. Connect, debate, and learn directly on
              the pages you read.
            </p>
            <ul class="space-y-3">
              <li class="flex items-start gap-3">
                <div
                  class="w-10 h-10 rounded-full bg-white shadow flex items-center justify-center"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="17"
                    height="17"
                    fill="#FFD700"
                    class="bi bi-chat-square-heart-fill"
                    viewBox="0 0 16 16"
                  >
                    <path
                      d="M2 0a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2.5a1 1 0 0 1 .8.4l1.9 2.533a1 1 0 0 0 1.6 0l1.9-2.533a1 1 0 0 1 .8-.4H14a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm6 3.993c1.664-1.711 5.825 1.283 0 5.132-5.825-3.85-1.664-6.843 0-5.132"
                    />
                  </svg>
                </div>
                <div>
                  <div class="font-semibold">Universal comments</div>
                  <div class="text-sm text-gray-600">
                    Comment anywhere — even sites without comments.
                  </div>
                </div>
              </li>
              <li class="flex items-start gap-3">
                <div
                  class="w-10 h-10 rounded-full bg-white shadow flex items-center justify-center"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="17"
                    height="17"
                    fill="#FFD700"
                    class="bi bi-globe-europe-africa"
                    viewBox="0 0 16 16"
                  >
                    <path
                      d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0M3.668 2.501l-.288.646a.847.847 0 0 0 1.479.815l.245-.368a.81.81 0 0 1 1.034-.275.81.81 0 0 0 .724 0l.261-.13a1 1 0 0 1 .775-.05l.984.34q.118.04.243.054c.784.093.855.377.694.801-.155.41-.616.617-1.035.487l-.01-.003C8.274 4.663 7.748 4.5 6 4.5 4.8 4.5 3.5 5.62 3.5 7c0 1.96.826 2.166 1.696 2.382.46.115.935.233 1.304.618.449.467.393 1.181.339 1.877C6.755 12.96 6.674 14 8.5 14c1.75 0 3-3.5 3-4.5 0-.262.208-.468.444-.7.396-.392.87-.86.556-1.8-.097-.291-.396-.568-.641-.756-.174-.133-.207-.396-.052-.551a.33.33 0 0 1 .42-.042l1.085.724c.11.072.255.058.348-.035.15-.15.415-.083.489.117.16.43.445 1.05.849 1.357L15 8A7 7 0 1 1 3.668 2.501"
                    />
                  </svg>
                </div>
                <div>
                  <div class="font-semibold">Global community</div>
                  <div class="text-sm text-gray-600">
                    See perspectives from people around the world.
                  </div>
                </div>
              </li>
              <li class="flex items-start gap-3">
                <div
                  class="w-10 h-10 rounded-full bg-white shadow flex items-center justify-center"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="17"
                    height="17"
                    fill="#FFD700"
                    class="bi bi-shield-fill-check"
                    viewBox="0 0 16 16"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 63 63 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m2.146 5.146a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793z"
                    />
                  </svg>
                </div>
                <div>
                  <div class="font-semibold">Privacy first</div>
                  <div class="text-sm text-gray-600">
                    Your data is yours. Minimal tracking, clear privacy policy.
                  </div>
                </div>
              </li>
            </ul>
          </div>
          <div class="flex justify-end">
            <div class="bg-white rounded-2xl p-6 shadow-lg w-full md:w-[420px]">
              <div class="h-64 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                <video class="video rounded-lg" ref="video" autoplay>
                  <source src="@/assets/videos/large-1.mp4" type="video/mp4">
                </video>
              </div>
              <div class="mt-4 space-y-2">
                <div class="flex items-center gap-3">
                  <div
                    class="w-10 h-10 rounded-full bg-[#6C63FF] text-white flex items-center justify-center"
                  >
                    A
                  </div>
                  <div>
                    <div class="font-semibold">Angelique K.</div>
                    <div class="text-sm text-gray-500">Saved me from buying the wrong product.</div>
                  </div>
                </div>
                <div class="flex items-center gap-3">
                  <div
                    class="w-10 h-10 rounded-full bg-[#ED1E79] text-white flex items-center justify-center"
                  >
                    T
                  </div>
                  <div>
                    <div class="font-semibold">Thomas S.</div>
                    <div class="text-sm text-gray-500">Simple and honest.</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="px-12 md:mx-auto py-16">
        <div class="max-w-6xl mx-auto">
          <h3 class="text-3xl font-bold mb-8 text-center text-[#231465] quicksand">
            What people say?
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow">
              <p class="italic text-gray-700">
                "Yowl helped me find honest opinions before buying online. Love it!"
              </p>
              <div class="mt-4 font-semibold">— Angelique K.</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow">
              <p class="italic text-gray-700">
                "Finally a community where feedback is respected. Feels fresh and real."
              </p>
              <div class="mt-4 font-semibold">— Thomas S.</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow">
              <p class="italic text-gray-700">
                "It's like Reddit but cleaner and focused on real experiences."
              </p>
              <div class="mt-4 font-semibold">— Patrice T.</div>
            </div>
          </div>
        </div>
      </section>
      <section class="bg-white py-12 px-12 md:mx-auto">
        <div class="max-w-4xl mx-auto text-center">
          <h3 class="text-2xl md:text-3xl font-bold mb-4 quicksand">
            Ready to make the web social everywhere?
          </h3>
          <p class="text-gray-600 mb-6">
            Install the extension, create an account and start commenting anywhere online.
          </p>
          <div class="flex justify-center gap-4">
            <router-link
              to="/signup"
              class="px-8 py-3 rounded-full bg-gradient-to-r from-[#6C63FF] to-[#ED1E79] text-white font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300"
              >Try Yowl</router-link
            >
          </div>
        </div>
      </section>
      <StatsSection />
      <ContactSection />
    </main>
  </layoutInterface>
</template>
