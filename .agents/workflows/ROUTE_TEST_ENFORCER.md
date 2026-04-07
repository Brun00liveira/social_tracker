# 🧪 Workflow de Garantia de Testes (Route-Test-Enforcer)

Este workflow garante que toda nova rota ou funcionalidade criada no **Social Tracker** tenha cobertura de testes automatizados e que estes sejam validados antes de qualquer commit/push.

---

## 📋 Regras de Verificação (MANDATÓRIO)
Antes de finalizar qualquer tarefa de criação de rotas ou controladores:

1.  **Mapear Rotas**: Liste todas as rotas novas adicionadas no `routes/web.php` ou `routes/api.php`.
2.  **Identificar Teste**: Localize o arquivo correspondente em `tests/Feature/`. Caso não exista, crie um usando:
    ```powershell
    php artisan make:test {Name}Test --phpunit
    ```
3.  **Cobertura Mínima**: Cada rota deve ter pelo menos um teste de "Sucesso (200 OK)" e um de "Falha (Ex: 401 ou 422)".
4.  **Execução em Lote**: Rode todos os testes relacionados para garantir que não houve regressão:
    ```powershell
    php artisan test --compact --filter {Namespace}
    ```

---

## 🚀 Automação (CI/CD)
O sistema está configurado com **GitHub Actions** (`.github/workflows/laravel-tests.yml`) que executa automaticamente:
- `composer install` & `npm install`
- Migrações (em DB MySQL de teste)
- **Execução total da suíte de testes (PHPUnit)**

> [!CAUTION]
> Bloqueio de Merge: O GitHub está configurado para não permitir o merge caso o workflow de testes falhe.

---

## 🛠️ Como Auditar Rotas Sem Teste
Sempre que o usuário pedir auditoria, use:
```powershell
php artisan route:list --path=api
```
E compare com a lista de arquivos em `./tests/Feature`.
