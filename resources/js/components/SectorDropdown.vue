<template>
  <div class="relative">
    <button
      @click="toggleDropdown"
      :class="[
        'w-full flex items-center justify-between gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200',
        'bg-gradient-to-r from-brand-primary/10 to-brand-brand-secondary/10',
        'focus:outline-none focus:ring-2 focus:ring-brand-primary/50',
        isOpen ? 'ring-2 ring-brand-primary/50' : ''
      ]"
    >
      <div class="flex items-center gap-3 min-w-0">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-primary to-brand-secondary flex items-center justify-center flex-shrink-0">
          <Building2 v-if="!activeSectorStore.isAllSectorsSelected" class="w-4 h-4 text-white" />
          <Layers v-else class="w-4 h-4 text-white" />
        </div>
        <div class="text-left min-w-0">
          <p class="text-xs text-muted-foreground font-medium uppercase tracking-wide">Setor Ativo</p>
          <p class="text-sm font-semibold text-foreground truncate">
            {{ activeSectorStore.activeSector.name }}
          </p>
        </div>
      </div>
      
      <ChevronDown 
        :class="[
          'w-4 h-4 text-muted-foreground transition-transform duration-200 flex-shrink-0',
          isOpen ? 'rotate-180' : ''
        ]" 
      />
    </button>

    <!-- Dropdown -->
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform scale-95 opacity-0"
      enter-to-class="transform scale-100 opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="transform scale-100 opacity-100"
      leave-to-class="transform scale-95 opacity-0"
    >
      <div
        v-if="isOpen"
        class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-gray-900 border border-border shadow-2xl backdrop-blur-xl rounded-xl py-2 z-50 max-h-64 overflow-y-auto"
      >
        <!-- Loading -->
        <div v-if="activeSectorStore.loading" class="px-4 py-3 text-center">
          <Loader2 class="w-4 h-4 animate-spin text-brand-primary mx-auto" />
          <p class="text-xs text-muted-foreground mt-1">Carregando setores...</p>
        </div>

        <!-- Opção "Todos os Setores" -->
        <button
          v-if="!activeSectorStore.loading"
          @click="selectSector(null)"
          :class="[
            'w-full flex items-center gap-3 px-4 py-3 text-sm transition-colors text-left',
            activeSectorStore.isAllSectorsSelected
              ? 'bg-brand-primary/20 text-brand-primary border-r-2 border-brand-primary'
              : 'text-gray-900 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800'
          ]"
        >
          <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center flex-shrink-0">
            <Layers class="w-4 h-4 text-white" />
          </div>
          <div class="flex-1 min-w-0">
            <p class="font-medium">Todos os Setores</p>
            <p class="text-xs text-muted-foreground">Visualizar todos os dados</p>
          </div>
          <Check 
            v-if="activeSectorStore.isAllSectorsSelected" 
            class="w-4 h-4 text-brand-primary flex-shrink-0" 
          />
        </button>

        <!-- Separador -->
        <div v-if="!activeSectorStore.loading && activeSectorStore.sectors.length > 0" class="my-2 border-t border-border/20"></div>

        <!-- Lista de Setores -->
        <div v-if="!activeSectorStore.loading" class="space-y-1">
          <button
            v-for="sector in activeSectorStore.sectors"
            :key="sector.id"
            @click="selectSector(sector.id)"
            :class="[
              'w-full flex items-center gap-3 px-4 py-3 text-sm transition-colors text-left',
              activeSectorStore.activeSectorId === sector.id
                ? 'bg-brand-primary/20 text-brand-primary border-r-2 border-brand-primary'
                : 'text-gray-900 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-800'
            ]"
          >
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-primary to-brand-secondary flex items-center justify-center flex-shrink-0">
              <Building2 class="w-4 h-4 text-white" />
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-medium truncate">{{ sector.name }}</p>
              <p class="text-xs text-muted-foreground">Filtrar por este setor</p>
            </div>
            <Check 
              v-if="activeSectorStore.activeSectorId === sector.id" 
              class="w-4 h-4 text-brand-primary flex-shrink-0" 
            />
          </button>
        </div>

        <!-- Empty State -->
        <div v-if="!activeSectorStore.loading && activeSectorStore.sectors.length === 0" class="px-4 py-6 text-center">
          <Building2 class="w-8 h-8 text-muted-foreground mx-auto mb-2 opacity-50" />
          <p class="text-sm text-muted-foreground">Nenhum setor encontrado</p>
          <p class="text-xs text-muted-foreground mt-1">Crie seu primeiro setor</p>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { Building2, Layers, ChevronDown, Check, Loader2 } from 'lucide-vue-next'
import { useActiveSectorStore } from '@/stores/activeSector'

const activeSectorStore = useActiveSectorStore()
const isOpen = ref(false)

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
}

// Simplificar - apenas atualizar o setor ativo, deixar o Dashboard escutar as mudanças
const selectSector = async (sectorId: number | null) => {
  console.log('SectorDropdown: Selecionando setor:', sectorId, 'Anterior:', activeSectorStore.activeSectorId)
  
  // Fechar dropdown imediatamente
  isOpen.value = false
  
  // Apenas atualizar o setor ativo - o Dashboard vai escutar via watch
  activeSectorStore.setActiveSector(sectorId)
}

const closeDropdown = () => {
  isOpen.value = false
}

// Fechar dropdown ao clicar fora
const handleClickOutside = (event: MouseEvent) => {
  const target = event.target as HTMLElement
  if (!target.closest('.relative')) {
    closeDropdown()
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})

// Initialize the store on component mount
const initializeStore = async () => {
  await activeSectorStore.initialize()
}

initializeStore()
</script>
