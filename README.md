# Sistema TechOS
Gestão de Ordens de Serviço - TechServices

- **Estudante:** Samella Silva
- **Instituição:** SENAI Belo Jardim — Curso Técnico em Desenvolvimento de Sistemas
- **Docente:** Ryan Oliveira

## Arquitetura do Sistema
O TechOS segue uma arquitetura cliente-servidor RESTful em 3 camadas:
- **Frontend (Cliente):** HTML5, CSS3 e JavaScript enviando requisições HTTP/JSON (`GET`, `POST`, `PUT`, `DELETE`).
- **Backend (Servidor/API):** Node.js ou PHP validando regras de negócio.
- **Banco de Dados:** MySQL Server / Workbench (via XAMPP, porta 3306) utilizando SQL/TCP.

![Diagrama de Arquitetura TechOS](docs/arquitetura-techos.png)
