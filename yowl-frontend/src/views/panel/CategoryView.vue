<template>
  <LayoutComponent>
    <div class="px-[4%] pt-[6%] nunito">
      <div class="flex justify-end">
        <ButtonAddComponent title="Add new Category" @click="showModalAdd" />
      </div>
      <div class="flex justify-center items-center" v-show="isModalAdd">
        <FormCategory @close="closeModalAdd" :addModal="isModalAdd" />
      </div>
      <div class="flex justify-center items-center" v-show="isModalUpdate">
        <FormCategory @close="closeModalUpdate" :updateModal="isModalUpdate" />
      </div>
      <div class="mb-4 text-xl">Categories</div>
      <div class="relative overflow-x-auto rounded-md">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
          <thead class="text-lg text-gray-700 uppercase bg-gray-50 quicksand">
            <tr class="">
              <th class="px-4 py-2 text-left">Id</th>
              <th class="px-4 py-2 text-left">Name</th>
              <th class="px-4 py-2 text-left">Description</th>

              <th class="px-4 py-2 text-center">Actions</th>
            </tr>
          </thead>

          <tbody class="bg-white" v-if="categoryStore.category.length !== 0">
            <tr
              class="bg-white border-b border-gray-200 text-base"
              v-for="category in categoryStore.category"
              :key="category.id"
            >
              <td class="px-4 py-2">{{ category.id }}</td>
              <td class="px-4 py-2">{{ category.name }}</td>

              <td class="px-4 py-2">{{ category.description }}</td>

              <td class="px-4 py-2 cursor-pointer">
                <div class="flex justify-center space-x-2">
                  <button
                    class="p-1 bg-gray-100 rounded-md cursor-pointer z-50 px-2"
                    @click="showModalUpdate(category.id, category.name, category.description)"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="1.5"
                      stroke="currentColor"
                      class="size-5 text-yellow-600"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"
                      />
                    </svg>
                  </button>
                  <button
                    class="p-1 bg-gray-100 rounded-md z-50 cursor-pointer px-2"
                    @click="showModalSuppress(category.id, category.name, category.description)"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="1.5"
                      stroke="currentColor"
                      class="size-5 text-red-600"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                      />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
          <tbody v-else>
            No category found
          </tbody>
        </table>
      </div>
      <ModalSuppress
        v-show="isModalSuppress"
        @close="closeModalSuppress"
        :type="category"
        :id="categoryStore.listsuppressCategory.id"
        :name="categoryStore.listsuppressCategory.name"
        :loading="categoryStore.loading"
      />
    </div>
  </LayoutComponent>
</template>
<script setup>
import LayoutComponent from '@/components/panel/LayoutComponent.vue'
import ButtonAddComponent from '@/components/Button/ButtonAddComponent.vue'
import { onMounted, ref } from 'vue'
import { useCategoryStore } from '@/stores/category'
import FormCategory from '@/components/panel/Forms/FormCategory.vue'
import ModalSuppress from '@/components/panel/Modal/ModalSuppress.vue'

const categoryStore = useCategoryStore()
onMounted(async () => {
  await categoryStore.fetchCategory()
})

const category = 'category'
const isModalAdd = ref(false)
const isModalUpdate = ref(false)
const isModalSuppress = ref(false)
function showModalAdd() {
  isModalAdd.value = true
}
function closeModalAdd() {
  isModalAdd.value = false
}

function showModalUpdate(id, name, description) {
  const params = { id, name, description }
  isModalUpdate.value = true
  categoryStore.storeCategoryUpdate(params)
}
function closeModalUpdate() {
  isModalUpdate.value = false
  categoryStore.clearCategoryUpdate()
}
function showModalSuppress(id, name, description) {
  const params = { id, name, description }
  isModalSuppress.value = true
  categoryStore.storeCategorySuppress(params)
}
function closeModalSuppress() {
  isModalSuppress.value = false
  categoryStore.clearCategorySuppress()
}
</script>
