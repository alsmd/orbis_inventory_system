<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-foreground">Setores</h1>
        <p class="text-muted-foreground">Gerencie os setores da sua empresa</p>
      </div>
      <button
        @click="openCreateModal"
        class="orbis-button-primary flex items-center gap-2"
      >
        <Plus class="w-4 h-4" />
        Novo Setor
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center py-8">
      <Loader2 class="w-6 h-6 animate-spin text-primary" />
    </div>

    <!-- Sectors Grid -->
    <div v-else class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="sector in sectors"
        :key="sector.id"
        class="orbis-card p-6 hover:shadow-md transition-shadow"
      >
        <div class="flex items-start justify-between mb-4">
          <div>
            <h3 class="font-semibold text-lg text-foreground">{{ sector.name }}</h3>
            <p class="text-sm text-muted-foreground">
              {{ sector.employees?.length || 0 }} funcionário(s)
            </p>
          </div>
          <div class="flex gap-2">
            <button
              @click="editSector(sector)"
              class="p-2 text-muted-foreground hover:text-primary transition-colors"
            >
              <Edit class="w-4 h-4" />
            </button>
            <button
              @click="deleteSector(sector)"
              class="p-2 text-muted-foreground hover:text-destructive transition-colors"
            >
              <Trash2 class="w-4 h-4" />
            </button>
          </div>
        </div>

        <!-- Employees List -->
        <div v-if="sector.employees?.length" class="space-y-2">
          <h4 class="text-sm font-medium text-foreground">Funcionários:</h4>
          <div class="space-y-1">
            <div
              v-for="employee in sector.employees"
              :key="employee.id"
              class="flex items-center gap-2 text-sm text-muted-foreground"
            >
              <User class="w-3 h-3" />
              {{ employee.name }}
            </div>
          </div>
        </div>
        <div v-else class="text-sm text-muted-foreground">
          Nenhum funcionário associado
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="!loading && sectors.length === 0" class="text-center py-12">
      <Building class="w-12 h-12 text-muted-foreground mx-auto mb-4" />
      <h3 class="text-lg font-medium text-foreground mb-2">Nenhum setor encontrado</h3>
      <p class="text-muted-foreground mb-4">Comece criando seu primeiro setor</p>
      <button @click="openCreateModal" class="orbis-button-primary">
        Criar Setor
      </button>
    </div>

    <!-- Modal -->
    <SectorModal
      v-if="showModal"
      :sector="selectedSector"
      :employees="availableEmployees"
      @close="closeModal"
      @saved="handleSectorSaved"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Plus, Edit, Trash2, User, Building, Loader2 } from 'lucide-vue-next'
import axiosClient from '@/axios'
import SectorModal from '@/components/SectorModal.vue'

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

const sectors = ref<Sector[]>([])
const availableEmployees = ref<Employee[]>([])
const loading = ref(true)
const showModal = ref(false)
const selectedSector = ref<Sector | null>(null)

const loadSectors = async () => {
  try {
    loading.value = true
    const response = await axiosClient.get('/api/sectors')
    sectors.value = response.data
  } catch (error) {
    console.error('Erro ao carregar setores:', error)
  } finally {
    loading.value = false
  }
}

const loadAvailableEmployees = async () => {
  try {
    const response = await axiosClient.get('/api/sectors/available-employees')
    availableEmployees.value = response.data
  } catch (error) {
    console.error('Erro ao carregar funcionários:', error)
  }
}

const openCreateModal = () => {
  selectedSector.value = null
  showModal.value = true
}

const editSector = (sector: Sector) => {
  selectedSector.value = sector
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  selectedSector.value = null
}

const handleSectorSaved = () => {
  closeModal()
  loadSectors()
}

const deleteSector = async (sector: Sector) => {
  if (!confirm(`Tem certeza que deseja excluir o setor "${sector.name}"?`)) {
    return
  }

  try {
    await axiosClient.delete(`/api/sectors/${sector.id}`)
    await loadSectors()
  } catch (error) {
    console.error('Erro ao excluir setor:', error)
    alert('Erro ao excluir setor')
  }
}

onMounted(() => {
  loadSectors()
  loadAvailableEmployees()
})
</script>
