<template>
  <LayoutComponent>
    <div class="px-[4%] pt-[6%] nunito">

      <div class="mb-4 text-xl text-gray-700">
        <span class="hover:underline cursor-pointer" :class="{active: isActive}"  @click="showtablecomments">Unreported comments</span>
        |
        <span class="hover:underline cursor-pointer" :class="{active: !isActive}" @click="showtablecommentsReport" >Reported comments</span> </div>

       <div class="relative overflow-x-auto rounded-md"  v-if="isActive">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
          <thead class="text-lg text-gray-700 uppercase bg-gray-50 quicksand">
            <tr class="">
              <th class="px-4 py-2 text-left">Pseudo</th>
              <th class="px-4 py-2 text-left"> Category Name</th>
              <th  class="px-4 py-2 text-left">Content</th>
              <th class="px-4 py-2 text-left">Upvotes</th>
              <th class="px-4 py-2 text-left">Downvotes</th>
               <th class="px-4 py-2 text-left">Actions</th>
            </tr>
          </thead>

          <tbody class="bg-white" v-if="commentStore.commentsUnreported.length !== 0">
            <tr
              class="bg-white border-b border-gray-200 text-base"
              v-for="comment in commentStore.commentsUnreported"
              :key="comment.id"
            >
              <td class="px-4 py-2">{{ comment.user.pseudo }}</td>
              <td class="px-4 py-2">  {{ comment.category?.name }}</td>
              <td class="px-4 py-2">{{ comment.content }}</td>
              <td class="px-4 py-2">{{ comment.upvotes }}</td>
              <td class="px-4 py-2">{{ comment.downvotes }}</td>

              <td class="px-4 py-2 cursor-pointer">

                  <button
                  @click="hideComment(comment.id)"
                    class="p-1 bg-red-600 text-white rounded-md z-50 cursor-pointer px-2"
                  >
                   Hide
                  </button>

              </td>
            </tr>
          </tbody>
          <tbody v-else>
            No comments found
          </tbody>
        </table>

     </div>
     <div v-else>
       <table class="w-full text-sm text-left rtl:text-right text-gray-500">
          <thead class="text-lg text-gray-700 uppercase bg-gray-50 quicksand">
            <tr class="">
              <th class="px-4 py-2 text-left">Pseudo</th>
              <th class="px-4 py-2 text-left"> Category Name</th>
              <th  class="px-4 py-2 text-left">Content</th>
              <th class="px-4 py-2 text-left">Upvotes</th>
              <th class="px-4 py-2 text-left">Downvotes</th>
               <th class="px-4 py-2 text-left">Actions</th>
            </tr>
          </thead>

          <tbody class="bg-white" v-if="commentStore.commentsReported.length !== 0">
            <tr
              class="bg-white border-b border-gray-200 text-base"
              v-for="comment in commentStore.commentsReported"
              :key="comment.id"
            >
              <td class="px-4 py-2">{{ comment.user.pseudo }}</td>
              <td class="px-4 py-2">  {{ comment.category?.name }}</td>
              <td class="px-4 py-2">{{ comment.content }}</td>
              <td class="px-4 py-2">{{ comment.upvotes }}</td>
              <td class="px-4 py-2">{{ comment.downvotes }}</td>

              <td class="px-4 py-2 cursor-pointer">

                  <button
                  @click="reinstate(comment.id)"
                    class="p-1 bg-green-600 text-white rounded-md z-50 cursor-pointer px-2"
                  >
                   Restore
                  </button>

              </td>
            </tr>
          </tbody>
          <tbody v-else>
            No comments found
          </tbody>
        </table>

     </div>
    </div>
  </LayoutComponent>
</template>
<script setup>
import LayoutComponent from '@/components/panel/LayoutComponent.vue'
import { onMounted, ref} from 'vue'
const isActive=ref(false)
import { useCommentStore } from '@/stores/commentstore'

const commentStore=useCommentStore()
onMounted(async () => {
  await commentStore.fetchCommentsReported()
  await commentStore.fetchCommentsUnreported()
})

function showtablecomments(){
 isActive.value=true
}
function showtablecommentsReport(){
 isActive.value=false
}
async function hideComment(commentId) {
  await commentStore.hideComment(commentId);
}

async function reinstate(commentId) {
  await commentStore.reinstateComment(commentId);
}
</script>
<style scoped>
.active{
  color: purple
}
</style>
