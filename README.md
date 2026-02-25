## 📋 Visão Geral

Este é um framework PHP pessoal que estou desenvolvendo no meu tempo livre, possui um querybuilder,roteamento simples no momento. O projeto utiliza **PSR-4 autoloading** via Composer e segue padrões de arquitetura MVC.



## 🎯 Componentes Principais

### 1. **Roteamento** (Routes.php)

Sistema de roteamento que mapeia URLs para controladores e ações.

**Características:**
- Suporte para requisições GET e POST
- Mapeamento de rotas para ações de controladores
- Suporte a middlewares (opcional)
- Tratamento automático de erros 404

**Exemplo de uso:**
```php
$routes = [
    'GET' => [
        "/test" => [
            "class" => TestController::class,
            "action" => "testHello",
            "middleware" => null
        ]
    ]
];
```

### 2. **Query Builder** (QueryBuilder.php)

Construtor fluente de consultas SQL com proteção contra injeção SQL.

**Métodos disponíveis:**

| Método | Descrição |
|--------|-----------|
| `select(table, columns)` | Define SELECT |
| `where(column, value, operator)` | Adiciona WHERE |
| `andWhere(column, value, operator)` | Adiciona AND WHERE |
| `insert(table, columns, values)` | Define INSERT |
| `update(table, columns, values)` | Define UPDATE |
| `delete(table)` | Define DELETE |
| `get()` | Executa e retorna resultados |
| `execute()` | Executa e retorna linhas afetadas |

**Operadores permitidos:** `=`, `!=`, `>`, `<`, `<=`, `>=`, `LIKE`

**Exemplo:**
```php
$query = new QueryBuilder();
$results = $query
    ->select('users', ['id', 'name'])
    ->where('age', 18, '>=')
    ->andWhere('status', 'active')
    ->get();
```

### 3. **Banco de Dados** (Database.php)

Gerenciador de conexão PostgreSQL com PDO.

**Credenciais atual:**
- Host: `localhost`
- Database: `teste`
- Usuário: `usuario`
- Senha: `senha`

⚠️ **Aviso de segurança:** Credenciais estão hardcoded. Considere usar variáveis de ambiente.

### 4. **Modelos** (Users.php)

Classe base para modelos que herdam da camada de banco de dados.

### 5. **Controladores** (TestController.php)

Controladores que processam requisições e retornam respostas.

---

## 🚀 Como Começar

1. **Instale as dependências:**
   ```bash
   composer install
2. **Conecte-se ao banco de dados**
3. **Execute o comando em cmd:**
   ```bash
   composer php run-test
    
5. **Acessa a aplicação em `http://localhost:8000`**

### Adicionar Nova Rota

1. Crie um método no controlador:
```php
function minhaAcao() {
    echo 'Resposta';
}
```

2. Registre a rota em Routes.php:
```php
'GET' => [
    "/minha-rota" => [
        "class" => MeuController::class,
        "action" => "minhaAcao",
        "middleware" => null
    ]
]
```

---

## 📦 Configuração Composer

O composer.json define:

- **PSR-4 Autoloading:**
  - App → app
  - Utils → utils
  - Routes → routes
  - Config → config

---

## ⚙️ Fluxo de Requisição

```
1. cliente envia requisição HTTP
        ↓
2. [public/index.php](public/index.php) carrega o autoload
        ↓
3. [routes/Routes.php](routes/Routes.php) processa a requisição
        ↓
4. Controlador executa ação
        ↓
5. Resposta retorna para cliente
```

---

## 🔒 Segurança

✅ **Proteção contra injeção SQL:** Uso de prepared statements no QueryBuilder

⚠️ **Melhorias necessárias:**
- Validação de entrada
- CSRF protection
- Rate limiting
- Variáveis de ambiente para credenciais

---

## 📝 Notas

- Content-Type padrão configurado como `text/json`
- Todas as respostas 404 retornam mensagens descritivas
- Sistema modular e facilmente extensível


