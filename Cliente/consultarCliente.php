<?php
require_once '../php/VerificaSessao.php';

if(!isset($_SESSION['cliente'])){
	session_start();
//session_id();
}

$sessao = new VerificaSessao;

$resultado = $sessao->verificarLogin();

if($resultado == false){
    session_destroy();
    header("Location: telaLogin.php?aviso=naoDeu");
			//echo "<script type='text/javascript'> alert('Erro ao logar.'); </script>"; 				
}else{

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
	<div id="menuCliente">
			<?php
				include_once '../html/menuInicioCliente.html'
			?>
		</div>
	<div id="site">
		<div id="resADM">
		<?php
			if(!isset($tipoRes)){
				$tipoRes = "";
			}
			
			if($tipoRes == 'tabela'){
				include_once 'resultadoConsultaCliente.php';
			}else if($tipoRes == 'mensagem'){
				echo("<div id='mensagem'>Não existem registros disponíveis</div>");
			}
			?>
		</div>
	</div>
	<div id="rodape">
		<?php
			include_once '../html/rodape.html';
		?>
	</div>
</body>
</html>
