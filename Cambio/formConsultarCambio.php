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
<div id="menuADM">
				<?php
			include_once '../html/menuADM.html';
		?>
		</div>
	<div id="site">
		<div id="formularioADM">
			<h1>Consultar Cambio</h1>
			<form action="ControllerCambio.php" method="POST">
					<span>Informe o critério de busca:</span>
					<table>
					<tr>
					<td><span>Data : </span><input type="text" name="data_cambio" /></td>
					</tr>
					<tr>
				<td><input type="submit" value="Consultar">
				<input type="reset" value="Limpar">
				<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>
				<input type="hidden" name="acao" value="consultar"></td>
				</tr>
				</table>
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
