# 📚 Estante — Biblioteca Pessoal

Sistema web desenvolvido para gerenciamento de uma biblioteca pessoal, permitindo cadastrar, consultar, editar e inativar livros.

Projeto final das unidades curriculares UC12 e UC13 do curso Técnico em Desenvolvimento de Sistemas do SENAC.

## 🚀 Tecnologias utilizadas

- HTML5
- CSS3
- PHP
- MySQL
- MySQLi Procedural
- Visual Studio Code

## ⚙️ Funcionalidades

- ✅ Login e logout de usuários
- ✅ Controle de sessões
- ✅ Proteção de páginas internas
- ✅ Cadastro de livros
- ✅ Listagem de livros ativos
- ✅ Edição de registros
- ✅ Inativação de livros
- ✅ Busca por título
- ✅ Validação de formulários
- ✅ Interface responsiva

## 📖 Cadastro de livros

O sistema permite cadastrar as seguintes informações:

- Título
- Autor
- Gênero literário
- Número de páginas
- Data de entrada
- Status de atividade

## 🗄️ Banco de dados

O banco de dados possui três tabelas relacionadas ao funcionamento do sistema.

| Tabela | Descrição |
|--------|-----------|
| usuarios | Armazena os usuários do sistema |
| livros | Armazena os livros cadastrados |
| generos | Armazena os gêneros literários |

Nome do banco: `estante_uc12`

O script de criação está disponível no arquivo `banco_livro.sql`.

## 💻 Como executar o projeto

### Pré-requisitos

- PHP instalado
- MySQL instalado e em execução
- Extensão MySQLi habilitada

### 1. Clonar o repositório

```bash
git clone https://github.com/HenriqueRTDEV/Biblioteca_pessoal.git
```

### 2. Acessar a pasta do projeto

```bash
cd Biblioteca_pessoal
```

### 3. Configurar o banco de dados

Confira as configurações do arquivo `conexao.php`.

Por padrão, o sistema utiliza:

- Servidor: 127.0.0.1
- Usuário: root
- Senha: vazia
- Porta: 3306

O banco será criado automaticamente na primeira tentativa de login, desde que o usuário possua as permissões necessárias.

### 4. Iniciar o servidor PHP

Execute no terminal do VS Code:

```bash
php -S localhost:8000
```

### 5. Acessar o sistema

Abra no navegador:

http://localhost:8000

## 🔑 Credenciais de teste

| Login | Senha |
|-------|-------|
| henrique | Estante27 |

## 📂 Estrutura do projeto

| Arquivo | Responsabilidade |
|---------|------------------|
| index.php | Tela de login |
| autenticar.php | Autenticação do usuário |
| conexao.php | Conexão com o banco de dados |
| protege.php | Proteção das páginas internas |
| sair.php | Encerramento da sessão |
| livro_listar.php | Listagem e pesquisa de livros |
| livro_form.php | Formulário de cadastro e edição |
| livro_salvar.php | Inserção e atualização de registros |
| livro_inativar.php | Inativação de livros |
| estilo.css | Estilização das páginas |
| banco_livro.sql | Estrutura do banco de dados |

## 🔒 Segurança

- Senhas armazenadas utilizando hash.
- Autenticação com password_verify().
- Consultas utilizando Prepared Statements.
- Proteção de páginas através de sessões PHP.
- Validação de dados no servidor.
- Proteção contra CSRF nos formulários internos.
- Inativação de registros sem exclusão definitiva.

## 🎓 Objetivo acadêmico

Aplicar os conhecimentos adquiridos durante as unidades curriculares UC12 e UC13, envolvendo desenvolvimento web, programação estruturada, integração com banco de dados e implementação de operações CRUD.

## 👨‍💻 Autor

**Henrique Pereira**

- GitHub: [HenriqueRTDEV](https://github.com/HenriqueRTDEV)
- Curso: Técnico em Desenvolvimento de Sistemas
- Instituição: SENAC
- Ano: 2026

---

📚 Projeto desenvolvido para fins acadêmicos.
