---
description: Workflow para criação de uma nova funcionalidade completa (CRUD/Feature) no Social Tracker.
---

# 🚀 Workflow: Criação de Novas Funcionalidades (Feature Flow)

Este roteiro deve ser seguido em ordem sequencial para garantir a integridade da arquitetura de backend e frontend.

## 📋 Pré-requisitos
Certifique-se de que o **Laravel Boost** está ativo e o servidor **NPM Run Dev** está rodando.

---

## ⚡ Passos do Workflow

### 🗄️ 1. Banco de Dados & Modelos
// turbo
1. Criar a `Migration` com todos os campos necessários.
2. Criar o `Model` com relacionamentos, `fillable` e `casts`.
3. Criar uma `Factory` para testes automatizados.
    - **Comando exemplo**: `php artisan make:model FeatureName -mf`

### 🧠 2. Lógica de Negócio (Actions)
// turbo
1. Criar a classe de ação em `app/Actions/FeatureName/StoreAction.php` (e outras se necessário).
2. Manter a lógica fora do Controller para facilitar a manutenção e testes.

### 🚦 3. Roteamento & Controller
1. Adicionar rotas em `routes/web.php` usando nomes claros (`feature.index`, `feature.store`).
2. Criar o `Controller` injetando as `Actions`.
3. Retornar uma `Inertia::render('Path/To/Page', $props)`.

### 🎨 4. Interface Frontend (Vue 3)
1. Criar a página em `resources/js/Pages/FeatureName/Index.vue`.
2. Utilizar componentes da pasta `resources/js/Components/` para manter a consistência.
3. Aplicar as diretrizes da skill **UI_DESIGN_GUIDELINES.md**.

### 🧪 5. Validação de Desenvolvimento
1. Rodar `php artisan test` se existirem testes.
2. Abrir o navegador para validar o visual em tempo real.

---

> [!IMPORTANT]
> Ao terminar, atualize o `README.md` ou o log de alterações do projeto.
