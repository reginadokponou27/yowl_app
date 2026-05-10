import { expect, describe, it } from 'vitest'
import { useCategoryStore } from '@/stores/category'
import { createPinia } from 'pinia'
// import { useAuthStore } from '@/stores/authstore'

const CategoryStore = useCategoryStore(createPinia())
// const authstore =useAuthStore(createPinia())
describe('AddCategory', () => {
  it('test adding a new category', async () => {
    // await authstore.login({email:"samira.mvogo@epitech.eu", password:"Larsonee123?"})
    // const categories = await CategoryStore.fetchCategory()
    const total = CategoryStore.totalCount
    CategoryStore.addCategory('Portable', 'Portable Description')
    // expect(total).toEqual(categories?.length)
  })
})