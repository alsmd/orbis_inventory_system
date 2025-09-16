<template>
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="orbis-card w-full max-w-md max-h-[90vh] overflow-y-auto">
      <div class="p-6">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold text-foreground">
            {{ isEditing ? 'Editar Setor' : 'Novo Setor' }}
          </h2>
          <button
            @click="$emit('close')"
            class="p-2 text-muted-foreground hover:text-foreground transition-colors rounded-lg hover:bg-accent"
          >
            <X class="w-5 h-5" />
          </button>
        </div>

        <form @submit.prevent="handleSubmit" class="space-y-4">
          <!-- Nome -->
          <div>
            <label class="block text-sm font-medium text-foreground mb-2">
              Nome do Setor *
            </label>
            <input
              v-model="form.name"
              type="text"
              required
              class="orbis-input w-full"
              placeholder="Digite o nome do setor"
            />
            <p v-if="errors.name" class="text-sm text-destructive mt-1">
              {{ errors.name[0] }}
            </p>
          </div>

          <!-- Funcionários -->
          <div>
            <label class="block text-sm font-medium text-foreground mb-2">
              Funcionários
            </label>
            <div class="space-y-2 max-h-48 overflow-y-auto border border-border rounded-lg p-3 bg-muted/20">
              <div
                v-for="employee in employees"
                :key="employee.id"
                class="flex items-center gap-3 p-2 rounded-lg hover:bg-accent/50 transition-colors"
              >
                <input
                  :id="`employee-${employee.id}`"
                  v-model="form.employee_ids"
                  :value="employee.id"
                  type="checkbox"
                  class="w-4 h-4 text-brand-primary border-border rounded focus:ring-brand-primary"
                />
                <label
                  :for="`employee-${employee.id}`"
                  class="flex-1 text-sm text-foreground cursor-pointer"
                >
                  <div class="font-medium">{{ employee.name }}</div>
                  <div class="text-muted-foreground text-xs">{{ employee.email }}</div>
                </label>
              </div>
              <div v-if="employees.length === 0" class="text-sm text-muted-foreground text-center py-4">
                Nenhum funcionário disponível
              </div>
            </div>
            <p v-if="errors.employee_ids" class="text-sm text-destructive mt-1">
              {{ errors.employee_ids[0] }}
            </p>
          </div>

          <!-- Actions -->
          <div class="flex gap-3 pt-4">
            <button
              type="button"
              @click="$emit('close')"
              class="flex-1 px-4 py-2 border border-border rounded-lg text-foreground hover:bg-accent transition-colors"
            >
              Cancelar
            </button>
            <button
              type="submit"
              :disabled="loading"
              class="orbis-button-primary flex-1 flex items-center justify-center gap-2"
            >
              <Loader2 v-if="loading" class="w-4 h-4 animate-spin" />
              {{ isEditing ? 'Atualizar' : 'Criar' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { X, Loader2 } from 'lucide-vue-next'
import { useSectorsStore } from '@/stores/sectors'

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

interface Props {
  sector?: Sector | null
  employees: Employee[]
}

const props = defineProps<Props>()
const emit = defineEmits<{
  close: []
  saved: []
}>()

const sectorsStore = useSectorsStore()

const form = ref({
  name: '',
  employee_ids: [] as number[]
})

const errors = ref<Record<string, string[]>>({})
const loading = ref(false)

const isEditing = computed(() => !!props.sector)

const handleSubmit = async () => {
  try {
    loading.value = true
    errors.value = {}

    let result
    if (isEditing.value) {
      result = await sectorsStore.updateSector(props.sector!.id, form.value)
    } else {
      result = await sectorsStore.createSector(form.value)
    }

    if (result.success) {
      emit('saved')
    } else {
      errors.value = result.errors
    }
  } catch (error) {
    console.error('Erro ao salvar setor:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (props.sector) {
    form.value.name = props.sector.name
    form.value.employee_ids = props.sector.employees?.map(e => e.id) || []
  }
})
</script>
