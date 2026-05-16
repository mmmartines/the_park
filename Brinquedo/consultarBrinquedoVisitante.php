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
	
	
	
	<div  id="site">
	<div id="menuCliente">
		<?php 
			include_once '../html/menu.html';
		?>
	</div>
	
	<div id="resultadoBrinquedo">
		<?php
			if(!isset($tipoRes)){
				$tipoRes = "";
			}
			
			if($tipoRes == 'tabela'){
				include_once 'resultadoConsultaBrinquedoVisitante.php';
			}else if($tipoRes == 'mensagem'){
echo "<script type='text/javascript'> alert('Não foram encontrados itens que atendam os critérios de pesquisa.); </script>"; 
			}else{
				include_once 'formConsultarBrinquedoVisitante.php';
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
