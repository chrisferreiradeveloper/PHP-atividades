# Testes do Portal do Aluno

| Cenário | Resultado |
|---|---|
| 1 - Primeiro acesso (index.php) | OK - cabeçalho, menu e rodapé aparecem |
| 2 - Nome vazio | OK - "O nome é obrigatório." |
| 3 - E-mail inválido | OK - "Informe um e-mail válido." e campos continuam preenchidos |
| 4 - Idade igual a 0 | OK - mensagem de erro |
| 5 - Ana Souza / ana@senac.br / 22 | OK - "Cadastro realizado com sucesso!" e dados na página de resultado |
| 6 - Atualizar resultado.php | OK - dados continuam, mensagem não aparece mais |
| 7 - Logout | OK - resultado mostra "Nenhum aluno cadastrado." |
| 8 - Nome `<h1>Ana</h1>` | OK - exibido como texto |
| 9 - Preservação de dados | OK - nome e idade mantidos após erro de e-mail |
