import { describe, it, expect } from 'vitest'

import { mount } from '@vue/test-utils'
import ContactSection from '../home/ContactSection.vue'

describe('ContactSection', () => {
  it('should set the contact test correctly', async () => {
    const wrapper = mount(ContactSection)
    await wrapper.vm.$nextTick()

    expect(wrapper.text()).toBe(
      'Stay updatedSubscribe to our newsletter for release updates and tips.Subscribe',
    )
    wrapper.unmount()
  })
})
