import { defineStore } from "pinia"
import { ref, computed } from "vue"
import axiosClient from "@/axios"
import { useActiveSectorStore } from "./activeSector"

interface Sector {
  id: number
  name: string
}

interface Employee {
  id: number
  name: string
  email: string
  url_photo?: string
  sectors?: Sector[]
}

interface CreateEmployeeData {
  name: string
  email: string
  url_photo?: string
  sector_ids?: number[]
}

export const useEmployeesStore = defineStore("employees", () => {
  const employees = ref<Employee[]>([])
  const availableSectors = ref<Sector[]>([])
  const loading = ref(false)

  const activeSectorStore = useActiveSectorStore()

  // Computed para funcionários filtrados por setor ativo
  const filteredEmployees = computed(() => {
    if (activeSectorStore.isAllSectorsSelected) {
      return employees.value
    }

    return employees.value.filter((employee) =>
      employee.sectors?.some((sector) => sector.id === activeSectorStore.activeSectorId),
    )
  })

  const fetchEmployees = async () => {
    try {
      loading.value = true
      const response = await axiosClient.get("/api/employees")
      employees.value = response.data
      return { success: true }
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || "Erro ao carregar funcionários",
      }
    } finally {
      loading.value = false
    }
  }

  const fetchAvailableSectors = async () => {
    try {
      const response = await axiosClient.get("/api/employees/available-sectors")
      availableSectors.value = response.data
      return { success: true }
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || "Erro ao carregar setores",
      }
    }
  }

  const createEmployee = async (data: CreateEmployeeData) => {
    try {
      loading.value = true
      const response = await axiosClient.post("/api/employees", data)

      await fetchEmployees()

      return {
        success: true,
        message: response.data.message,
        employee: response.data.employee,
        temporary_password: response.data.temporary_password,
      }
    } catch (error: any) {
      return {
        success: false,
        errors: error.response?.data?.errors || {},
        message: error.response?.data?.message || "Erro ao criar funcionário",
      }
    } finally {
      loading.value = false
    }
  }

  const updateEmployee = async (id: number, data: CreateEmployeeData) => {
    try {
      loading.value = true
      const response = await axiosClient.put(`/api/employees/${id}`, data)

      await fetchEmployees()

      return {
        success: true,
        message: response.data.message,
        employee: response.data.employee,
      }
    } catch (error: any) {
      return {
        success: false,
        errors: error.response?.data?.errors || {},
        message: error.response?.data?.message || "Erro ao atualizar funcionário",
      }
    } finally {
      loading.value = false
    }
  }

  const deleteEmployee = async (id: number) => {
    try {
      loading.value = true
      const response = await axiosClient.delete(`/api/employees/${id}`)

      await fetchEmployees()

      return {
        success: true,
        message: response.data.message,
      }
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || "Erro ao excluir funcionário",
      }
    } finally {
      loading.value = false
    }
  }

  return {
    employees,
    filteredEmployees, // Nova computed property
    availableSectors,
    loading,
    fetchEmployees,
    fetchAvailableSectors,
    createEmployee,
    updateEmployee,
    deleteEmployee,
  }
})
