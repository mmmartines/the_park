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
	<div  id="site">
		<div id="resPac">
			<?php
			if(!isset($tipoRes)){
				$tipoRes = "";
			}
			
			if($tipoRes == 'tabela'){
				include_once 'resultadoConsultaPacoteCli.php';
			}else if($tipoRes == 'mensagem'){
			echo "<script type='text/javascript'> alert('Não foram encontrados itens que atendam aos critérios de pesquisa. '); </script>"; 
			}else{
				include_once 'formConsultarPacoteCliente.php';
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
