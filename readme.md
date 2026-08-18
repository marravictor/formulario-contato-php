# Formulário PHP - Mini Desafio

Formulário funcional em HTML + PHP, desenvolvido como parte do Desafio Profissional Inicial (Autonomia Assistida).

## 📋 Sobre o projeto

O `index.php` contém:
- Um formulário HTML com 3 campos (`nome`, `email`);
- Envio dos dados via **POST**;
- Recebimento e exibição dos dados na mesma página, usando `$_GET`;
- Código comentado explicando o caminho da informação (form → POST → PHP → tela).

## ⚙️ Como executar

PHP não roda abrindo o arquivo direto no navegador (duplo clique) nem em serviços como GitHub Pages, que só servem HTML/CSS/JS estático. É necessário um servidor com suporte a PHP. Escolha uma das opções abaixo:

### Opção 1: Servidor embutido do PHP (mais simples)

1. Tenha o PHP instalado ([php.net/downloads](https://www.php.net/downloads)).
2. Abra o terminal do VS Code na pasta do projeto.
3. Rode:
   ```bash
   php -S localhost:8000
   ```
4. Acesse no navegador: `http://localhost:8000/index.php`

## ✅ Requisitos atendidos

- [x] Formulário HTML funcional
- [x] Uso de POST
- [x] Pelo menos 3 campos
- [x] Página PHP recebendo e exibindo os dados
- [x] Código comentado e organizado