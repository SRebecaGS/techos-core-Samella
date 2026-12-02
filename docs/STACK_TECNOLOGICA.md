# Seleção de Stack Tecnológica — TechOS

## Comparativo: Node.js + Express vs. PHP 8 + XAMPP

| Critério | Node.js + Express | PHP 8 + XAMPP |
| :--- | :--- | :--- |
| Tipagem e Ecossistema de Pacotes | JavaScript/ES6+ com **NPM** (`express`, `mysql2`, `dotenv`, `bcryptjs`, `jsonwebtoken`, `cors`). | PHP 8 com **Composer** (`firebase/php-jwt`, `vlucas/phpdotenv`) e suporte nativo a PDO. |
| Modelo de Execução | Event Loop assíncrono (I/O não bloqueante), muito adequado para APIs JSON e alta concorrência. | Request/Response via Apache no XAMPP, simples de configurar em ambiente local/hospedagem PHP. |
| Integração JSON e MySQL Workbench | JSON nativo em todo o fluxo (frontend JS e backend JS) conectado ao MySQL via `mysql2` (porta 3306). | `json_encode`/`json_decode` e `PDO` ou `mysqli` integrados ao MySQL Server / Workbench (porta 3306). |

## Decisão Oficial e Vínculo com os RNFs
- **Stack escolhida:** **Node.js + Express** no backend integrado a **HTML5, CSS3 e JavaScript** no frontend e **MySQL** (via XAMPP / MySQL Workbench) no banco de dados.
- **Justificativa vinculada aos RNFs:** O modelo assíncrono do Node.js ajuda a atender o **RNF01** (resposta em até 250ms sob requisições simultâneas), enquanto pacotes consolidados como `bcryptjs` e `jsonwebtoken` apoiam diretamente o **RNF02** e o **RNF03**, e consultas parametrizadas atendem o **RNF08**.
