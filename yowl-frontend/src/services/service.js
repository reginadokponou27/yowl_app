import instance from './instance'

class YowlService {
  /**AUTHENTIFICATION */
  async signup(params) {
    return await instance.post('/signup', params)
  }
  async login(params) {
    const response = await instance.post('/login', params)
    return response.data
  }
  async forgotpassword(params) {
    return await instance.post('/forgot-password', params)
  }
  async resetpassword(params) {
    return await instance.post('/reset-password', params)
  }
  async logout() {
    return await instance.post('/logout')
  }

  /**CATEGORY */
  async getCategory() {
    return await instance.get('/categories')
  }
  async postCategory(params) {
    return await instance.post('/categories', params)
  }
  async updateCategory(id, params) {
    return await instance.put(`/categories/${id}`, params)
  }
  async deleteCategory(id) {
    return await instance.delete(`/categories/${id}`)
  }

  /**PROFILE */
  async getProfile() {
    return await instance.get('/profile')
  }
  async updateProfile(params) {
    return await instance.put('/profile', params)
  }
  async deleteProfile(params) {
    return await instance.delete('/profile', { data: params })
  }

  async getAllCommentsUser(userid) {
    return await instance.get(`/users/comments/${userid}`)
  }

  /** COMMENTS */
  async getComments(filters = {}) {
    return await instance.get('/comments', {
      params: filters,
    })
  }

  async getCommentById(commentId) {
    return await instance.get(`/comments/${commentId}`)
  }

  async createComment(commentData) {
    return await instance.post('/comments', commentData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
  }

  async reportComment(commentId, reason) {
    return await instance.post(`/comments/${commentId}/report`, { reason })
  }

  async deleteComment(commentId) {
    return await instance.delete(`/comments/${commentId}`)
  }

  /**CONTACT */
  async sendContact(params) {
    return await instance.post('/contact', params)
  }
  async getAllContact(params) {
    return await instance.get('/contact', params)
  }

  async suppressContact(id) {
    return await instance.delete(`/contact/${id}`)
  }

  async updateComment(commentId, commentData) {
    return await instance.post(`/comments/${commentId}?_method=PUT`, commentData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
  }

  /** DASHBOARD KPIS  */
  async dashboardkpis() {
    return await instance.get('/dashboard/kpis')
  }

  //--- Votes ---
  async upvoteComment(commentId) {
    return await instance.post(`/comments/${commentId}/upvote`)
  }

  async downvoteComment(commentId) {
    return await instance.post(`/comments/${commentId}/downvote`)
  }

  async getVotes() {
    return await instance.get(`/user/stats`)
  }
  /** ADMIN USERS MANAGEMENT */
  async getAllUsersNotSuspended() {
    return await instance.get('/users-not-suspended')
  }
  async getAllUsersSuspended() {
    return await instance.get('/users-suspended')
  }

  async suspendUser(userId) {
    return await instance.post(`/users/${userId}/suspend`)
  }

  async changeUserRole(userId, role) {
    return await instance.post(`/change-role/${userId}`, { role })
  }

  async updateContact(contactId, data) {
    return await instance.put(`/contact/${contactId}`, data)
  }
  async updateRoleUser(userid) {
    return await instance.post(`/change-role/${userid}`)
  }

  /** ADMIN COMMENTS MANAGEMENT */
  async rehabilitateComment(commentId) {
    return await instance.post(`/admin/comments/${commentId}/rehabilitate`)
  }

  async hideComment(commentId) {
    return await instance.post(`/comments/${commentId}/hide`)
  }

  async getAdminUnreportedComments() {
    return await instance.get('/admin/comments/unreported')
  }

  async getAdminReportedComments() {
    return await instance.get('/admin/comments/reported')
  }
}
export default new YowlService()
