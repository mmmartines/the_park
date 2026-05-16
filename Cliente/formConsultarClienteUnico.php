<?php
require_once '../php/VerificaSessao.php';

if(!isset($_SESSION['cliente'])){
	session_start();
session_id();
}

$sessao = new VerificaSessao;

$resultado = $sessao->verificarLogin();

if($resultado == false){
    session_destroy();
    header("Location: telaLogin.php?aviso=naoDeu");
			echo "<script type='text/javascript'> alert('Erro ao logar.'); </script>"; 				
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
				include_once '../html/menuInicioCliente.html';
			?>
		</div>
	<div id="site">
		<div id="formularioADM">
			<h1>Consultar Cliente</h1>
			<form action="ControllerClienteUnico.php" method="POST">
				<table>
					<tr>
						<td><span>Nome:</span></td> 
						<td><input type="text" name="nome_cliente" /></td>
					</tr>
					<tr>
						<td><span>Telefone:</span></td> 
						<td><input type="text" name="telefone_cliente" /></td>
					</tr>
				</table>
			<input type="submit" value="Consultar">
			<input type="reset" value="Limpar">
			<input type="hidden" name="acao" value="consultar">
		</form>
		
		</div>
		</div>
		<div id="rodape">
			<?php
			include_once '../html/rodape.html';
		?>
		</div>
	</body>
</html>
