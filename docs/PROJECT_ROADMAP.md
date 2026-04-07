# 📸 Social Tracker - Project Roadmap

Este documento define o escopo, as funcionalidades e a ordem de desenvolvimento do **Social Tracker**, começando pelo foco em **Instagram**.

---

## 🎯 Visão do Projeto
Plataforma centralizada para gestão de redes sociais, permitindo agendamento, postagem direta e análise de performance.

---

## 🛠️ Módulos de Desenvolvimento (Fases)

### Fase 1: Autenticação & Base (Auth Module)
- [ ] **Login Premium**: Tela de login com estética Glassmorphism (Layout Vue 3 + Inertia).
- [ ] **Recuperação de Senha**: Fluxo completo de segurança.
- [ ] **Registro de Agência/Usuário**: Cadastro inicial de contas.

### Fase 2: Painel Administrativo (Admin Shell)
- [ ] **Sidebar de Navegação**: Menu moderno e responsivo.
- [ ] **Dashboard Principal**: Gráficos de engajamento (Chart.js/ApexCharts).
- [ ] **Gerenciamento de Perfis**: Adicionar/Remover contas do Instagram.

### Fase 3: Módulo Instagram (Posting Engine)
- [ ] **Editor de Postagens**: Campo de texto com contador de caracteres + Seleção de Emojis.
- [ ] **Upload de Media**: Drag & Drop para imagens e vídeos (Preview Instantâneo).
- [ ] **Live Instagram Preview**: Mockup no Vue que mostra exatamente como o post ficará no App do Instagram.
- [ ] **Agendamento**: Definir data e hora para publicação automática via Laravel Scheduler.

---

## 🧠 Arquitetura Técnica Recomendada

### 🏦 Banco de Dados (Eloquent Models)
- `User`: Cadastro base.
- `SocialAccount`: Vincula IDs do Instagram à conta do Social Tracker.
- `Post`: Armazena o conteúdo, arquivos de mídia e status da postagem (Draft, Scheduled, Published).

### ⚙️ Integração Externa (Instagram API)
- Uso de `Socialite` do Laravel para autenticação via Facebook/Instagram Graph API.
- Jobs na fila (`Queues`) para processamento de imagens pesadas e envios automatizados.

### 🎨 Design UX Premium (Guidelines)
- Seguir estritamente a Skill **UI_DESIGN_GUIDELINES.md**.
- Todas as interações devem ser reativas (Vue 3 Composition API).

---

> [!IMPORTANT]
> A prioridade inicial é o **Módulo de Login** para termos uma base segura de trabalho.
