<?php require_once 'conexão.php'; 

$stmt = $pdo->query("SELECT id, nome, preco, ingrediente FROM produtos ORDER BY id ASC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctyper html>
<html>

	<heard>
		<title> Padaria braz</title>
		<link rel="estilo.css" type="text/css" href=".css">
		<link rel="script" href="produto.php">
	
	</heard>

	<body>
		
		<div id="div1">
			<a href="(padaria).php"class="menu1">Pão Dourado</a>
			<a href="#identificador" class="menu">Galeria</a>
			<a href="galeria.php" class="menu">Contato</a>
			<a href="#inf" class="menu">Endereço</a>
		</div>


		<main id="bane">

				<h1 id="h1princ">Pão Dourado</h1>

		</main>
		
	
			<!--listas de produtos (Pães)-->
			
		<h2 id="identificador">Panificados (Pães):</h2>
		<div id="produtos1">
			<div>
				<p>Pão francês</p>
				<a href="produto.php?id=2"><img src="imag2\paofrances.png" alt="Pão francês" class="pao"></a>
			</div>
			<div>
				<p>Pão de queijo</p>
				<a href="produto.php?id=3"><img src="imag2\paodequeijo.png"alt="Pão de queijo"  class="pao"></a>
			</div>
			<div>
				<p>Pão de forma </p>
				<a href="produto.php?id=4"><img src="imag2\paointegral.png" alt="Pão integral" class="pao"></a>
			</div>
			<div>
				<p>Rosquinha</p>
				<a href="produto.php?id=5"><img src="imag2\rosquinha.png" alt="Rosquinha" class="pao" ></a>
			</div>
		</div>
			<h2 class="ph2">Bolos e Confeitaria (Doces)</h2>



			<div id="produtos2">
				<div>
					<p>Bolos caseiros</p>
					<a href="produto.php?id=6"><img src="imag2\bolocaseiro.png" alt="Bolos caseiros simples "class="pao"> </a>
				</div>
				<div>
					<p>Bolos confeitados</p>
					<a href="produto.php?id=7"><img src="imag2\bolos.png"alt="Bolos confeitados e tortas doces" class="pao"></a>
				</div>
				<div>
					<p>Docinhos</p>
					<a href="produto.php?id=8"><img src="imag2\doces.png" alt="Docinhos tradicionais" class="pao"></a>
				</div>
				<div>
					<p>Pudim</p>
					<a href="produto.php?id=9"><img src="imag2\pudim.png" alt="pudim" class="pao"></a>
				</div>
			</div>


		<script src="pada.js"></script>
		<main id="ma2">
			<main id="ma2a">
				<h1 id="inf">Informações a Pão Dourado mais próxima</h1>
			</main>


			<main id="ma2b">
				<ul>
					<li>Logradouro: Rua das Flores, 123 — Sala 4B</li>
					<li>Bairro: Jardim das Acácias</li>
					<li>Cidade / Estado: São Paulo - SP</li>
					<li>CEP: 01000-000</li>
				</ul>
				


			</main>
			<main id="ma2b">
				<ul>
					<li>Telefone fixo: (11) 3000-0000</li>
					<li>WhatsApp: (11) 99999-0000</li>
					<li>E-mail: contato@seudominio.com</li>
					<li>Horário (segunda a sexta): 08h às 18h</li>
					<li>Horário (sábado): 08h às 13h</li>
					
				</ul>
				


			</main>
			<main id="ma2b">
				<ul>
					<li>Mariana Silva : "Recomendo de olhos fechados."</li>
					<li>Carlos Eduardo Mendes : "Fiquei impressionado com o cuidado nos detalhes ."</li>
					
				</ul>
				


			</main>
			<main id="ma2b">
				<ul>
					
					<li>Sobre Nós: Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur in aperiam pariatur ipsa fugiat vel ab minima mollitia corrupti optio non illo.</li>
					
					
				</ul>
				


			</main>





		</main>	

	</body>

</html>
