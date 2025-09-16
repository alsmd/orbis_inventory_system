<template>
  <div class="min-h-screen bg-background text-foreground">
    <!-- Hero Section -->
    <section id="hero" class="relative flex items-center justify-center min-h-screen overflow-hidden">
      <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-black/90 via-primary/20 to-black/80 z-10"></div>
        <img 
          src="bg-2.png" 
          alt="Warehouse Background" 
          class="w-full h-full object-cover object-center"
        />
      </div>
      
      <div class="container mx-auto px-4 z-20 relative">
        <div class="max-w-4xl mx-auto text-center">
          <div class="flex items-center justify-center mb-6">
            <div class="w-16 h-16 bg-primary/20 rounded-full flex items-center justify-center mr-4">
              <img src="logo.png" alt="">
            </div>
            <h1 class="text-4xl md:text-6xl font-bold leading-tight animate-fade-in">
              <span class="text-primary">Orbis</span> Inventory
            </h1>
          </div>
          
          <h2 class="text-2xl md:text-3xl font-semibold mb-6 animate-fade-in-delay">
            Controle Total do seu Estoque em Tempo Real
          </h2>
          
          <p class="text-lg md:text-xl mb-8 opacity-90 max-w-3xl mx-auto animate-fade-in-delay">
            Sistema completo de gerenciamento de inventário que automatiza processos, reduz perdas e 
            maximiza a eficiência operacional da sua empresa. Tenha visibilidade total dos seus produtos, 
            desde a entrada até a saída.
          </p>
          
          <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-delay-2">
            <button class="bg-primary hover:bg-primary/90 text-white font-medium py-4 px-8 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
              Começar Teste Gratuito
            </button>
            <button class="bg-transparent border-2 border-secondary text-secondary hover:bg-secondary/10 font-medium py-4 px-8 rounded-lg transition-all duration-300">
              Ver Demonstração
            </button>
          </div>
          
          <div class="mt-8 text-sm text-foreground/70 animate-fade-in-delay-2">
            ✓ 30 dias grátis • ✓ Sem cartão de crédito • ✓ Suporte completo
          </div>
        </div>
      </div>
      
      <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <a href="#beneficios" class="text-white/70 hover:text-white">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
          </svg>
        </a>
      </div>
    </section>

    <!-- Benefits Section -->
    <section id="beneficios" class="py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-r from-card via-muted/50 to-card"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-transparent via-secondary/5 to-transparent"></div>
      
      <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-bold mb-4">Por que escolher o Orbis Inventory?</h2>
          <p class="text-lg text-foreground/80 max-w-2xl mx-auto">
            Desenvolvido especificamente para empresas que precisam de controle preciso e eficiente do seu inventário.
          </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <!-- Card 1 -->
          <div class="bg-muted/80 backdrop-blur-sm p-6 rounded-xl transition-all duration-300 hover:transform hover:scale-105 hover:shadow-lg border border-accent/20">
            <div class="w-14 h-14 bg-primary/20 rounded-full flex items-center justify-center mb-4 mx-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2 text-center">Controle em Tempo Real</h3>
            <p class="text-foreground/80 text-center">
              Monitore entradas, saídas e níveis de estoque instantaneamente. Receba alertas automáticos quando produtos atingirem o estoque mínimo.
            </p>
          </div>
          
          <!-- Card 2 -->
          <div class="bg-muted/80 backdrop-blur-sm p-6 rounded-xl transition-all duration-300 hover:transform hover:scale-105 hover:shadow-lg border border-accent/20">
            <div class="w-14 h-14 bg-secondary/20 rounded-full flex items-center justify-center mb-4 mx-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2 text-center">Redução de Custos</h3>
            <p class="text-foreground/80 text-center">
              Elimine perdas por vencimento, reduza excessos de estoque e otimize compras com relatórios inteligentes de demanda.
            </p>
          </div>
          
          <!-- Card 3 -->
          <div class="bg-muted/80 backdrop-blur-sm p-6 rounded-xl transition-all duration-300 hover:transform hover:scale-105 hover:shadow-lg border border-accent/20">
            <div class="w-14 h-14 bg-accent/20 rounded-full flex items-center justify-center mb-4 mx-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2 text-center">Relatórios Avançados</h3>
            <p class="text-foreground/80 text-center">
              Dashboards completos com análises de giro, ABC, sazonalidade e previsão de demanda para tomada de decisões estratégicas.
            </p>
          </div>
          
          <!-- Card 4 -->
          <div class="bg-muted/80 backdrop-blur-sm p-6 rounded-xl transition-all duration-300 hover:transform hover:scale-105 hover:shadow-lg border border-accent/20">
            <div class="w-14 h-14 bg-warning/20 rounded-full flex items-center justify-center mb-4 mx-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2 text-center">Automação Inteligente</h3>
            <p class="text-foreground/80 text-center">
              Automatize pedidos de reposição, códigos de barras, etiquetas e integre com ERPs, e-commerce e sistemas fiscais.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Pricing Section -->
    <section id="planos" class="py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-background via-primary/10 to-background"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-accent/5 via-transparent to-secondary/5"></div>
      
      <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-bold mb-4">Escolha o plano ideal para sua empresa</h2>
          <p class="text-lg text-foreground/80 max-w-2xl mx-auto">
            Comece gratuitamente e evolua conforme sua necessidade. Todos os planos incluem suporte técnico especializado.
          </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <!-- Plano Free -->
          <div class="bg-card/80 backdrop-blur-sm rounded-2xl p-8 border border-accent/20 hover:border-accent/40 transition-all duration-300 relative">
            <div class="text-center mb-8">
              <div class="inline-flex items-center justify-center w-16 h-16 bg-accent/20 rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <h3 class="text-2xl font-bold mb-2">Free</h3>
              <div class="text-4xl font-bold mb-2">
                <span class="text-accent">R$ 0</span>
              </div>
              <p class="text-foreground/70">Para sempre</p>
            </div>
            
            <ul class="space-y-4 mb-8">
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Até 100 produtos cadastrados</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>1 usuário</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Controle básico de entrada/saída</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Relatórios básicos</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Suporte por email</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>App mobile básico</span>
              </li>
            </ul>
            
            <button class="w-full bg-accent hover:bg-accent/90 text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105">
              Começar Gratuitamente
            </button>
          </div>
          
          <!-- Plano Empreendedor -->
          <div class="bg-card/90 backdrop-blur-sm rounded-2xl p-8 border-2 border-primary hover:border-primary/80 transition-all duration-300 relative transform scale-105">
            <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
              <span class="bg-gradient-to-r from-primary to-accent text-white px-4 py-1 rounded-full text-sm font-medium">
                Mais Popular
              </span>
            </div>
            
            <div class="text-center mb-8">
              <div class="inline-flex items-center justify-center w-16 h-16 bg-primary/20 rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
              <h3 class="text-2xl font-bold mb-2">Empreendedor</h3>
              <div class="text-4xl font-bold mb-2">
                <span class="text-primary">R$ 24,90</span>
              </div>
              <p class="text-foreground/70">por mês</p>
            </div>
            
            <ul class="space-y-4 mb-8">
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>Produtos ilimitados</strong></span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Até 3 usuários</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Scanner de código de barras</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Controle de validade e lotes</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Relatórios avançados e dashboards</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Alertas automáticos de estoque baixo</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Integração com e-commerce</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Suporte prioritário (chat + email)</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>App mobile completo</span>
              </li>
            </ul>
            
            <button class="w-full bg-gradient-to-r from-primary to-accent hover:from-primary/90 hover:to-accent/90 text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
              Começar Teste de 30 Dias
            </button>
          </div>
          
          <!-- Plano Enterprise (Em Breve) -->
          <div class="bg-card/60 backdrop-blur-sm rounded-2xl p-8 border border-accent/20 transition-all duration-300 relative opacity-75">
            <div class="absolute inset-0 bg-gradient-to-br from-muted/30 to-transparent rounded-2xl"></div>
            
            <div class="relative z-10">
              <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-secondary/20 rounded-full mb-4">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
                <h3 class="text-2xl font-bold mb-2">Enterprise</h3>
                <div class="text-4xl font-bold mb-2">
                  <span class="text-secondary">Em Breve</span>
                </div>
                <p class="text-foreground/70">Grandes empresas</p>
              </div>
              
              <div class="bg-muted/50 rounded-lg p-6 mb-8 border border-accent/10">
                <div class="text-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-secondary mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <h4 class="text-lg font-semibold mb-2">Chegando em Breve</h4>
                  <p class="text-sm text-foreground/70 mb-4">
                    Estamos desenvolvendo recursos avançados para grandes empresas com necessidades complexas de inventário.
                  </p>
                  <div class="text-xs text-foreground/60">
                    • Usuários ilimitados<br/>
                    • Multi-filiais<br/>
                    • API completa<br/>
                    • Integrações ERP avançadas<br/>
                    • Suporte dedicado 24/7
                  </div>
                </div>
              </div>
              
              <button class="w-full bg-muted text-foreground/60 font-medium py-3 px-6 rounded-lg cursor-not-allowed" disabled>
                Notificar quando disponível
              </button>
            </div>
          </div>
        </div>
        
        <!-- FAQ Section -->
        <div class="mt-16 max-w-3xl mx-auto">
          <h3 class="text-2xl font-bold text-center mb-8">Perguntas Frequentes</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-card/80 backdrop-blur-sm p-6 rounded-lg border border-accent/20">
              <h4 class="font-semibold mb-2">Posso mudar de plano a qualquer momento?</h4>
              <p class="text-sm text-foreground/70">Sim! Você pode fazer upgrade ou downgrade do seu plano a qualquer momento sem perder seus dados.</p>
            </div>
            <div class="bg-card/80 backdrop-blur-sm p-6 rounded-lg border border-accent/20">
              <h4 class="font-semibold mb-2">O plano Free tem limitações de tempo?</h4>
              <p class="text-sm text-foreground/70">Não! O plano Free é gratuito para sempre, com todas as funcionalidades básicas incluídas.</p>
            </div>
            <div class="bg-card/80 backdrop-blur-sm p-6 rounded-lg border border-accent/20">
              <h4 class="font-semibold mb-2">Como funciona o período de teste?</h4>
              <p class="text-sm text-foreground/70">30 dias completos para testar todas as funcionalidades do plano Empreendedor, sem compromisso.</p>
            </div>
            <div class="bg-card/80 backdrop-blur-sm p-6 rounded-lg border border-accent/20">
              <h4 class="font-semibold mb-2">Meus dados ficam seguros?</h4>
              <p class="text-sm text-foreground/70">Sim! Utilizamos criptografia de ponta e backup automático para garantir a segurança total dos seus dados.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Demo Section -->
    <section id="demonstracao" class="py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-l from-card via-background to-card"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-primary/5 via-transparent to-accent/5"></div>
      
      <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-bold mb-4">Interface Moderna e Intuitiva</h2>
          <p class="text-lg text-foreground/80 max-w-2xl mx-auto">
            Acesse o Orbis Inventory de qualquer dispositivo e tenha controle total do seu estoque na palma da mão.
          </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
          <div class="order-2 lg:order-1">
            <div class="relative">
              <img 
                src="analise.png" 
                alt="Dashboard Orbis Inventory Desktop" 
                class="rounded-lg shadow-2xl w-full transition-all duration-500 hover:transform hover:scale-105"
              />
              <div class="absolute -top-4 -right-4 bg-gradient-to-r from-primary to-accent text-white px-3 py-1 rounded-full text-sm font-medium">
                Dashboard Principal
              </div>
            </div>
          </div>
          
          <div class="order-1 lg:order-2">
            <h3 class="text-2xl font-bold mb-4">Dashboard Completo para Gestão</h3>
            <p class="text-lg mb-6 text-foreground/80">
              Visualize todos os indicadores importantes do seu estoque em uma interface limpa e organizada.
            </p>
            <ul class="space-y-4">
              <li class="flex items-start">
                <div class="w-6 h-6 bg-primary/20 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <strong>Visão 360° do Inventário:</strong> Acompanhe produtos, categorias, fornecedores e localizações em tempo real
                </div>
              </li>
              <li class="flex items-start">
                <div class="w-6 h-6 bg-primary/20 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <strong>Alertas Inteligentes:</strong> Receba notificações sobre estoque baixo, produtos vencendo e movimentações críticas
                </div>
              </li>
              <li class="flex items-start">
                <div class="w-6 h-6 bg-primary/20 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <strong>Relatórios Personalizáveis:</strong> Gere relatórios detalhados de acordo com suas necessidades específicas
                </div>
              </li>
            </ul>
          </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mt-20">
          <div>
            <h3 class="text-2xl font-bold mb-4">Mobilidade para sua Equipe</h3>
            <p class="text-lg mb-6 text-foreground/80">
              Aplicativo móvel completo para que sua equipe possa gerenciar o estoque de qualquer lugar.
            </p>
            <ul class="space-y-4">
              <li class="flex items-start">
                <div class="w-6 h-6 bg-secondary/20 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <strong>Scanner de Código de Barras:</strong> Leia códigos rapidamente para entrada e saída de produtos
                </div>
              </li>
              <li class="flex items-start">
                <div class="w-6 h-6 bg-secondary/20 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <strong>Inventário Offline:</strong> Continue trabalhando mesmo sem internet, sincronização automática
                </div>
              </li>
              <li class="flex items-start">
                <div class="w-6 h-6 bg-secondary/20 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <strong>Controle de Acesso:</strong> Diferentes níveis de permissão para cada membro da equipe
                </div>
              </li>
            </ul>
          </div>
          
          <div class="flex justify-center">
            <div class="relative">
              <img 
                src="mobile-version.png" 
                alt="App Mobile Orbis Inventory" 
                class="rounded-lg shadow-2xl h-auto max-w-[280px] transition-all duration-500 hover:transform hover:scale-105"
              />
              <div class="absolute -top-4 -left-4 bg-gradient-to-r from-secondary to-accent text-white px-3 py-1 rounded-full text-sm font-medium">
                App Mobile
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section id="depoimentos" class="py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-r from-background via-card/50 to-background"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-secondary/5 via-transparent to-primary/5"></div>
      
      <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-bold mb-4">Empresas que confiam no Orbis Inventory</h2>
          <p class="text-lg text-foreground/80 max-w-2xl mx-auto">
            Veja como o Orbis Inventory tem transformado a gestão de estoque de empresas de diversos segmentos.
          </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Testimonial 1 -->
          <div class="bg-card/80 backdrop-blur-sm p-6 rounded-xl border border-accent/20 hover:border-primary/30 transition-all duration-300">
            <div class="flex items-center mb-4">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-primary/20 to-accent/20 flex items-center justify-center">
                  <span class="text-primary font-bold">CF</span>
                </div>
              </div>
              <div class="ml-4">
                <h4 class="font-semibold">Carlos Ferreira</h4>
                <p class="text-sm text-foreground/70">Diretor de Operações, MegaDistribuidora</p>
              </div>
            </div>
            <div class="mb-4">
              <div class="flex text-warning">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </div>
            </div>
            <p class="text-foreground/80">
              "Reduzimos 40% das perdas por vencimento e aumentamos a eficiência do nosso centro de distribuição. O Orbis Inventory revolucionou nossa operação."
            </p>
          </div>
          
          <!-- Testimonial 2 -->
          <div class="bg-card/80 backdrop-blur-sm p-6 rounded-xl border border-accent/20 hover:border-primary/30 transition-all duration-300">
            <div class="flex items-center mb-4">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-secondary/20 to-accent/20 flex items-center justify-center">
                  <span class="text-secondary font-bold">AS</span>
                </div>
              </div>
              <div class="ml-4">
                <h4 class="font-semibold">Ana Santos</h4>
                <p class="text-sm text-foreground/70">Gerente de Compras, TechParts</p>
              </div>
            </div>
            <div class="mb-4">
              <div class="flex text-warning">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </div>
            </div>
            <p class="text-foreground/80">
              "Os relatórios de previsão de demanda nos ajudaram a otimizar compras e reduzir capital parado. Agora temos o estoque ideal para cada produto."
            </p>
          </div>
          
          <!-- Testimonial 3 -->
          <div class="bg-card/80 backdrop-blur-sm p-6 rounded-xl border border-accent/20 hover:border-primary/30 transition-all duration-300">
            <div class="flex items-center mb-4">
              <div class="flex-shrink-0">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-accent/20 to-warning/20 flex items-center justify-center">
                  <span class="text-accent font-bold">RM</span>
                </div>
              </div>
              <div class="ml-4">
                <h4 class="font-semibold">Roberto Mendes</h4>
                <p class="text-sm text-foreground/70">CEO, FarmáciaBem</p>
              </div>
            </div>
            <div class="mb-4">
              <div class="flex text-warning">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </div>
            </div>
            <p class="text-foreground/80">
              "O controle de validade e lotes é perfeito para nosso segmento. Nunca mais tivemos problemas com medicamentos vencidos. Recomendo para qualquer farmácia."
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-card via-primary/10 to-card"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-secondary/10 via-transparent to-accent/10"></div>
      
      <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-3xl md:text-5xl font-bold mb-6">
            Transforme seu controle de estoque hoje mesmo
          </h2>
          <p class="text-xl mb-8 text-foreground/80 max-w-2xl mx-auto">
            Junte-se a centenas de empresas que já otimizaram sua gestão de inventário com o Orbis Inventory.
          </p>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="text-center">
              <div class="text-3xl font-bold text-primary mb-2">30 dias</div>
              <div class="text-foreground/70">Teste gratuito</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-secondary mb-2">24/7</div>
              <div class="text-foreground/70">Suporte técnico</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-accent mb-2">99.9%</div>
              <div class="text-foreground/70">Disponibilidade</div>
            </div>
          </div>
          
          <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
            <button class="bg-gradient-to-r from-primary to-accent hover:from-primary/90 hover:to-accent/90 text-white font-medium py-4 px-8 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
              Iniciar Teste Gratuito
            </button>
            <button class="bg-transparent border-2 border-secondary text-secondary hover:bg-secondary/10 font-medium py-4 px-8 rounded-lg transition-all duration-300">
              Agendar Demonstração
            </button>
          </div>
          
          <div class="bg-muted/80 backdrop-blur-sm rounded-xl p-8 border border-accent/20">
            <h3 class="text-2xl font-semibold mb-4">Comece agora - É rápido e fácil!</h3>
            <p class="mb-6 text-foreground/80">
              Configure sua conta em menos de 5 minutos e comece a usar imediatamente.
            </p>
            <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
              <input 
                type="email" 
                placeholder="Seu e-mail empresarial" 
                class="flex-1 px-4 py-3 rounded-lg bg-card border border-accent/30 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
              />
              <button class="bg-gradient-to-r from-secondary to-accent hover:from-secondary/90 hover:to-accent/90 text-white font-medium py-3 px-6 rounded-lg transition-all duration-300 whitespace-nowrap">
                Começar Agora
              </button>
            </form>
            <p class="text-sm text-foreground/60 mt-4">
              Sem compromisso • Cancele quando quiser • Dados seguros
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-background py-12 border-t border-accent/20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-r from-background via-muted/20 to-background"></div>
      
      <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div>
            <div class="flex items-center mb-4">
              <div class="w-10 h-10 bg-gradient-to-br from-primary/20 to-accent/20 rounded-full flex items-center justify-center mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
              </div>
              <span class="text-xl font-bold">
                <span class="text-primary">Orbis</span> Inventory
              </span>
            </div>
            <p class="text-foreground/70 mb-4">
              Sistema completo de gerenciamento de estoque para empresas que buscam eficiência e controle total.
            </p>
            <div class="flex space-x-4">
              <a href="#" class="text-foreground/70 hover:text-primary transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                </svg>
              </a>
              <a href="#" class="text-foreground/70 hover:text-primary transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                </svg>
              </a>
              <a href="#" class="text-foreground/70 hover:text-primary transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                </svg>
              </a>
            </div>
          </div>
          
          <div>
            <h3 class="font-semibold mb-4">Produto</h3>
            <ul class="space-y-2">
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Funcionalidades</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Planos e Preços</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Integrações</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">API</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Atualizações</a></li>
            </ul>
          </div>
          
          <div>
            <h3 class="font-semibold mb-4">Soluções</h3>
            <ul class="space-y-2">
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Pequenas Empresas</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Médias Empresas</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">E-commerce</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Distribuidoras</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Farmácias</a></li>
            </ul>
          </div>
          
          <div>
            <h3 class="font-semibold mb-4">Suporte</h3>
            <ul class="space-y-2">
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Central de Ajuda</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Documentação</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Treinamentos</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Contato</a></li>
              <li><a href="#" class="text-foreground/70 hover:text-primary transition-colors">Status do Sistema</a></li>
            </ul>
          </div>
        </div>
        
        <div class="mt-12 pt-8 border-t border-accent/20 flex flex-col md:flex-row justify-between items-center">
          <p class="text-foreground/70 text-sm">
            &copy; 2025 Orbis Inventory. Todos os direitos reservados.
          </p>
          <div class="mt-4 md:mt-0 flex space-x-6">
            <a href="#" class="text-sm text-foreground/70 hover:text-primary transition-colors">Termos de Uso</a>
            <a href="#" class="text-sm text-foreground/70 hover:text-primary transition-colors">Política de Privacidade</a>
            <a href="#" class="text-sm text-foreground/70 hover:text-primary transition-colors">LGPD</a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
// Lógica Vue pode ser adicionada aqui se necessário
</script>

<style>
/* Animações personalizadas */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
  animation: fadeIn 0.8s ease-out forwards;
}

.animate-fade-in-delay {
  animation: fadeIn 0.8s ease-out 0.3s forwards;
  opacity: 0;
}

.animate-fade-in-delay-2 {
  animation: fadeIn 0.8s ease-out 0.6s forwards;
  opacity: 0;
}

/* Paleta de cores para Orbis Inventory */
:root {
  --background: #0a0e13;
  --foreground: hsl(0, 0%, 95%);
  --primary: #065993;
  --secondary: #00b4a1;
  --accent: #4a90e2;
  --warning: #f39c12;
  --muted: hsl(215, 15%, 24%);
  --border: hsl(215, 20%, 22%);
  --card: hsl(220, 15%, 12%);
  --card-foreground: hsl(0, 0%, 95%);
}

/* Classes utilitárias para usar as variáveis CSS */
.bg-background { background-color: var(--background); }
.bg-foreground { background-color: var(--foreground); }
.bg-primary { background-color: var(--primary); }
.bg-secondary { background-color: var(--secondary); }
.bg-accent { background-color: var(--accent); }
.bg-warning { background-color: var(--warning); }
.bg-muted { background-color: var(--muted); }
.bg-card { background-color: var(--card); }

.text-foreground { color: var(--foreground); }
.text-primary { color: var(--primary); }
.text-secondary { color: var(--secondary); }
.text-accent { color: var(--accent); }
.text-warning { color: var(--warning); }
.text-card-foreground { color: var(--card-foreground); }

.border-accent { border-color: var(--accent); }

.hover\:bg-primary\/90:hover { background-color: rgb(6 89 147 / 0.9); }
.hover\:bg-secondary\/10:hover { background-color: rgb(0 180 161 / 0.1); }
.hover\:bg-secondary\/90:hover { background-color: rgb(0 180 161 / 0.9); }

.bg-primary\/20 { background-color: rgb(6 89 147 / 0.2); }
.bg-secondary\/20 { background-color: rgb(0 180 161 / 0.2); }
.bg-accent\/20 { background-color: rgb(74 144 226 / 0.2); }
.bg-warning\/20 { background-color: rgb(243 156 18 / 0.2); }

.border-accent\/20 { border-color: rgb(74 144 226 / 0.2); }
.border-accent\/30 { border-color: rgb(74 144 226 / 0.3); }
.hover\:border-primary\/30:hover { border-color: rgb(6 89 147 / 0.3); }
</style>