<html>
	<head>
		<?php
			set_include_path('/var/www/PFC');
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
		
		<div id="formularioBrinquedo">
			<?php
			include_once 'CadastroBrinquedo.php';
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
