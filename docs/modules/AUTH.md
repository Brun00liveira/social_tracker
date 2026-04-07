# 🔒 Módulo de Autenticação (Auth)

Este módulo é a porta de entrada do **Social Tracker**. Ele utiliza o **Laravel Breeze + Inertia** como motor, com uma camada visual customizada de alta fidelidade seguindo o padrão **Premium Elite**.

---

## 🛠️ Status da Implementação
- [x] **Instalação do Motor**: Laravel Breeze (Inertia/Vue) operando com SSR pronto.
- [x] **Interface Premium**: Páginas `Login.vue` e `Register.vue` customizadas com Glassmorphism e gradientes dinâmicos.
- [x] **Permissionamento**: Integração com **Spatie Permissions** (Roles & Permissions) via `RoleSeeder`.
- [x] **Validação Progressiva**: Feedback em tempo real usando Vue 3 e estilização neon nos inputs.
- [x] **Persistência**: Sistema de "Remember Me" estilizado e Sessão Segura via Breeze.

---

## 🎨 Especificações de UI (Implementadas)
Seguindo a skill `UI_DESIGN_GUIDELINES.md`:

1.  **Background**: Sistema de gradiente `Slate 900 -> Slate 950` com elementos pulsantes neon (`blue/500` e `violet/500`).
2.  **Card de Auth**:
    - `backdrop-blur-xl` para efeito de vidro jateado.
    - `bg-white/5` com bordas `border-white/10`.
    - Sombra `shadow-2xl` para profundidade.
3.  **Inputs (`TextInput.vue`)**:
    - Border-radius `rounded-xl`.
    - Foco dinâmico: borda azul neon e `ring-4` suave.
4.  **Botões (`PrimaryButton.vue`)**: 
    - Gradiente linear (Blue to Violet).
    - `scale-hover` effect de 102% para interatividade premium.
    - Sombra projetada colorida (`glow` effect).

---

## 🛡️ Permissionamento (RBAC)
Configurado via **Spatie Laravel Permission**:

### Papéis (Roles) Criados
- `super-admin`: Acesso total ao sistema. (Atribuído automaticamente ao **primeiro usuário** registrado).
- `agency-admin`: Gerencia contas de clientes e membros da agência. (Atribuído por padrão aos demais usuários).
- `social-manager`: Foco na criação de conteúdo e agendamento.

### Implementação Técnica
- **Model**: `User.php` utiliza a trait `HasRoles`.
- **Lógica de Registro**: Alterada em `RegisteredUserController.php` para atribuição dinâmica de papéis no momento da criação.
- **Seeder**: `RoleSeeder.php` disponível para reinicialização rápida.

---

## 🚀 Como Verificar (Checklist)
1.  **Branch**: Certifique-se de estar na branch `feature/auth`.
2.  **Banco**: `php artisan migrate` (Garante tabelas Spatie).
3.  **Vite**: `npm run dev` para renderizar os estilos premium.
4.  **Teste**: Registre um novo usuário e verifique no DB a atribuição da role `super-admin`.

---

> [!IMPORTANT]
> A autenticação foi projetada para ser extensível. Novas permissões podem ser adicionadas no `RoleSeeder` e aplicadas via middleware `can:permission_name` nas rotas do Laravel.
