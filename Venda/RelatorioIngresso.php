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
	<div  id="site">
		<div id="resPacADM">
			<?php
			if(!isset($tipoRes)){
				$tipoRes = "";
			}
			
			if($tipoRes == 'tabela'){
				include_once 'resultadoRIngresso.php';
			}else if($tipoRes == 'mensagem'){
echo "<script type='text/javascript'> alert('Não foram encontrados itens que respondam a pesquisa'); </script>"; 	
			}else{
				include_once 'EmitirRelatorioIngresso.php';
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
