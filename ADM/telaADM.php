<?php
require_once '../php/VerificaSessao.php';

if(!isset($_SESSION['adm'])){
	session_start();
session_id();
}

$sessao = new VerificaSessao;

$resultado = $sessao->verificarLoginADM();

if($resultado == false){
    session_destroy();
    header("Location:telaLoginADM.php?aviso=naoDeu");
}
?> 
<html>
	<head>
		<?php
		include_once '../html/head.html';
	?>

	</head>
	<body>
	<div id="titulo">
			<?php 
			include_once '../html/titulo.html';
			?>
	</div>
	<div>
				<?php
			include_once '../html/menuADM.html';
		?>
		</div>
	<div id="site">
		
	</div>
	<div id="rodape">
			<?php
			include_once '../html/rodape.html';
		?>
	</div>
	</body>
</html>
