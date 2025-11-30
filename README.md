# Sistema de Autenticação de Usuários

Sistema web completo de autenticação de usuários desenvolvido em PHP (backend) com MySQL e HTML/CSS/JavaScript (frontend).

## 🚀 Funcionalidades

- ✅ **Cadastro de Usuários**: Inclusão de novos usuários com validação completa
- ✅ **Login Seguro**: Autenticação com verificação de senha HASH
- ✅ **Controle de Sessão**: Uso de sessões PHP para manter o estado de login
- ✅ **Logout**: Encerramento seguro da sessão
- ✅ **Recuperação de Senha**: Sistema de recuperação via pergunta de segurança
- ✅ **Edição de Perfil**: Alteração de nome, e-mail e senha
- ✅ **Segurança**: 
  - Limite de tentativas de login (proteção contra brute force)
  - Prepared Statements (proteção contra SQL Injection)
  - Senhas armazenadas com password_hash()
- ✅ **Validação Frontend**: Validação JavaScript para melhor UX
- ✅ **Interface Moderna**: Design responsivo e moderno

## 📋 Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Servidor web (Apache/Nginx) ou PHP built-in server

## 🔧 Instalação

1. **Clone ou baixe o projeto**

2. **Configure o banco de dados:**
   - Execute o script `database.sql` no seu MySQL para criar o banco de dados e a tabela necessária
   - Ou importe o arquivo via phpMyAdmin

3. **Configure as credenciais do banco:**
   - Edite o arquivo `config.php`
   - Ajuste as constantes:
     ```php
     define('DB_SERVER', 'localhost');
     define('DB_USERNAME', 'seu_usuario');
     define('DB_PASSWORD', 'sua_senha');
     define('DB_NAME', 'sistema_auth');
     ```

4. **Inicie o servidor:**
   ```bash
   php -S localhost:8000
   ```

5. **Acesse no navegador:**
   - http://localhost:8000/cadastro.php (para criar uma conta)
   - http://localhost:8000/login.php (para fazer login)

## 📁 Estrutura do Projeto

```
.
├── config.php              # Configurações do banco de dados
├── cadastro.php            # Página de cadastro de usuários
├── login.php               # Página de login
├── welcome.php             # Dashboard (página protegida)
├── logout.php              # Encerramento de sessão
├── recuperacao.php         # Recuperação de senha
├── perfil.php              # Edição de perfil
├── style.css               # Estilos gerais
├── form_style.css          # Estilos de formulários
├── database.sql            # Script SQL para criar o banco
└── README.md               # Este arquivo
```

## 🔐 Segurança Implementada

1. **Prepared Statements**: Todas as consultas SQL usam prepared statements para prevenir SQL Injection
2. **Password Hashing**: Senhas armazenadas com `password_hash()` e verificadas com `password_verify()`
3. **Limite de Tentativas**: Sistema bloqueia a conta após 3 tentativas falhas (configurável em `config.php`)
4. **Validação Dupla**: Validação tanto no frontend (JavaScript) quanto no backend (PHP)
5. **Sessões Seguras**: Uso adequado de sessões PHP para controle de autenticação

## 🎨 Recursos de Interface

- Design moderno com gradientes
- Layout responsivo (mobile-friendly)
- Mensagens de erro e sucesso bem destacadas
- Validação em tempo real nos formulários
- Feedback visual para o usuário

## 📝 Notas Importantes

- As credenciais do banco de dados devem ser ajustadas no arquivo `config.php`
- O sistema de recuperação de senha utiliza pergunta de segurança (não envia e-mail)
- Para produção, considere implementar:
  - Envio de e-mail real para recuperação de senha
  - CSRF tokens
  - Rate limiting mais robusto
  - Logs de segurança

## 👤 Autor

Sistema desenvolvido para avaliação técnica.

## 📄 Licença

Este projeto é de uso educacional.

