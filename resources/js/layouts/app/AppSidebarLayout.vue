<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import {
  LayoutGrid,
  Warehouse,
  Package,
  Receipt,
  Menu,
  X,
  Settings,
  User,
  LogOut,
  Bell,
  Sun,
  Moon,
  ReceiptText
} from 'lucide-vue-next'
import SectorDropdown from '@/components/SectorDropdown.vue'
// Adicionar import do componente de loading
import FullScreenLoading from '@/components/FullScreenLoading.vue'
import { useDashboardStore } from '@/stores/dashboard'

const dashboardStore = useDashboardStore()

const sidebarOpen = ref(false)
const userMenuOpen = ref(false)
const isDarkMode = ref(false)
const currentPath = ref(window.location.pathname)

// Itens de navegação com rotas do Laravel
const mainNavItems = [
  {
    title: 'Dashboard',
    route: 'dashboard',
    href: '/dashboard',
    icon: LayoutGrid,
    paths: ['/dashboard', '/']
  },
  {
    title: 'Estoque',
    route: 'estoque.index',
    href: '/estoque',
    icon: Warehouse,
    paths: ['/estoque']
  },
  {
    title: 'Movimentos',
    route: 'movimentos.index',
    href: '/movimentos',
    icon: Package,
    paths: ['/movimentos']
  },
  {
    title: 'Registro de Venda',
    route: 'carrinho.index',
    href: '/carrinho-venda',
    icon: ReceiptText,
    paths: ['/carrinho-venda', '/carrinho']
  },
  {
    title: 'Vendas',
    route: 'vendas.index',
    href: '/vendas',
    icon: Receipt,
    paths: ['/vendas']
  },
  {
    title: 'Funcionarios',
    route: 'vendas.index',
    href: '/funcionarios',
    icon: Receipt,
    paths: ['/funcionarios']
  },
  {
    title: 'Setores',
    route: 'setores.index',
    href: '/setores',
    icon: Receipt,
    paths: ['/setores']
  }
]

// Computed para determinar qual item está ativo baseado na URL atual
const activeNavItems = computed(() => {
  return mainNavItems.map(item => ({
    ...item,
    active: isItemActive(item),
    url: getItemUrl(item)
  }))
})

// Função para verificar se um item está ativo
const isItemActive = (item: any) => {
  const path = currentPath.value
  
  return item.paths.some((itemPath: string) => {
    if (path === itemPath) return true
    
    if (itemPath !== '/' && path.startsWith(itemPath)) {
      const remainder = path.slice(itemPath.length)
      return remainder === '' || remainder.startsWith('/')
    }
    
    return false
  })
}

// Função para obter URL do item
const getItemUrl = (item: any) => {
  if (typeof window.route === 'function' && item.route) {
    try {
      return window.route(item.route)
    } catch (error) {
      console.warn(`Rota Laravel '${item.route}' não encontrada, usando href fallback`)
      return item.href
    }
  }
  
  return item.href
}

// Função para navegar usando Laravel
const navigateTo = (item: any) => {
  const url = getItemUrl(item)
  
  if (url.startsWith('http') || url.startsWith('//')) {
    window.location.href = url
  } else {
    if (typeof window.Turbo !== 'undefined') {
      window.Turbo.visit(url)
    } else if (typeof window.Livewire !== 'undefined') {
      window.Livewire.visit(url)
    } else {
      window.location.href = url
    }
  }
  
  closeSidebar()
}

// Função para navegar para URL simples
const navigateToUrl = (url: string) => {
  if (typeof window.Turbo !== 'undefined') {
    window.Turbo.visit(url)
  } else if (typeof window.Livewire !== 'undefined') {
    window.Livewire.visit(url)
  } else {
    window.location.href = url
  }
}

const user = {
  name: 'João Silva',
  email: 'joao@empresa.com',
  role: 'Administrador'
}

const toggleSidebar = () => {
  sidebarOpen.value = !sidebarOpen.value
}

const toggleUserMenu = () => {
  userMenuOpen.value = !userMenuOpen.value
}

const toggleDarkMode = () => {
  isDarkMode.value = !isDarkMode.value
  document.documentElement.classList.toggle('dark', isDarkMode.value)
  
  localStorage.setItem('orbis_darkMode', JSON.stringify(isDarkMode.value))
}

const logout = () => {
  const logoutUrl = typeof window.route === 'function' 
    ? window.route('logout') 
    : '/logout'
  
  const form = document.createElement('form')
  form.method = 'POST'
  form.action = logoutUrl
  
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
  if (csrfToken) {
    const csrfInput = document.createElement('input')
    csrfInput.type = 'hidden'
    csrfInput.name = '_token'
    csrfInput.value = csrfToken
    form.appendChild(csrfInput)
  }
  
  document.body.appendChild(form)
  form.submit()
}

const closeSidebar = () => {
  sidebarOpen.value = false
}

const closeUserMenu = () => {
  userMenuOpen.value = false
}

const updateCurrentPath = () => {
  currentPath.value = window.location.pathname
}

// Carregar preferência de tema do localStorage
onMounted(() => {
  const savedTheme = localStorage.getItem('orbis_darkMode')
  if (savedTheme) {
    isDarkMode.value = JSON.parse(savedTheme)
    document.documentElement.classList.toggle('dark', isDarkMode.value)
  }
  
  if (typeof window.Turbo !== 'undefined') {
    document.addEventListener('turbo:load', updateCurrentPath)
    document.addEventListener('turbo:render', updateCurrentPath)
  }
  
  if (typeof window.Livewire !== 'undefined') {
    window.Livewire.hook('message.processed', updateCurrentPath)
  }
  
  window.addEventListener('popstate', updateCurrentPath)
})

const pageTitle = computed(() => {
  const activeItem = activeNavItems.value.find(item => item.active)
  return activeItem?.title || 'Orbis'
})

const pageDescription = computed(() => {
  const descriptions: Record<string, string> = {
    '/dashboard': 'Visão geral do sistema',
    '/estoque': 'Gerenciamento de produtos',
    '/movimentos': 'Histórico de movimentações',
    '/carrinho-venda': 'Registro de nova venda',
    '/vendas': 'Histórico de vendas'
  }
  
  return descriptions[currentPath.value] || 'Sistema de gestão'
})

const getProfileUrl = () => {
  return typeof window.route === 'function' ? window.route('profile.show') : '/profile'
}

const getSettingsUrl = () => {
  return typeof window.route === 'function' ? window.route('settings.index') : '/settings'
}
</script>

<template>
  <div class="min-h-screen flex" :class="{ 'dark': isDarkMode }">
    <!-- Overlay para mobile -->
    <div 
      v-if="sidebarOpen"
      class="fixed inset-0 backdrop-blur-sm z-40 lg:hidden"
      @click="closeSidebar"
    ></div>

    <!-- Sidebar -->
    <aside 
      :class="[
        'fixed lg:static inset-y-0 left-0 z-50 w-64 orbis-sidebar transform transition-transform duration-200 ease-out',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <!-- Header do Sidebar -->
      <div class="flex items-center justify-between p-4 border-b border-border/10">
        <div class="flex items-center gap-1">
          <div class=" bg-primary/20 rounded-full flex items-center justify-center mr-4">
            <img src="logo.png" alt="" class="w-12 h-12">
          </div>
          <div>
            <h1 class="font-bold text-lg text-foreground">Orbis</h1>
            <p class="text-xs text-muted-foreground">Inventory System</p>
          </div>
        </div>
        
        <button 
          @click="closeSidebar"
          class="lg:hidden p-2 rounded-lg hover:bg-accent/50 transition-colors orbis-button"
        >
          <X class="w-4 h-4 text-muted-foreground" />
        </button>
      </div>

      <!-- Dropdown de Setores -->
      <div class="p-4 border-b border-border/10">
        <SectorDropdown />
      </div>

      <!-- Navegação -->
      <nav class="flex-1 p-4">
        <div class="space-y-2">
          <button
            v-for="item in activeNavItems"
            :key="item.route || item.href"
            @click="navigateTo(item)"
            :class="[
              'cursor-pointer w-full flex items-center gap-3 px-4 py-3 text-sm font-medium orbis-nav-item text-left',
              item.active
                ? 'active text-white'
                : 'text-muted-foreground hover:text-foreground'
            ]"
          >
            <component 
              :is="item.icon"
              class="w-5 h-5 flex-shrink-0"
            />
            <span class="truncate">{{ item.title }}</span>
          </button>
        </div>
      </nav>
    </aside>

    <!-- Conteúdo Principal -->
    <div class="flex-1 flex flex-col min-h-screen">
      <!-- Header -->
      <header class="orbis-header sticky top-0 z-30">
        <div class="flex items-center justify-between px-6 py-4">
          <!-- Left side -->
          <div class="flex items-center gap-4">
            <button 
              @click="toggleSidebar"
              class="lg:hidden p-2 rounded-lg hover:bg-accent/50 transition-colors orbis-button"
            >
              <Menu class="w-5 h-5 text-foreground" />
            </button>
          </div>

          <!-- Right side -->
          <div class="flex items-center gap-3">
            <!-- Dark mode toggle -->
            <button 
              @click="toggleDarkMode"
              class="p-2.5 rounded-lg hover:bg-accent/50 transition-colors orbis-button"
              title="Alternar tema"
            >
              <Sun v-if="isDarkMode" class="w-5 h-5 text-foreground" />
              <Moon v-else class="w-5 h-5 text-foreground" />
            </button>

            <!-- Notifications -->
            <button 
              class="relative p-2.5 rounded-lg hover:bg-accent/50 transition-colors orbis-button"
              title="Notificações"
            >
              <Bell class="w-5 h-5 text-foreground" />
              <div class="absolute top-2 right-2 w-2 h-2 bg-brand-accent rounded-full animate-pulse"></div>
            </button>

            <!-- User menu desktop -->
            <div class="hidden lg:block relative">
              <button
                @click="toggleUserMenu"
                class="flex items-center gap-3 p-2 rounded-lg hover:bg-accent/50 transition-colors orbis-button"
              >
                <div class="w-8 h-8 bg-gradient-to-br from-brand-primary to-brand-secondary rounded-full flex items-center justify-center">
                  <User class="w-4 h-4 text-white" />
                </div>
                <div class="text-left">
                  <p class="text-sm font-semibold text-foreground">{{ user.name }}</p>
                  <p class="text-xs text-muted-foreground">{{ user.role }}</p>
                </div>
              </button>

              <!-- Dropdown desktop -->
              <div
                v-if="userMenuOpen"
                class="absolute right-0 top-full mt-2 w-56 orbis-dropdown rounded-xl py-2 z-50"
              >
                <div class="px-4 py-3 border-b border-border/20">
                  <p class="text-sm font-semibold text-popover-foreground">{{ user.name }}</p>
                  <p class="text-xs text-muted-foreground">{{ user.email }}</p>
                </div>
                <button
                  @click="navigateToUrl(getProfileUrl())"
                  class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-popover-foreground hover:bg-accent/30 transition-colors text-left"
                >
                  <User class="w-4 h-4 text-muted-foreground" />
                  Perfil
                </button>
                <button
                  @click="navigateToUrl(getSettingsUrl())"
                  class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-popover-foreground hover:bg-accent/30 transition-colors text-left"
                >
                  <Settings class="w-4 h-4 text-muted-foreground" />
                  Configurações
                </button>
                <hr class="my-2 border-border/20" />
                <button 
                  @click="logout"
                  class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-destructive hover:bg-destructive/10 transition-colors text-left"
                >
                  <LogOut class="w-4 h-4" />
                  Sair
                </button>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 bg-background">
        <slot />
      </main>
    </div>

    <!-- Click outside handler -->
    <div 
      v-if="userMenuOpen"
      @click="closeUserMenu"
      class="fixed inset-0 z-40"
    ></div>
  </div>
  <!-- Full Screen Loading Overlay -->
  <FullScreenLoading 
    :show="dashboardStore.fullScreenLoading"
    title="Atualizando Dashboard"
    description="Carregando dados do setor selecionado..."
  />
</template>
