<template>
  <div class="min-h-screen flex items-center justify-center bg-background py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Header -->
      <div class="text-center">
        <div class="orbis-logo inline-flex items-center justify-center w-16 h-16 rounded-xl text-white text-2xl font-bold mb-4">
          O
        </div>
        <h2 class="text-3xl font-bold text-foreground">
          Alterar Senha
        </h2>
        <p class="mt-2 text-sm text-muted-foreground">
          Por segurança, você deve alterar sua senha no primeiro acesso
        </p>
      </div>
      
      <div class="orbis-card p-8">
        <form class="space-y-6" @submit.prevent="submit">
          <div class="space-y-4">
            <div>
              <label for="current_password" class="block text-sm font-medium text-foreground mb-2">
                Senha Atual
              </label>
              <input
                id="current_password"
                v-model="form.current_password"
                name="current_password"
                type="password"
                required
                class="orbis-input w-full"
                placeholder="Digite sua senha atual"
              />
              <p v-if="errors.current_password" class="text-destructive text-sm mt-1">
                {{ errors.current_password }}
              </p>
            </div>
            
            <div>
              <label for="password" class="block text-sm font-medium text-foreground mb-2">
                Nova Senha
              </label>
              <input
                id="password"
                v-model="form.password"
                name="password"
                type="password"
                required
                class="orbis-input w-full"
                placeholder="Digite sua nova senha"
              />
              <p v-if="errors.password" class="text-destructive text-sm mt-1">
                {{ errors.password }}
              </p>
            </div>
            
            <div>
              <label for="password_confirmation" class="block text-sm font-medium text-foreground mb-2">
                Confirmar Nova Senha
              </label>
              <input
                id="password_confirmation"
                v-model="form.password_confirmation"
                name="password_confirmation"
                type="password"
                required
                class="orbis-input w-full"
                placeholder="Confirme sua nova senha"
              />
            </div>
          </div>

          <div v-if="errorMessage" class="text-destructive text-sm text-center">
            {{ errorMessage }}
          </div>

          <div v-if="successMessage" class="text-brand-secondary text-sm text-center font-medium">
            {{ successMessage }}
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="orbis-button-primary w-full flex items-center justify-center gap-2 py-3"
          >
            <svg v-if="loading" class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Alterar Senha
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import axiosClient from '@/axios'

const form = reactive({
  current_password: '',
  password: '',
  password_confirmation: ''
})

const errors = ref<Record<string, string>>({})
const errorMessage = ref('')
const successMessage = ref('')
const loading = ref(false)

const submit = async () => {
  try {
    loading.value = true
    errors.value = {}
    errorMessage.value = ''
    successMessage.value = ''

    await axiosClient.get('/sanctum/csrf-cookie')
    const response = await axiosClient.post('/funcionario/change-password', form)

    successMessage.value = 'Senha alterada com sucesso!'

    setTimeout(() => {
      if (response.data.redirect) {
        window.location.href = response.data.redirect
      } else {
        window.location.href = '/funcionario/dashboard'
      }
    }, 2000)

  } catch (error: any) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {}
    } else {
      errorMessage.value = error.response?.data?.message || 'Erro ao alterar senha. Tente novamente.'
    }
  } finally {
    loading.value = false
  }
}
</script>
