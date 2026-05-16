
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
			include_once '../html/menu.html';
			?>
		</div>
	<div id="site">
		
		<div id="formularioADM">
			<form action="ControllerClienteUnico.php" method="POST">
		<span>Email:</span> <input type="text" name="email_cliente"/>
		<br>
		<span>Senha:</span> <input type="password" name="senha_cliente"/>
		<p/>
		<input type="submit" value="logar">
		<input type="reset" value="Limpar">
		<input type="hidden" name="acao" value="logar">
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
