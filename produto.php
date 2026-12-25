<?php
require_once 'conexão.php';

try {
    $pdo = new PDO("pgsql:host=$host;port=$porta;dbname=$banco", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
   echo "Erro ao conectar: " . $e->getMessage();
}

$id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id || $id<=0){
    http_response_code(400);
    exit('Produto inválido.');
}
$stmt = $pdo->prepare("select nome,preco,ingrediente,descricao FROM produtos where id = :id");
$stmt->execute([':id' => $id]);
$produtos = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$produtos){
     http_response_code(404);
     exit('Produto não encontrado.');

}

$stmt = $pdo->prepare("SELECT img, nome FROM imagens WHERE produto_id = :produto_id LIMIT 1");
$stmt->execute(['produto_id' => $id]);
$IMAGENS = $stmt->fetch(PDO::FETCH_ASSOC);







?>




<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <title><?= htmlspecialchars($produtos['nome']) ?> - Padaria</title>
        <link rel="stylesheet" type="text/css" href=".css">
    </head>
    <body>
        <div id="div1">
            <a href="(padaria).php"class="menu1">Pão Dourado</a>
			<a href="(padaria).php#identificador" class="menu">Galeria</a>
			<a href="galeria.php" class="menu">Contato</a>
			<a href="#inf" class="menu">Endereço</a>
		</div>

        <?php if ($produtos): ?>  
        <!--detalhes dos produtos-->
        <h1><?= htmlspecialchars($produtos['nome']) ?></h1>
   

        <div id="produto1">
    
            <img src="<?= htmlspecialchars($IMAGENS['img']) ?>" alt="Pão" class="pão">
            <p>R$ <?= htmlspecialchars($produtos['preco'])?> </p>

            <p><?= htmlspecialchars($produtos['descricao']) ?>
            </p>

        </div>
        <div>
            <h2>Ingredientes:</h2>
            <p><?= htmlspecialchars($produtos['ingrediente']) ?></p>
        </div>
        <?php else: ?>
            <p>Produto não encontrado.</p>
        <?php endif; ?>
           






        <button onclick="window.location.href='(padaria).php';">
            voltar
        </button>

    </body>
</html>