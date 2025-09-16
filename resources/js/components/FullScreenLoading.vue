<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition-all duration-300 ease-out"
      enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100"
      leave-active-class="transition-all duration-200 ease-in"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-95"
    >
      <div
        v-if="show"
        class="fixed inset-0 z-[9999] bg-background/90 backdrop-blur-md flex items-center justify-center"
        style="backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);"
      >
        <div class="text-center animate-in fade-in duration-500">
          <!-- Loading Spinner com animação personalizada -->
          <div class="relative mb-8">
            <div class="w-20 h-20 mx-auto relative">
              <!-- Círculo externo -->
              <div class="absolute inset-0 border-4 border-brand-primary/20 rounded-full"></div>
              <!-- Círculo animado -->
              <div class="absolute inset-0 border-4 border-transparent border-t-brand-primary border-r-brand-primary rounded-full animate-spin"></div>
              <!-- Círculo interno -->
              <div class="absolute inset-2 border-2 border-brand-secondary/30 rounded-full"></div>
              <!-- Centro -->
              <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-3 h-3 bg-brand-primary rounded-full animate-pulse"></div>
              </div>
            </div>
            
            <!-- Pulse dots melhorados -->
            <div class="flex justify-center gap-2 mt-6">
              <div class="w-2 h-2 bg-brand-primary rounded-full animate-bounce" style="animation-delay: 0s"></div>
              <div class="w-2 h-2 bg-brand-primary rounded-full animate-bounce" style="animation-delay: 0.15s"></div>
              <div class="w-2 h-2 bg-brand-primary rounded-full animate-bounce" style="animation-delay: 0.3s"></div>
            </div>
          </div>

          <!-- Loading Card melhorado -->
          <div class="orbis-card bg-card/80 border border-border/50 backdrop-blur-sm shadow-2xl p-8 mx-4 max-w-md">
            <h3 class="text-xl font-bold text-foreground mb-3 animate-pulse">
              {{ title }}
            </h3>
            <p class="text-muted-foreground mb-6 leading-relaxed">
              {{ description }}
            </p>
            
            <!-- Progress bar melhorada -->
            <div class="w-full bg-muted/50 rounded-full h-2 overflow-hidden mb-4">
              <div class="h-full bg-gradient-to-r from-brand-primary via-brand-secondary to-brand-accent rounded-full animate-pulse"></div>
            </div>
            
            <!-- Dica adicional -->
            <p class="text-xs text-muted-foreground/70 italic">
              Por favor, aguarde...
            </p>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
interface Props {
  show: boolean
  title?: string
  description?: string
}

withDefaults(defineProps<Props>(), {
  title: 'Carregando...',
  description: 'Aguarde enquanto processamos sua solicitação.'
})
</script>
