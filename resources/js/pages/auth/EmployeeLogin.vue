<template>
  <div class="min-h-screen flex items-center justify-center bg-background p-4">
    <div class="orbis-card w-full max-w-md p-8">
      <div class="text-center mb-8">
        <div class="orbis-logo w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center">
          <Building class="w-8 h-8 text-white" />
        </div>
        <h1 class="text-2xl font-bold text-foreground">Login Funcionário</h1>
        <p class="text-muted-foreground">Acesse sua conta para continuar</p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-4">
        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-foreground mb-2">
            E-mail
          </label>
          <input
            v-model="form.email"
            type="email"
            required
            class="orbis-input w-full"
            placeholder="Digite seu e-mail"
          />
          <p v-if="errors.email" class="text-sm text-destructive mt-1">
            {{ errors.email[0] }}
          </p>
        </div>

        <!-- Senha -->
        <div>
          <label class="block text-sm font-medium text-foreground mb-2">
            Senha
          </label>
          <input
            v-model="form.password"
            type="password"
            required
            class="orbis-input w-full"
            placeholder="Digite sua senha"
          />
          <p v-if="errors.password" class="text-sm text-destructive mt-1">
            {{ errors.password[0] }}
          </p>
        </div>

        <!-- Submit -->
        <button
          type="submit"
          :disabled="loading"
          class="orbis-button-primary w-full flex items-center justify-center gap-2"
        >
          <Loader2 v-if="loading" class="w-4 h-4 animate-spin" />
          Entrar
        </button>
      </form>

      <div class="mt-6 text-center">
        <p class="text-sm text-muted-foreground">
          Problemas para acessar? Entre em contato com o administrador.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Building, Loader2 } from 'lucide-vue-next'
import axiosClient from '@/axios'

const form = ref({
  email: '',
  password: ''
})

const errors = ref<Record<string, string[]>>({})
const loading = ref(false)

const handleLogin = async () => {
  try {
    loading.value = true
    errors.value = {}

    const response = await axiosClient.post('/api/funcionario/login', form.value)
    
    // Salvar token no localStorage
    localStorage.setItem('employee_token', response.data.token)
    
    // Redirecionar para dashboard do funcionário
    window.location.href = '/funcionario/dashboard'
    
  } catch (error: any) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {}
    } else {
      console.error('Erro no login:', error)
      alert('Erro ao fazer login')
    }
  } finally {
    loading.value = false
  }
}
</script>
