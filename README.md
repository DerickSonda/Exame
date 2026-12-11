# ♻️ EcoPonto — Sistema de Gestão de Coleta Seletiva

Aplicação base desenvolvida em **Laravel 12** + **SQLite** para a avaliação prática de recuperação da disciplina de **Desenvolvimento de Sistemas Web**.

---

## Como executar o projeto localmente

Siga os passos abaixo no terminal após criar seu repositório a partir deste template e cloná-lo na sua máquina:

1. **Instale as dependências do PHP:**
```bash
   composer install

```

2. **Configure o arquivo de ambiente e gere a chave da aplicação:**
```bash
cp .env.example .env
php artisan key:generate

```

3. **Crie as tabelas e popule o banco de dados SQLite:**
```bash
php artisan migrate --seed

```

*(Caso o terminal pergunte se deseja criar o arquivo `database.sqlite`, digite `yes` ou pressione `Enter`).*
4. **Inicie o servidor local:**
```bash
php artisan serve

```

Acesse no navegador: **http://127.0.0.1:8000**


## Documentação da Evolução

### 1. Requisitos Funcionais (RF)

RF01: O sistema deve permitir que o cidadão registre um descarte, informando o ponto de coleta, o seu nome e o peso em kg
RF02: O sistema deve mostrar na listagem o total de resíduos arrecadados (kg) em cada ponto de coleta.

### 2. Regra de Negócio (RN)

RN01: Não pode registrar descarte em um ponto de coleta que está inativo.

### 3. Diagrama Entidade-Relacionamento (DER)

Um ponto de coleta pode ter vários descartes, e cada descarte pertence a um ponto de coleta (1:N).

mermaid
merDiagrama
    PONTO_COLETA {
        int id PK
        string nome
        string bairro
        string tipo_residuo
        boolean ativo
    }

    DESCARTE {
        int id PK
        int ponto_coleta_id FK
        string cidadao_nome
        decimal peso_kg
        datetime created_at
        datetime updated_at
    }

    PONTO_COLETA ||--o DESCARTE : possui


