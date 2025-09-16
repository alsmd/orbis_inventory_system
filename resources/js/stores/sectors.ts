import { defineStore } from "pinia"
import { ref } from "vue"
import axiosClient from "@/axios"

interface Employee {
  id: number
  name: string
  email: string
}

interface Sector {
  id: number
  name: string
  employees?: Employee[]
}

interface CreateSectorData {
  name: string
  employee_ids?: number[]
}

export const useSectorsStore = defineStore("sectors", () => {
  const sectors = ref<Sector[]>([])
  const availableEmployees = ref<Employee[]>([])
  const loading = ref(false)

  const fetchSectors = async () => {
    try {
      loading.value = true
      const response = await axiosClient.get("/api/sectors")
      sectors.value = response.data
      return { success: true }
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || "Erro ao carregar setores",
      }
    } finally {
      loading.value = false
    }
  }

  const fetchAvailableEmployees = async () => {
    try {
      const response = await axiosClient.get("/api/sectors/available-employees")
      availableEmployees.value = response.data
      return { success: true }
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || "Erro ao carregar funcionários",
      }
    }
  }

  const createSector = async (data: CreateSectorData) => {
    try {
      loading.value = true
      const response = await axiosClient.post("/api/sectors", data)

      await fetchSectors()

      return {
        success: true,
        message: response.data.message,
        sector: response.data.sector,
      }
    } catch (error: any) {
      return {
        success: false,
        errors: error.response?.data?.errors || {},
        message: error.response?.data?.message || "Erro ao criar setor",
      }
    } finally {
      loading.value = false
    }
  }

  const updateSector = async (id: number, data: CreateSectorData) => {
    try {
      loading.value = true
      const response = await axiosClient.put(`/api/sectors/${id}`, data)

      await fetchSectors()

      return {
        success: true,
        message: response.data.message,
        sector: response.data.sector,
      }
    } catch (error: any) {
      return {
        success: false,
        errors: error.response?.data?.errors || {},
        message: error.response?.data?.message || "Erro ao atualizar setor",
      }
    } finally {
      loading.value = false
    }
  }

  const deleteSector = async (id: number) => {
    try {
      loading.value = true
      const response = await axiosClient.delete(`/api/sectors/${id}`)

      await fetchSectors()

      return {
        success: true,
        message: response.data.message,
      }
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || "Erro ao excluir setor",
      }
    } finally {
      loading.value = false
    }
  }

  return {
    sectors,
    availableEmployees,
    loading,
    fetchSectors,
    fetchAvailableEmployees,
    createSector,
    updateSector,
    deleteSector,
  }
})
