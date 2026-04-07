# 📁 Estruturação de Pastas - Social Tracker

Este documento detalha o padrão de organização de diretórios do projeto, unindo a organização padrão do **Laravel** com os processos modernos de **AI-Assisted Development**.

---

## 🔝 Estrutura de Primeiro Nível

```text
/ (Raiz do Projeto)
│
├── 📂 .agents/             # 🧠 Inteligência Artificial (Scripts, Workflows, Skills)
├── 📂 app/                 # 🌐 Backend Core (PHP Classes)
├── 📂 database/            # 🗄️ Banco de Dados (Migrations, Factories, Seeders)
├── 📂 resources/           # 🎨 Frontend & Design (Vue, CSS, Views)
├── 📂 routes/              # 🚦 Rotas da Aplicação (Web, API)
├── 📂 tests/               # 🧪 Testes de Qualidade (Pest/PHPUnit)
├── 📂 public/              # 🌐 Document Root (Assets compilados)
├── 📄 .mcp.json            # 🛰️ Configuração do Protocolo de Contexto
├── 📄 boost.json           # 🚀 Configuração do Laravel Boost
└── 📂 docs/                # 🚀 Documentação (START_KIT.md, etc.)
```

---

## 📂 Detalhamento Estratégico

### 🧠 Diretório `.agents/`
A chave para o **Antigravity** trabalhar com perfeição.
- `/workflows/`: Contém arquivos `.md` com passos que eu posso executar para você (ex: `deploy.md`, `scaffold-crud.md`).
- `/skills/`: Contém arquivos `SKILL.md` sobre áreas específicas (ex: "Como estilizar componentes de formulário", "Regras de permissões").
- `/scripts/`: Pequenos utilitários que eu posso rodar para validar código.

### 🌐 Diretório `app/` (Lógica de Negócio)
- `Actions/`: Classes de ação única (Single-In charge). Mantém os Controllers limpos.
- `Models/`: Classes Eloquent com relacionamentos e scopes.
- `Traits/`: Trechos de lógica reutilizável.
- `View/`: View Models ou Componetes Blade se necessários.

### 🎨 Diretório `resources/js/` (O Cérebro Visual)
- `/Pages/`: Componentes Vue que correspondem às rotas (Ex: `Dashboard.vue`, `Users/Index.vue`).
- `/Components/`: UI reutilizável (Botões, Modais, Gráficos).
- `/Layouts/`: Templates base da aplicação (Sidebar, AppLayout).
- `/Plugins/`: Inicialização do Pinia, Ziggy, i18n, etc.

---

## 🎨 Princípios do Design System (Premium)

O projeto deve ser **Visualmente Vibrante** e **Interativo**:
1.  **Vibrant Colors**: Usar cores HSL curadas, não puras.
2.  **Smooth Transitions**: Toda mudança de estado no Vue deve ter animações leves.
3.  **Glassmorphism**: Uso sutil de efeitos `backdrop-blur` para dar sensação de profundidade e luxo.
4.  **Dark Mode First**: O design deve brilhar nativamente em temas escuros.

---

> [!TIP]
> Ao criar um novo arquivo, sempre adicione um comentário no topo com sua função: `/** @description Descrição da finalidade do arquivo para o Antigravity. */`
