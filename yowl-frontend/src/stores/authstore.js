import {defineStore} from 'pinia'
import YowlService from '@/services/service'
import router from '@/router/index.js'
import axios from '../services/instance.js'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: null,
    profile: {},
    complaints: [],
    listsuppressPlaint: {},
    listupdatePlaint: {},
    loading: false,
  }),

  getters: {
    isAuthenticated: (state) => state.token !== null,
    isAdmin: (state) => state.token !== null && state.user?.role === 'admin',
    isModerator: (state) => state.token !== null && state.user?.role === 'moderator',
    isAdminOrModerator: (state) => state.token !== null && (state.user?.role === 'admin' || state.user?.role === 'moderator'),
    userRole: (state) => state.user?.role || null,
  },

  actions: {
    setAuthData(userData, authToken) {
      this.user = userData
      this.token = authToken
      axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`
    },
    clearAuthData() {
      this.user = null
      this.token = null
      delete axios.defaults.headers.common['Authorization']
    },
    async login(credentials) {
      const data = await YowlService.login(credentials)
      console.log('user from store ', data.user)
      this.setAuthData(data.user, data.access_token)
      await this.getProfile()
    },
    async signup(params) {
      return await YowlService.signup(params)
    },
    async sendContact(params) {
      return await YowlService.sendContact(params)
    },
    async getAllContact(params) {
      const response = await YowlService.getAllContact(params)
      this.complaints = response.data
      return this.complaints
    },
    async suppressContact(id) {
      await YowlService.suppressContact(id)
      this.deletePlaintStore(id)
      await YowlService.getAllContact()
    },
    clearPlaintSuppress() {
      this.listsuppressPlaint = {}
    },
    storePlaintSuppress(params) {
      this.listsuppressPlaint = params
    },
    clearPlaintUpdate() {
      this.listupdatePlaint = {}
    },
    storePlaintUpdate(params) {
      this.listupdatePlaint = params
    },
    deletePlaintStore(id) {
      this.complaints = this.complaints.filter((plaint) => plaint.id !== id)
    },
    async getProfile() {
      try {
        this.loading = true
        const response = await YowlService.getProfile()
        this.profile = response.data
      } catch (error) {
        console.error('Failed to get profile:', error)
      } finally {
        this.loading = false
      }
    },
    async updateProfile(params) {
      await YowlService.updateProfile(params)
      await this.getProfile()
      console.log('Profile after update from the store : ', this.profile)
    },
    async deleteProfile(params) {
      await YowlService.deleteProfile(params)
    },
    async logout() {
      if (this.isAuthenticated) {
        await YowlService.logout()
      }
      this.clearAuthData()
      router.push('/login')
    },
    async updateContact(contactId, data) {
      try {
        this.loading = true
        const response = await YowlService.updateContact(contactId, data)
        await this.getAllContact()

        return response.data
      } catch (error) {
        console.error('Error updating contact:', error)
        throw error
      } finally {
        this.loading = false
      }
    }
  },
  persist: true,
})
