# Requisitos Não Funcionais (RNF) — TechOS

- **RNF01 [Desempenho — Eficiência de Desempenho]:** Os endpoints da API REST devem responder em até **250ms** sob carga de **50 requisições simultâneas**.
- **RNF02 [Segurança — OWASP / Autenticação]:** As senhas dos usuários devem ser armazenadas com hash criptográfico (`bcrypt` ou `password_hash`) com fator de custo **>= 10**.
- **RNF03 [Segurança — Controle de Acesso JWT]:** Rotas privadas do sistema devem exigir token `Bearer JWT` válido com tempo de expiração de **8 horas**.
- **RNF04 [Usabilidade — Acessibilidade WCAG 2.1]:** As telas web devem ter taxa de contraste mínima de **4.5:1** para textos e navegação completa via teclado (`Tab` / `Enter`).
- **RNF05 [Confiabilidade — Disponibilidade]:** O sistema em produção deve manter disponibilidade mínima de **99%** ao longo do mês e responder com códigos HTTP semânticos em caso de erro.
- **RNF06 [Manutenibilidade — Modularidade]:** O código em `src/` deve seguir arquitetura em camadas (MVC), com funções curtas e padronização de nomenclatura (`PascalCase` para classes e `camelCase` para variáveis/funções).
- **RNF07 [Portabilidade — Responsividade]:** As interfaces web devem se adaptar sem barra de rolagem horizontal em telas de **375px** (mobile) até **1920px** (desktop).
- **RNF08 [Segurança — Integridade de Dados SQL]:** Todas as consultas ao banco MySQL devem usar instruções preparadas / consultas parametrizadas e transações (`COMMIT` / `ROLLBACK`) nas operações críticas.
