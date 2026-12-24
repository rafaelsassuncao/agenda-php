# Agenda de contatos em PHP

Projeto de estudo: cadastro, listagem, edição e exclusão de contatos (CRUD) com PHP, PDO e MySQL. Usa consultas preparadas e escapa os dados antes de mostrá-los.

## Como rodar

1. Crie o banco no MySQL:

```sql
CREATE DATABASE agenda;
USE agenda;
CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  observation TEXT
);
```

2. Ajuste usuário e senha em `config/connection.php`, se necessário.
3. Na pasta do projeto, execute `php -S localhost:8000` e abra http://localhost:8000.
