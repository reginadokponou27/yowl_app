import { ref } from 'vue';

const isVisible = ref(false);
const imageUrl = ref('');

export function useImageModal() {

  const openModal = (url) => {
    imageUrl.value = url;
    isVisible.value = true;
  };

  const closeModal = () => {
    isVisible.value = false;
    imageUrl.value = '';
  };

  return { isVisible, imageUrl, openModal, closeModal };
}
