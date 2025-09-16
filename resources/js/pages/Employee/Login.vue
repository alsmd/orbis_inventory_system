<template>
  <div class="min-h-screen flex items-center justify-center bg-background py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Logo/Brand -->
      <div class="text-center">
        <div class="orbis-logo inline-flex items-center justify-center w-16 h-16 rounded-xl text-white text-2xl font-bold mb-4">
          O
        </div>
        <h2 class="text-3xl font-bold text-foreground">
          Login do Funcionário
        </h2>
        <p class="mt-2 text-sm text-muted-foreground">
          Entre com suas credenciais para acessar o sistema
        </p>
      </div>
      
      <div class="orbis-card p-8">
        <form class="space-y-6" @submit.prevent="submit">
          <div class="space-y-4">
            <div>
              <label for="email" class="block text-sm font-medium text-foreground mb-2">
                Email
              </label>
              <input
                id="email"
                v-model="form.email"
                name="email"
                type="email"
                autocomplete="email"
                required
                class="orbis-input w-full"
                placeholder="Digite seu email"
              />
            </div>
            
            <div>
              <label for="password" class="block text-sm font-medium text-foreground mb-2">
                Senha
              </label>
              <input
                id="password"
                v-model="form.password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                class="orbis-input w-full"
                placeholder="Digite sua senha"
              />
            </div>
          </div>

          <div v-if="errors.email" class="text-destructive text-sm">
            {{ errors.email }}
          </div>

          <div v-if="errors.password" class="text-destructive text-sm">
            {{ errors.password }}
          </div>

          <div v-if="errorMessage" class="text-destructive text-sm text-center">
            {{ errorMessage }}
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
            Entrar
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
  email: '',
  password: ''
})

const errors = ref<Record<string, string>>({})
const errorMessage = ref('')
const loading = ref(false)

const submit = async () => {
  try {
    loading.value = true
    errors.value = {}
    errorMessage.value = ''

    await axiosClient.get('/sanctum/csrf-cookie')
    const response = await axiosClient.post('/funcionario/login', form)

    if (response.data.redirect) {
      window.location.href = response.data.redirect
    } else {
      window.location.href = '/funcionario/dashboard'
    }

  } catch (error: any) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {}
    } else {
      errorMessage.value = error.response?.data?.message || 'Erro no login. Tente novamente.'
    }
  } finally {
    loading.value = false
  }
}
</script>
