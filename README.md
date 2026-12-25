. Padaria Pão Dourado

Site de padaria desenvolvido em PHP (PDO) com PostgreSQL e CSS, voltado para exibir produtos,
galeria e páginas de detalhes alimentadas diretamente por banco de dados.

.. O que o projeto faz

A aplicação organiza o catálogo da Padaria Pão Dourado de forma dinâmica em vez de depender apenas de HTML estático. 
As páginas consultam o banco PostgreSQL para buscar informações dos itens (como nome, preço, descrição, ingredientes e imagens) e renderizar o conteúdo na tela,
mantendo a separação visual por meio de CSS.

.. Estrutura dos arquivos

(padaria).php: página principal do site.
galeria.php: visualização em galeria dos itens da padaria.
produto.php: tela de detalhes carregada por ID do produto.
estilo.css: folhas de estilo responsáveis pelo layout e aparência.
imag2/: diretório com as imagens dos produtos.
conexao.php: configuração local de conexão com o banco (fora do controle de versão via .gitignore).

.. Integração com o banco de dados

O sistema utiliza PostgreSQL via PDO para estruturar os dados da loja,
relacionando os registros de produtos às respectivas mídias. A consulta dinâmica permite atualizar preços, 
textos e caminhos de imagem no banco sem reescrever todas as páginas HTML.

..Execução local

1. Certifique se de que o serviço do PostgreSQL está em execução.
2. Configure o arquivo conexao.php com os dados do seu ambiente local.
3. Abra o terminal na pasta do projeto e inicie o servidor embutido do PHP com php -S localhost:8000.
4. Acesse (padaria).php no navegador.

.. Observação de repositório

Este repositório mantém o código fonte, a estrutura do projeto e o histórico de versões no GitHub. 
Como o GitHub não executa PHP nem hospeda instâncias do PostgreSQL, a execução completa do site ocorre localmente ou
em um ambiente de hospedagem compatível com essa pilha.
