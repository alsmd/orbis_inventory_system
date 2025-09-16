import { defineStore } from "pinia"
import { ref, computed } from "vue"
import axiosClient from "@/axios"

interface Employee {
  id: number
  name: string
  email: string
  url_photo?: string
  sectors?: Array<{
    id: number
    name: string
  }>
}

interface LoginCredentials {
  email: string
  password: string
}

interface ChangePasswordData {
  current_password: string
  new_password: string
  new_password_confirmation: string
}

export const useAuthStore = defineStore(
  "auth",
  () => {
    const employee = ref<Employee | null>(null)
    const token = ref<string | null>(localStorage.getItem("employee_token"))
    const mustChangePassword = ref(false)
    const emailVerified = ref(false)
    const loading = ref(false)

    const isAuthenticated = computed(() => !!token.value && !!employee.value)

    const setAuthData = (data: {
      employee: Employee
      token: string
      must_change_password?: boolean
      email_verified?: boolean
    }) => {
      employee.value = data.employee
      token.value = data.token
      mustChangePassword.value = data.must_change_password || false
      emailVerified.value = data.email_verified || false

      localStorage.setItem("employee_token", data.token)
      axiosClient.defaults.headers.common["Authorization"] = `Bearer ${data.token}`
    }

    const clearAuthData = () => {
      employee.value = null
      token.value = null
      mustChangePassword.value = false
      emailVerified.value = false

      localStorage.removeItem("employee_token")
      delete axiosClient.defaults.headers.common["Authorization"]
    }

    const login = async (credentials: LoginCredentials) => {
      try {
        loading.value = true
        const response = await axiosClient.post("/api/auth/funcionario/login", credentials)

        setAuthData(response.data)

        return {
          success: true,
          data: response.data,
        }
      } catch (error: any) {
        return {
          success: false,
          errors: error.response?.data?.errors || {},
          message: error.response?.data?.message || "Erro no login",
        }
      } finally {
        loading.value = false
      }
    }

    const logout = async () => {
      try {
        if (token.value) {
          await axiosClient.post("/api/auth/funcionario/logout")
        }
      } catch (error) {
        console.error("Erro no logout:", error)
      } finally {
        clearAuthData()
      }
    }

    const changePassword = async (data: ChangePasswordData) => {
      try {
        loading.value = true
        const response = await axiosClient.post("/api/auth/funcionario/change-password", data)

        mustChangePassword.value = false

        return {
          success: true,
          message: response.data.message,
        }
      } catch (error: any) {
        return {
          success: false,
          errors: error.response?.data?.errors || {},
          message: error.response?.data?.message || "Erro ao alterar senha",
        }
      } finally {
        loading.value = false
      }
    }

    const verifyEmail = async () => {
      try {
        loading.value = true
        const response = await axiosClient.post("/api/auth/funcionario/verify-email")

        emailVerified.value = true

        return {
          success: true,
          message: response.data.message,
        }
      } catch (error: any) {
        return {
          success: false,
          message: error.response?.data?.message || "Erro ao verificar email",
        }
      } finally {
        loading.value = false
      }
    }

    const fetchUser = async () => {
      try {
        if (!token.value) return false

        const response = await axiosClient.get("/api/auth/funcionario/me")

        employee.value = response.data.employee
        mustChangePassword.value = response.data.must_change_password
        emailVerified.value = response.data.email_verified

        return true
      } catch (error) {
        clearAuthData()
        return false
      }
    }

    const initializeAuth = async () => {
      if (token.value) {
        axiosClient.defaults.headers.common["Authorization"] = `Bearer ${token.value}`
        await fetchUser()
      }
    }

    return {
      employee,
      token,
      mustChangePassword,
      emailVerified,
      loading,
      isAuthenticated,
      login,
      logout,
      changePassword,
      verifyEmail,
      fetchUser,
      initializeAuth,
    }
  },
  {
    persist: {
      paths: ["token"],
    },
  },
)
