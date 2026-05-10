import { expect, describe, it, beforeEach } from 'vitest'
import { createPinia } from 'pinia'

import { useCommentStore } from '@/stores/commentstore'

const commentsStore = useCommentStore(createPinia())
describe('fetchComments', () => {
  it('returns all the comments', async () => {
    const successResponse = commentsStore.commentsReported
    return expect(successResponse).toEqual([])
  })
})
