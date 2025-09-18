import { defineStore } from 'pinia'
import { ref } from 'vue'
import { useFetch } from '#app'

export const useAuthStore = defineStore('auth', () => {
  const token = ref<string | null>(null)
  const user = ref<any>(null)
  const loading = ref(false)
  const error = ref('')

  const login = async (email: string, password: string) => {
    return authenticate('login', { email, password })
  }

  const register = async (name: string, email: string, password: string, password_confirmation: string) => {
    return authenticate('register', { name, email, password, password_confirmation })
  }

  const authenticate = async (mode: 'login' | 'register', body: any) => {
    error.value = ''
    loading.value = true
    try {
      const url = mode === 'login'
        ? 'http://127.0.0.1:8000/api/login'
        : 'http://127.0.0.1:8000/api/register'

      const { data, error: fetchError } = await useFetch(url, {
        method: 'POST',
        body
      })

      if (fetchError.value) throw new Error(fetchError.value.message)
      if (!data.value?.token) throw new Error('Token não recebido.')

      token.value = data.value.token
      return true
    } catch (err: any) {
      error.value = err.message || 'Erro na autenticação.'
      return false
    } finally {
      loading.value = false
    }
  }

  const logout = () => {
    token.value = null
  }

  return { token, user, loading, error, login, register, logout }
}, {
  persist: true  // <- isso ativa a persistência automática da store
})
