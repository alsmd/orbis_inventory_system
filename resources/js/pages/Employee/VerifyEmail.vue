<template>
  <div class="min-h-screen flex items-center justify-center bg-background py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Header -->
      <div class="text-center">
        <div class="orbis-logo inline-flex items-center justify-center w-16 h-16 rounded-xl text-white text-2xl font-bold mb-4">
          O
        </div>
        <h2 class="text-3xl font-bold text-foreground">
          Verificar Email
        </h2>
        <p class="mt-2 text-sm text-muted-foreground">
          Para continuar, você precisa verificar seu endereço de email
        </p>
      </div>
      
      <div class="orbis-card p-8">
        <div class="space-y-6">
          <!-- Info Card -->
          <div class="bg-brand-primary/10 border border-brand-primary/20 rounded-lg p-4">
            <div class="flex items-start gap-3">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-brand-primary mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
              </div>
              <div>
                <h3 class="text-sm font-medium text-brand-primary">
                  Verificação de Email Necessária
                </h3>
                <div class="mt-2 text-sm text-brand-primary/80">
                  <p>
                    Clique no botão abaixo para verificar seu email e continuar usando o sistema.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <div v-if="errorMessage" class="text-destructive text-sm text-center">
            {{ errorMessage }}
          </div>

          <div v-if="successMessage" class="text-brand-secondary text-sm text-center font-medium">
            {{ successMessage }}
          </div>

          <button
            @click="verifyEmail"
            :disabled="loading"
            class="orbis-button-primary w-full flex items-center justify-center gap-2 py-3"
          >
            <svg v-if="loading" class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Verificar Email
          </button>

          <div class="text-center">
            <button
              @click="logout"
              class="text-sm text-muted-foreground hover:text-foreground underline transition-colors"
            >
              Sair
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import axiosClient from '@/axios'

const errorMessage = ref('')
const successMessage = ref('')
const loading = ref(false)

const verifyEmail = async () => {
  try {
    loading.value = true
    errorMessage.value = ''
    successMessage.value = ''

    await axiosClient.get('/sanctum/csrf-cookie')
    const response = await axiosClient.post('/funcionario/verify-email')

    successMessage.value = 'Email verificado com sucesso!'

    setTimeout(() => {
      if (response.data.redirect) {
        window.location.href = response.data.redirect
      } else {
        window.location.href = '/funcionario/dashboard'
      }
    }, 2000)

  } catch (error: any) {
    errorMessage.value = error.response?.data?.message || 'Erro ao verificar email. Tente novamente.'
  } finally {
    loading.value = false
  }
}

const logout = async () => {
  try {
    await axiosClient.get('/sanctum/csrf-cookie')
    await axiosClient.post('/funcionario/logout')
    window.location.href = '/funcionario/login'
  } catch (error) {
    window.location.href = '/funcionario/login'
  }
}
</script>
