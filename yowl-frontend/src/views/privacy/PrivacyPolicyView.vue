<template>
    <HeaderComponent />
    <section class="p-20 container flex justify-center items-center mx-auto nunito">
        <div class="font-basic mb-6 ">
            <h1 class="text-3xl font-bold text-purple-400 shadow-text mb-6 flex justify-center items-center quicksand">
                Privacy Policy</h1>

            <div class="mb-8">
                <h1 class="text-xl font-semibold text-gray-700 mt-5 quicksand">Collection of information</h1>
                <p class="nunito">
                    We collect information from you when you register on our site, log in to your account, leave a
                    comment, or log out. The information collected includes your name, email address, phone number, and
                    age.
                    Additionally, we automatically receive and record information from your computer and browser,
                    including your IP address, software and hardware, and the page you request.
                </p>

                <h2 class="font-semibold text-xl text-gray-700 mt-5 quicksand ">Using of informations</h2>
                <p class="nunito">
                    Any of the information we collect from you may be used to:

                    - Personalize your experience and meet your individual needs
                    - Provide personalized advertising content
                    - Improve our website
                    - Improve customer service and meet your needs
                    - Contact you by email
                    - Administer a contest or survey
                </p>

                <h3 class="font-semibold text-xl text-gray-700 mt-5 quicksand">Personnal data</h3>
                <p class="nunito">
                    We are the sole owners of the information collected on this site. Your personal information will not
                    be sold, exchanged, transferred, or given to any other company for any reason whatsoever, without
                    your consent, other than to fulfill a request.
                </p>

                <h1 class="font-semibold text-xl text-gray-700 mt-5 quicksand">Disclosure to Third Parties</h1>
                <p class="nunito">

                    We do not sell, trade, or otherwise transfer your personally identifiable information to
                    third parties. This does not include trusted third parties who assist us in operating our
                    website or conducting our business, as long as those parties agree to keep this information
                    confidential.
                    We believe it is necessary to share information to investigate, prevent, or
                    take action regarding illegal activities, suspected fraud, situations involving
                    potential threats to the physical safety of any person, violations of our
                    Terms of Use, or when required to do so by law.


                    .</p>
                <h2 class="font-semibold text-xl text-gray-700 mt-5 quicksand">Information Protection</h2>
                <p class="nunito">
                    We implement a variety of security measures to maintain the safety of
                    your personal information. We use state-of-the-art encryption to
                    protect sensitive information transmitted online. We also protect your information
                    offline. Only employees who need it to perform a specific job (for example,
                    billing or customer service) are granted access to personally identifiable information. The
                    computers and servers used to store personally identifiable information are
                    maintained in a secure environment.
                </p>
                <h3 class="font-semibold text-xl text-gray-700 mt-5 quicksand">Using of cookies</h3>
                <p class="nunito">
                    Our cookies improve access to our site and identify repeat visitors.
                    In addition, our cookies enhance the user experience by tracking and targeting their
                    interests. However, this use of cookies is in no way linked to any personally identifiable
                    information on our site.


                </p>
                <h1 class="font-semibold text-xl text-gray-700 mt-5">Consent</h1>
                <p class="nunito">
                    By using our site, you consent to our privacy policy.
                </p>

            </div>
        </div>
    </section>
    <FooterComponent />
</template>

<script setup>
import FooterComponent from '@/components/layouts/FooterComponent.vue';
import HeaderComponent from '@/components/layouts/HeaderComponent.vue';
</script>