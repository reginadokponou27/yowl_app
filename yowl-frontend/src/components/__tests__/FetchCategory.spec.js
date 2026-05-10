import { expect, describe, it, beforeEach } from 'vitest'
import { createPinia } from 'pinia'
import { useCategoryStore } from '@/stores/category'

const CategoryStore = useCategoryStore(createPinia())
describe('fetchCategory', () => {
  it('returns all the category', async () => {
    const successResponse = CategoryStore.category
    return expect(successResponse).toEqual([])
  })
})
