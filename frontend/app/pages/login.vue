<script setup lang="ts">
import { ref } from 'vue'
import { useAuthStore } from '~/stores/auth'

definePageMeta({
  middleware: 'guest'
})

const auth = useAuthStore()
const mode = ref<'login' | 'register'>('login')

const name = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')

const submit = async () => {
  let success = false
  if (mode.value === 'login') {
    success = await auth.login(email.value, password.value)
  } else {
    success = await auth.register(name.value, email.value, password.value, password_confirmation.value)
  }

  if (success) {
    navigateTo('/dashboard')
  }
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-[var(--background)] px-4">
    <div class="orbis-card w-full max-w-md p-8">
      <!-- Logo -->
      <div class="flex justify-center mb-6">
        <div class="orbis-logo w-16 h-16 rounded-full flex items-center justify-center text-white text-2xl font-bold">
          O
        </div>
      </div>

      <!-- Título -->
      <h1 class="text-2xl font-semibold text-center mb-6 text-brand-primary">
        {{ mode === 'login' ? 'Entrar' : 'Criar conta' }}
      </h1>

      <!-- Erros -->
      <p v-if="auth.error" class="text-red-500 text-sm mb-4 text-center">{{ auth.error }}</p>

      <!-- Form -->
      <form @submit.prevent="submit" class="space-y-4">
        <input
          v-if="mode === 'register'"
          v-model="name"
          type="text"
          placeholder="Seu nome"
          class="orbis-input w-full"
          required
        />

        <input
          v-model="email"
          type="email"
          placeholder="Seu email"
          class="orbis-input w-full"
          required
        />

        <input
          v-model="password"
          type="password"
          placeholder="Sua senha"
          class="orbis-input w-full"
          required
        />

        <input
          v-if="mode === 'register'"
          v-model="password_confirmation"
          type="password"
          placeholder="Confirme sua senha"
          class="orbis-input w-full"
          required
        />

        <button
          type="submit"
          class="orbis-button-primary w-full flex justify-center items-center"
          :disabled="auth.loading"
        >
          <span v-if="!auth.loading">{{ mode === 'login' ? 'Entrar' : 'Registrar' }}</span>
          <span v-else class="animate-pulse">Carregando...</span>
        </button>
      </form>

      <!-- Alternar -->
      <p class="text-center mt-4 text-sm text-[var(--muted-foreground)]">
        {{ mode === 'login' ? 'Não tem conta?' : 'Já possui conta?' }}
        <button
          type="button"
          class="text-brand-primary ml-1"
          @click="mode = mode === 'login' ? 'register' : 'login'"
        >
          {{ mode === 'login' ? 'Cadastre-se' : 'Entrar' }}
        </button>
      </p>
    </div>
  </div>
</template>
