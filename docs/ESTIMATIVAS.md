# Estimativas Técnicas e Planejamento de Sprints — TechOS

Escala de Story Points (Fibonacci): **1, 2, 3, 5, 8, 13**.

| ID | História de Usuário | Story Points | Sprint Alvo | Justificativa Técnica |
| :--- | :--- | :---: | :---: | :--- |
| US01 | Login e Autenticação | 8 | Sprint 3 | Envolve hash de senha (`bcrypt`), emissão/validação de token JWT e middleware de proteção de rotas. |
| US02 | Cadastro e Gestão de Clientes | 3 | Sprint 2 / 3 | CRUD com validações de campos, máscara de telefone/documento e integração com API. |
| US03 | Cadastro e Gestão de Equipamentos | 3 | Sprint 2 / 3 | CRUD vinculado a cliente (`cliente_id`) e número de série único com validações. |
| US04 | Abertura de Ordem de Serviço | 5 | Sprint 3 | Validação de cliente/equipamento, geração de status inicial `ABERTA` e retorno HTTP `201`. |
| US05 | Atualização de Status da OS | 5 | Sprint 3 / 4 | Regras de transição de status (`ABERTA`, `EM_ANDAMENTO`, `CONCLUIDA`) e transação ao concluir. |
| US06 | Relatório e Filtros de OS | 5 | Sprint 3 / 4 | Consulta com filtros por status/período, índices no banco e exibição consolidada. |
