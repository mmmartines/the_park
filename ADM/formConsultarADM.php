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
			<h1>Consultar ADM</h1>
			<form action="ControllerADM.php" method="POST">
				<table>
					<tr>
						<td><span>Nome:</span></td> 
						<td><input type="text" name="nome_adm" /></td>
					</tr>
					<tr>
						<td><span>Telefone:</span></td> 
						<td><input type="text" name="telefone_adm" /></td>
					</tr>
				</table>
				<input type="submit" value="Consultar">
				<input type="reset" value="Limpar">
				<input type="hidden" name="acao" value="consultar">
				<a href="telaADM.php"><input type="submit" value="Voltar"></a>			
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
