# Lan House Nitro Cyber — Catálogo Web

Protótipo de site para a **Lan House Nitro Cyber**, de Campo Belo (MG). O sistema funciona como um catálogo de produtos com preços, promoções e parcelamento, e leva o cliente direto ao contato do vendedor quando ele tem interesse em comprar. Também conta com área administrativa para gerenciar produtos e usuários.

Trabalho desenvolvido para a disciplina de **Programação Web**, no **IFMG – Campus Bambuí**, sob orientação do professor **Ciniro Aparecido Leite Nametala**.

## Integrantes

- Gabriel Lucas Almeida Moreira
- Maria Eduarda Saldanha Alves

## Tecnologias

- **PHP** (sessões, controle de acesso e acesso ao banco)
- **MySQL**, gerenciado pelo **phpMyAdmin**
- **HTML** e **CSS** (layout responsivo, sem framework)
- **JavaScript** com [Cropper.js](https://github.com/fengyuanchen/cropperjs) para recortar a imagem do produto
- **Font Awesome** e **Bootstrap Icons** para os ícones

## Funcionalidades

### Para todos os visitantes

- Página inicial com banner, lista de produtos e lista de promoções.
- Página de detalhes do produto, com nome, preço, preço promocional (quando houver), parcelas e estoque.
- Botão de interesse, que abre o WhatsApp da Lan House com o nome do produto já escrito na mensagem.
- Rodapé com contato, formas de pagamento, Instagram da loja e mapa de localização.

### Produtos

- Cadastro com nome, descrição, preço, preço promocional (opcional), categoria, estoque e imagem.
- Opção de aplicar ou não o preço promocional no cartão.
- Máximo de parcelas no cartão (de 1 a 12); o valor da parcela é calculado automaticamente.
- Recorte da imagem antes do envio.

### Usuário comum

- Cadastro com nome completo, foto de perfil, telefone, cidade, endereço, e-mail e senha.
- Login por **e-mail e senha**.
- Edição do próprio perfil.
- Não tem acesso a nenhuma área administrativa.

### Funcionário

- Acesso apenas à área de **gerenciar produtos**.
- Consegue cadastrar produtos e ver a lista de produtos cadastrados.

### Administrador

- Cadastra e gerencia produtos.
- Edita o perfil dos usuários e pode removê-los.
- Tem uma lista de funcionários, que pode editar e remover.
- É o **único** que pode cadastrar funcionários.
- Não pode excluir a própria conta.

## Regras de acesso e segurança

- As páginas administrativas verificam o tipo do usuário na sessão. Quem não tem permissão, ou não está logado, é redirecionado para a página inicial, **mesmo digitando o endereço da página direto na URL**.
- A conta de administrador é cadastrada previamente **no banco de dados**. Não existe nenhuma forma de criar um administrador pelo próprio site.
- As senhas são salvas **criptografadas** no banco de dados, e nunca em texto puro.

## Estrutura do projeto

```
lan-house-nitro-cyber/
├── controller/   classes de apoio (conexão com o banco, arquivos e controles HTML)
│   ├── clsArquivo.php
│   ├── clsConexao.php
│   └── clsControlesHTML.php
├── css/          estilos de cada página
├── db/           script do banco de dados
│   └── bd_nitro_cyber.sql
├── images/       logo, banner e favicon do site
├── js/           scripts
│   ├── cropper.js          recorte da imagem
│   └── visualizarSenha.js  mostrar/ocultar senha
├── model/        classes de dados e regras (cadastro, login, logout, produto, usuário, exclusão de perfil)
├── view/         telas do sistema (PHP + HTML)
│   ├── img/                imagens enviadas: produtos, usuários, administrador e funcionários
│   ├── initialPage.php
│   ├── loginPage.php
│   ├── frmNovoCadastro.php
│   ├── profilePage.php
│   ├── editarPerfil.php
│   ├── frmdetalheProduto.php
│   ├── frmNovoProduto.php
│   ├── frmEditarProduto.php
│   ├── frmListaProduto.php
│   ├── frmListaCadastro.php
│   ├── frmNovoFuncionario.php
│   ├── frmListaFuncionario.php
│   └── ... arquivos *_processa.php (recebem os formulários)
├── AnaliseDeRequisitos_LanHouse.pdf
├── index.php
└── README.md
```

## Como executar

1. Instale um servidor local com PHP e MySQL, como o **XAMPP**.
2. Copie a pasta do projeto para a pasta do servidor (`htdocs`, no XAMPP).
3. Inicie o **Apache** e o **MySQL**.
4. No **phpMyAdmin** (`http://localhost/phpmyadmin`), crie um banco de dados com o nome **`bd_nitro_cyber`**.
5. Com o banco `bd_nitro_cyber` selecionado, abra a aba **Importar** e importe o arquivo `.sql` que está na pasta `db`.
6. Confira os dados de conexão em `controller/clsConexao.php` (servidor, usuário, senha e nome do banco).
7. Cadastre o administrador diretamente na tabela de usuários, com a senha já criptografada.
8. Acesse `http://localhost/<nome-da-pasta>/view/initialPage.php`.

## Documentação

O levantamento de requisitos do sistema (requisitos funcionais, não funcionais e regras de negócio) está no documento *Análise de Requisitos – Sistema Web da Lan House Nitro Cyber* (versão 0.0, setembro de 2026).

## Melhorias futuras

Previstas no documento de requisitos, fora do escopo desta versão:

- gerenciamento de banners promocionais pelo administrador;
- controle de estoque com atualização da disponibilidade;
- histórico de preços;
- gerenciamento de pedidos e integração com pagamentos;
- notificações sobre promoções e novidades;
- relatórios na área administrativa.

## Observações

- O projeto é um **protótipo** feito para fins acadêmicos.
- As imagens enviadas pelo site (produtos e fotos de perfil de usuários, administrador e funcionários) ficam salvas na pasta `view/img`, que precisa existir no projeto.
- O contato do vendedor (WhatsApp) e os demais dados da loja são os da Lan House Nitro Cyber.