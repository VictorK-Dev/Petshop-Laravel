# PetSpace — integração de cadastro e login

Este pacote contém as alterações feitas nas Views, rotas, Controllers e configuração para integrar os formulários de cadastro e login ao Laravel.

## Fluxos implementados

### Cliente
- Cadastro público pela página `/cadastro`.
- Campos: nome, email, telefone, senha e confirmação.
- Validação de email único na tabela `clients`.
- Senha armazenada com hash.
- Login pela aba Cliente na página `/login`.
- Sessão manual com `cliente_id`, `cliente_nome`, `cliente_email` e `auth_tipo=cliente`.
- Redirecionamento para `cliente.index`.

### Funcionário
- Cadastro pela página compartilhada `/cadastro`, selecionando Funcionário.
- O cadastro exige um código de convite para não permitir que qualquer visitante crie uma conta de funcionário.
- Login pela aba Funcionário na página `/login`.
- Sessão manual com `funcionario_id`, `funcionario_nome`, `funcionario_email` e `auth_tipo=funcionario`.
- Redirecionamento para `admin.index`.

## Configuração obrigatória para cadastro de funcionário

No `.env`, defina um código forte, conhecido apenas pela administração:

```env
EMPLOYEE_REGISTRATION_CODE=coloque-aqui-um-codigo-forte-e-aleatorio
```

Depois execute:

```bash
php artisan config:clear
```

Se não houver código configurado, o cadastro de funcionário será recusado. Isso é intencional: não é seguro deixar qualquer visitante criar uma conta com acesso administrativo.

## Estrutura esperada do banco

O ZIP original não continha migrations nem dump do banco. Portanto, confira se as tabelas já existem com estes campos:

### `clients`
- `id`
- `name`
- `email` (único)
- `cellphone`
- `password`
- timestamps (`created_at`, `updated_at`), se o Model estiver usando timestamps

### `employees`
- `id`
- `name`
- `email` (único)
- `cellphone`
- `password`
- timestamps (`created_at`, `updated_at`), se o Model estiver usando timestamps

O Model `Client` já aponta explicitamente para `clients`. O Model `Employee` usa a convenção do Laravel e espera a tabela `employees`.

Se o nome real da coluna de telefone for `telefone`, em vez de `cellphone`, ajuste o mapeamento no Controller ou o nome da coluna para corresponder ao Model/banco.

## Alterações relevantes

- Removido `Content-Security-Policy: form-action 'none'` das Views de cadastro e login. Essa política bloqueava o envio dos formulários.
- Cadastro compartilhado agora escolhe a rota de cliente ou funcionário.
- Adicionado campo de código de convite para o cadastro de funcionário.
- Login de funcionário agora usa rota POST real, `@csrf` e não é mais interceptado por `data-preview-form`.
- Mensagens de erro de login usam error bags separados para que a mensagem apareça na aba correta.
- As abas de login reabrem automaticamente no tipo de conta que apresentou erro.
- As sessões de cliente e funcionário usam chaves diferentes.

## Rotas de autenticação

- `GET /cadastro` — `cadastro`
- `POST /cadastro/cliente` — `cliente.cadastro.processar`
- `POST /cadastro/funcionario` — `funcionario.cadastro.processar`
- `GET /login` — `login`
- `POST /cliente/login` — `cliente.login.processar`
- `POST /funcionario/login` — `funcionario.login.processar`

Confira com:

```bash
php artisan route:list
```

## Observação importante sobre proteção das páginas

Esta implementação grava a identidade na sessão, mas as rotas de `/cliente/*` e `/admin/*` ainda precisam de middleware para impedir acesso direto sem autenticação e para impedir que um cliente entre na área administrativa. O ZIP original não continha a configuração de middleware (`bootstrap/app.php` ou `app/Http/Kernel.php`), então não alterei essa parte automaticamente.

Para produção, recomendo migrar a autenticação manual para guards do Laravel e aplicar middleware por tipo de usuário. Também implemente logout que invalide a sessão.
