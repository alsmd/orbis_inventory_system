<script setup lang="ts">
import { useRoute, useFetch } from '#app'
import { ref, onMounted } from 'vue'

const route = useRoute()
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const queryString = new URLSearchParams(route.query as any).toString()
    console.log(queryString)
    const { data, error: fetchError } = await useFetch(
      `http://localhost:8000/api/auth/google/callback?${queryString}`
    )

    if (fetchError.value) throw new Error(fetchError.value.message)
    console.log(data)
    if (data.value?.token) {
      localStorage.setItem('token', data.value.token)
      // Exemplo: guardar usuário
      localStorage.setItem('user', JSON.stringify(data.value.user))
      navigateTo('/dashboard')
    } else {
      throw new Error('Token não retornado.')
    }
  } catch (err: any) {
    error.value = err.message || 'Erro ao processar login social.'
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="min-h-screen flex items-center justify-center">
    <div v-if="loading">Validando login com Google...</div>
    <div v-else-if="error" class="text-red-500">{{ error }}</div>
  </div>
</template>
