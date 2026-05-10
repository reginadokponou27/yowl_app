<template>
    <div class="bg-colorviolet px-4 py-3 w-auto rounded-md text-white mb-[2%] cursor-pointer text-center">{{ props.title }}</div>
</template>
<script setup>
const props=defineProps({
    title:String
})
</script>