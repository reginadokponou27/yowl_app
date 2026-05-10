import axios from 'axios'
import { useAuthStore } from '@/stores/authstore'

const instance = axios.create({
    baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000',
      withCredentials: true,
  responseType: 'json'
});

instance.interceptors.request.use((config) => {
    const authStore = useAuthStore();
    if (authStore.token) {
        config.headers.Authorization = `Bearer ${authStore.token}`;
    }
    config.headers.Accept = "application/json";
    return config
})

// instance.interceptors.response.use(
//   (response) => response,
//   (error) => {
//     if(error.response && error.response.status === 401) {
//       const authStore = useAuthStore();
//       authStore.clearAuthData()
//       window.location.href = '/login'
//     }
//     return Promise.reject(error)
//   }
// )

export default instance
