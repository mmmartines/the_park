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
	
	<div id="resultadoBrinquedo">
		<?php
			if(!isset($tipoRes)){
				$tipoRes = "";
			}
			
			if($tipoRes == 'tabela'){
				include_once 'resultadoConsultaBrinquedo.php';
			}else if($tipoRes == 'mensagem'){
echo "<script type='text/javascript'> alert('Não foram encontrados itens que atendam o critério de pesquisa.'); </script>"; 		
}else{
				include_once 'formConsultarBrinquedo.php';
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
