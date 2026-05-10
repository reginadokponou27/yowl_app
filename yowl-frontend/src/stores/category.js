import { defineStore } from 'pinia'
import service from '@/services/service'
export const useCategoryStore = defineStore('category', {
  state: () => ({
    category: [],
    listupdateCategory: {},
    listsuppressCategory: {},
    loading: false,
  }),

  getters: {
      totalCount: (state) => state.category.length,
  },

  actions: {
    async fetchCategory() {
      try {
        this.loading = true
        const response = await service.getCategory()
        this.category = response.data
        return this.category
      } catch (error) {
        console.error('Failed to fetch categories:', error)
      } finally {
        this.loading = false
      }
    },
    async addCategory(params) {
      const response = await service.postCategory(params)
      this.category.push(response.data)
      return this.category
    },
    async updateCategory(id, params) {
      const response = await service.updateCategory(id, params)
      this.deleteCategoryStore(id)

      this.addCategoryStore(response.data)
      await this.fetchCategory()
      return this.category
    },
    async suppressCategory(id) {
      try {
        this.loading = true
        await service.deleteCategory(id)
        this.deleteCategoryStore(id)
        await this.fetchCategory()
        return this.category
      } catch (error) {
        console.error('Failed to delete category:', error)
      } finally {
        this.loading = false
      }
    },
    storeCategoryUpdate(params) {
      this.listupdateCategory = params
    },
    clearCategoryUpdate() {
      this.listupdateCategory = {}
    },
    storeCategorySuppress(params) {
      this.listsuppressCategory = params
    },
    clearCategorySuppress() {
      this.listsuppressCategory = {}
    },
    addCategoryStore(category) {
      this.category.push(category)
    },
    deleteCategoryStore(id) {
      this.category = this.category.filter((categ) => categ.id !== id)
    },
  },
  persist: true,
})
