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
<h1>Consultar Ingresso</h1>
			<form action="ControllerIngressoCliente.php" method="POST">
				<table>
					<tr>
						<td>Tipo do Ingresso: <input type="text" name="tipo_ingresso" /></td>
					</tr>
					<tr>
						<td><input type="submit" value="Consultar">
						<input type="reset" value="Limpar">
						<input type="hidden" name="acao" value="consultar"></td>
					</tr>
				</table>
				<a href="../Cliente/telaInicialCliente.php"><input type="submit" value="Voltar"></a>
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
