---
name: UI Design Guidelines
description: Regras para criação de interfaces "Premium" no Social Tracker.
---

# 🎨 UI Design & Aesthetics Guidelines

Como o **Social Tracker** é uma ferramenta analítica, a interface deve ser limpa, moderna e focar em clareza de dados com um toque de luxo.

## 🌈 Paleta de Cores (Premium Dark Mode)
- **Background**: `#0F172A` (Slate 900)
- **Primary**: Gradiente de `#3B82F6` (Blue 500) para `#8B5CF6` (Violet 500).
- **Accents**: `#10B981` (Emerald 500) para estados de sucesso e dados positivos.
- **Glassmorphism**: Use `backdrop-blur-md` com `bg-white/5` para cartões e modais.

## 📐 Layout & Espaçamento
- **Grid**: Base de 4px. Use `gap-6` (24px) como padrão entre seções.
- **Borders**: `rounded-2xl` (16px) em todos os cards e modais.
- **Bordas sutil**: `border-white/10`.

## ✨ Micro-Interações (Vue/Framer Motion)
1.  **Hovers**: Todo botão ou card interativo deve ter um `scale-105` suave e brilho na borda.
2.  **Transitions**: Use `duration-300 ease-out` para todas as transições de estado.
3.  **Loading**: Skeleton loaders personalizados que seguem o formato exato da UI.

## 📊 Visualização de Dados
- Gráficos devem usar linhas suaves (curvas de Bézier) e sombras coloridas sob as linhas.
- Labels devem ser minimalistas em `text-slate-400`.

> [!TIP]
> Ao criar uma nova tela, sempre verifique se o contraste está acessível para o usuário, mas mantenha o visual vibrante com tons saturados.
