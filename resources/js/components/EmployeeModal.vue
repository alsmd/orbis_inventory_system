<template>
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="orbis-card w-full max-w-md max-h-[90vh] overflow-y-auto">
      <div class="p-6">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold text-foreground">
            {{ isEditing ? 'Editar Funcionário' : 'Novo Funcionário' }}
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
              Nome Completo *
            </label>
            <input
              v-model="form.name"
              type="text"
              required
              class="orbis-input w-full"
              placeholder="Digite o nome completo"
            />
            <p v-if="errors.name" class="text-sm text-destructive mt-1">
              {{ errors.name[0] }}
            </p>
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-foreground mb-2">
              E-mail *
            </label>
            <input
              v-model="form.email"
              type="email"
              required
              class="orbis-input w-full"
              placeholder="Digite o e-mail"
            />
            <p v-if="errors.email" class="text-sm text-destructive mt-1">
              {{ errors.email[0] }}
            </p>
          </div>

          <!-- Aviso sobre senha temporária -->
          <div v-if="!isEditing" class="bg-brand-primary/10 border border-brand-primary/20 rounded-lg p-3">
            <div class="flex items-start gap-3">
              <svg class="h-5 w-5 text-brand-primary mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
              </svg>
              <p class="text-sm text-brand-primary">
                Uma senha temporária será gerada automaticamente para o funcionário.
              </p>
            </div>
          </div>

          <!-- Foto -->
          <div>
            <label class="block text-sm font-medium text-foreground mb-2">
              URL da Foto (opcional)
            </label>
            <input
              v-model="form.url_photo"
              type="url"
              class="orbis-input w-full"
              placeholder="https://exemplo.com/foto.jpg"
            />
            <p v-if="errors.url_photo" class="text-sm text-destructive mt-1">
              {{ errors.url_photo[0] }}
            </p>
          </div>

          <!-- Setores -->
          <div>
            <label class="block text-sm font-medium text-foreground mb-2">
              Setores
            </label>
            <div class="space-y-2 max-h-48 overflow-y-auto border border-border rounded-lg p-3 bg-muted/20">
              <div
                v-for="sector in sectors"
                :key="sector.id"
                class="flex items-center gap-3 p-2 rounded-lg hover:bg-accent/50 transition-colors"
              >
                <input
                  :id="`sector-${sector.id}`"
                  v-model="form.sector_ids"
                  :value="sector.id"
                  type="checkbox"
                  class="w-4 h-4 text-brand-primary border-border rounded focus:ring-brand-primary"
                />
                <label
                  :for="`sector-${sector.id}`"
                  class="flex-1 text-sm text-foreground cursor-pointer font-medium"
                >
                  {{ sector.name }}
                </label>
              </div>
              <div v-if="sectors.length === 0" class="text-sm text-muted-foreground text-center py-4">
                Nenhum setor disponível
              </div>
            </div>
            <p v-if="errors.sector_ids" class="text-sm text-destructive mt-1">
              {{ errors.sector_ids[0] }}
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
import { useEmployeesStore } from '@/stores/employees'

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

interface Props {
  employee?: Employee | null
  sectors: Sector[]
}

const props = defineProps<Props>()
const emit = defineEmits<{
  close: []
  saved: [result?: any]
}>()

const employeesStore = useEmployeesStore()

const form = ref({
  name: '',
  email: '',
  url_photo: '',
  sector_ids: [] as number[]
})

const errors = ref<Record<string, string[]>>({})
const loading = ref(false)

const isEditing = computed(() => !!props.employee)

const handleSubmit = async () => {
  try {
    loading.value = true
    errors.value = {}

    let result
    if (isEditing.value) {
      result = await employeesStore.updateEmployee(props.employee!.id, form.value)
    } else {
      result = await employeesStore.createEmployee(form.value)
    }

    if (result.success) {
      emit('saved', result)
    } else {
      errors.value = result.errors
    }
  } catch (error) {
    console.error('Erro ao salvar funcionário:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (props.employee) {
    form.value.name = props.employee.name
    form.value.email = props.employee.email
    form.value.url_photo = props.employee.url_photo || ''
    form.value.sector_ids = props.employee.sectors?.map(s => s.id) || []
  }
})
</script>
