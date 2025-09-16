<template>
  <div class="min-h-screen bg-background">
    <!-- Navigation -->
    <nav class="orbis-header">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center gap-4">
            <div class="orbis-logo flex items-center justify-center w-10 h-10 rounded-lg text-white text-lg font-bold">
              O
            </div>
            <h1 class="text-xl font-semibold text-foreground">
              Dashboard do Funcionário
            </h1>
          </div>
          
          <div class="flex items-center space-x-4">
            <div class="orbis-user-menu flex items-center space-x-3 px-4 py-2 rounded-lg">
              <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-full bg-brand-primary/10 flex items-center justify-center overflow-hidden">
                  <img
                    v-if="employee.url_photo"
                    :src="employee.url_photo"
                    :alt="employee.name"
                    class="w-full h-full object-cover"
                  />
                  <svg v-else class="h-5 w-5 text-brand-primary" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                  </svg>
                </div>
                <span class="text-sm font-medium text-foreground">{{ employee.name }}</span>
              </div>
            </div>
            
            <button
              @click="logout"
              class="text-sm text-muted-foreground hover:text-foreground transition-colors px-3 py-2 rounded-lg hover:bg-accent"
            >
              Sair
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0 space-y-6">
        <!-- Welcome Section -->
        <div class="orbis-card p-6">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-primary to-brand-secondary flex items-center justify-center">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10m0 0V6a2 2 0 00-2-2H9a2 2 0 00-2 2v2m0 0v10a2 2 0 002 2h6a2 2 0 002-2V8M9 12h6" />
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-semibold text-foreground mb-2">
                Bem-vindo, {{ employee.name }}!
              </h2>
              <p class="text-muted-foreground">
                Este é o seu dashboard. Aqui você pode acessar todas as funcionalidades do sistema.
              </p>
            </div>
          </div>
        </div>

        <!-- Employee Info -->
        <div class="orbis-card p-6">
          <h3 class="text-lg font-semibold text-foreground mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Suas Informações
          </h3>
          
          <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="bg-muted/30 rounded-lg p-4">
              <dt class="text-sm font-medium text-muted-foreground mb-1">Nome</dt>
              <dd class="text-foreground font-medium">{{ employee.name }}</dd>
            </div>
            
            <div class="bg-muted/30 rounded-lg p-4">
              <dt class="text-sm font-medium text-muted-foreground mb-1">Email</dt>
              <dd class="text-foreground font-medium">{{ employee.email }}</dd>
            </div>
            
            <div v-if="employee.sectors && employee.sectors.length > 0" class="sm:col-span-2 bg-muted/30 rounded-lg p-4">
              <dt class="text-sm font-medium text-muted-foreground mb-2">Setores</dt>
              <dd>
                <div class="flex flex-wrap gap-2">
                  <span
                    v-for="sector in employee.sectors"
                    :key="sector.id"
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-brand-primary text-white"
                  >
                    {{ sector.name }}
                  </span>
                </div>
              </dd>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="orbis-card p-6">
          <h3 class="text-lg font-semibold text-foreground mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            Ações Rápidas
          </h3>
          
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="orbis-card bg-gradient-to-br from-brand-primary/5 to-brand-primary/10 border-brand-primary/20 p-6 text-center hover:from-brand-primary/10 hover:to-brand-primary/20 transition-all cursor-pointer">
              <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-brand-primary/10 flex items-center justify-center">
                <svg class="h-6 w-6 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <h4 class="font-medium text-foreground mb-1">Relatórios</h4>
              <p class="text-xs text-muted-foreground">Visualizar relatórios</p>
            </div>
            
            <div class="orbis-card bg-gradient-to-br from-brand-secondary/5 to-brand-secondary/10 border-brand-secondary/20 p-6 text-center hover:from-brand-secondary/10 hover:to-brand-secondary/20 transition-all cursor-pointer">
              <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-brand-secondary/10 flex items-center justify-center">
                <svg class="h-6 w-6 text-brand-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
              </div>
              <h4 class="font-medium text-foreground mb-1">Estoque</h4>
              <p class="text-xs text-muted-foreground">Gerenciar estoque</p>
            </div>
            
            <div class="orbis-card bg-gradient-to-br from-brand-accent/5 to-brand-accent/10 border-brand-accent/20 p-6 text-center hover:from-brand-accent/10 hover:to-brand-accent/20 transition-all cursor-pointer">
              <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-brand-accent/10 flex items-center justify-center">
                <svg class="h-6 w-6 text-brand-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
              <h4 class="font-medium text-foreground mb-1">Perfil</h4>
              <p class="text-xs text-muted-foreground">Editar perfil</p>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import axiosClient from '@/axios'

const props = defineProps({
  employee: Object
})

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
