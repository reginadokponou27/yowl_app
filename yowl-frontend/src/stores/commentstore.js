import {defineStore} from "pinia";
import {toast} from "vue-sonner";
import YowlService from '@/services/service'
import {ref} from "vue";

export const useCommentStore = defineStore('comments', () => {
    const commentsReported = ref([])
    const commentsUnreported = ref([])
    const commentsUser = ref([])

    async function fetchCommentsReported() {
      const response = await YowlService.getAdminReportedComments();
      commentsReported.value = response?.data;
    }

    async function fetchAllCommentsUser(userid) {
      const response = await YowlService.getAllCommentsUser(userid);
      commentsUser.value = response?.data;
    }

    async function fetchCommentsUnreported() {
      const response = await YowlService.getAdminUnreportedComments();
      commentsUnreported.value = response?.data;
    }

    async function reinstateComment(commentId) {
      try {
        const response = await YowlService.rehabilitateComment(commentId);
        commentsReported.value = commentsReported.value.filter(c => c.id !== commentId);
        commentsUnreported.value.unshift(response.data.comment);
        toast.success('Comment successfully restored.');
        await fetchCommentsReported();
        await fetchCommentsUnreported()

      } catch (error) {
        toast.error('An error occurred during rehabilitation.');
        console.error("Error while reinstate the comment : ", error)
      }
    }

    async function hideComment(commentId) {
      try {
        const response = await YowlService.hideComment(commentId);
        commentsUnreported.value = commentsReported.value.filter(c => c.id !== commentId);
        commentsReported.value.unshift(response.data.comment);

        await fetchCommentsReported();
        await fetchCommentsUnreported()
        toast.success('Comment hidden successfully');
      } catch (error) {
        toast.error('An error occurs');
        console.error("Error while hide the comment : ", error)
      }
    }

    return {
      commentsUser,
      commentsReported,
      commentsUnreported,
      fetchAllCommentsUser,
      fetchCommentsReported,
      fetchCommentsUnreported,
      reinstateComment,
      hideComment
    }
  }, {
    persist: true
  }
)
