import { ref, computed } from "vue"

// Estado global de loading
const globalLoading = ref(false)
const loadingMessage = ref("Carregando...")
const loadingDescription = ref("Aguarde...")

export const useGlobalLoading = () => {
  const isLoading = computed(() => globalLoading.value)

  const showLoading = (message = "Carregando...", description = "Aguarde...") => {
    loadingMessage.value = message
    loadingDescription.value = description
    globalLoading.value = true
  }

  const hideLoading = () => {
    globalLoading.value = false
  }

  const setLoadingMessage = (message: string, description?: string) => {
    loadingMessage.value = message
    if (description) {
      loadingDescription.value = description
    }
  }

  return {
    isLoading,
    message: computed(() => loadingMessage.value),
    description: computed(() => loadingDescription.value),
    showLoading,
    hideLoading,
    setLoadingMessage,
  }
}
