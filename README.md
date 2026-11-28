# Kantovitz Garage

Loja virtual de peças automotivas de performance (turbo, suspensão, freios, remap), feita em PHP e MySQL como projeto da faculdade de Análise e Desenvolvimento de Sistemas (Claretiano).

O cliente cria uma conta, navega pelos produtos, monta o carrinho e finaliza o pedido, que fica gravado no banco. Há também telas para cadastrar, consultar e alterar produtos e clientes.

## Funcionalidades

- **Conta de cliente:** cadastro e login, com senha guardada criptografada (`password_hash` / `password_verify`) e sessão em PHP
- **Catálogo:** produtos carregados do banco MySQL, com página de detalhes
- **Carrinho:** itens guardados no navegador (`localStorage`), contador no menu e opção de remover itens
- **Finalizar pedido:** grava o pedido e cada item com quantidade e preço de venda nas tabelas `pedido` e `detalhes`
- **Gestão de produtos:** cadastro com upload de imagem (valida formato e tamanho), consulta e alteração
- **Gestão de clientes:** busca por nome ou e-mail e alteração de dados
- **Páginas institucionais:** Home, Quem Somos e Contato, com menu responsivo

## Tecnologias

- PHP (com `mysqli`)
- MySQL
- HTML, CSS e JavaScript

## Banco de dados

O script [`banco.sql`](banco.sql) cria o banco `kantovitz_garage` com quatro tabelas e já insere sete produtos de exemplo.

```
cliente (codcli, nome, email, senha)
   │ 1
   │
   │ N
pedido (codped, data, codcliente)
   │ 1
   │
   │ N
detalhes (codped, codprod, qtde, precovenda)
   │ N
   │
   │ 1
produto (codprod, nome, descricao, preco, imagem)
```

`detalhes` liga cada pedido aos produtos comprados. O preço é copiado no momento da compra (`precovenda`), então mudar o preço de um produto depois não altera pedidos antigos.

## Como rodar

1. Instale o [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL) e o MySQL Workbench, ou use outro ambiente com PHP e MySQL.
2. Copie a pasta do projeto para `htdocs` (no XAMPP, `C:\xampp\htdocs\kantovitz-garage`).
3. Abra o MySQL Workbench e execute o arquivo `banco.sql`.
4. Em `conexao.php`, ajuste usuário e senha do seu MySQL.
5. Inicie o Apache e o MySQL no XAMPP e acesse `http://localhost/kantovitz-garage/`.

## Estrutura

```
index.html, quem-somos.html, contato.html   páginas institucionais
produtos.php, detalhes_*.html                catálogo e detalhes
carrinho.php                                  carrinho e gravação do pedido
conta.php                                     cadastro e login
cadastro_produto.php, consulta_produto.php,
alterar_produto.php                           gestão de produtos
consulta_cliente.php, alterar_cliente.php     gestão de clientes
conexao.php                                   conexão com o MySQL e sessão
banco.sql                                     criação do banco e dados iniciais
css/, js/, IMAGENS/                           estilos, scripts e imagens
```

## O que aprendi

- Modelar um banco relacional com chaves estrangeiras e uma tabela de itens de pedido
- Guardar senhas com hash em vez de texto puro
- Usar sessão em PHP para manter o cliente logado
- Fazer upload de arquivos validando formato e tamanho
- Passar dados do PHP para o JavaScript e do navegador de volta para o servidor

## Próximos passos

- Trocar as consultas montadas com texto por *prepared statements*, para proteger contra SQL injection
- Restringir as telas de gestão a um usuário administrador
- Mostrar o histórico de pedidos na conta do cliente

---

Feito por **Lucas Kantovitz Francisco** · [LinkedIn](https://www.linkedin.com/in/lucaskantovitz) · [GitHub](https://github.com/LucasKantovitz)
