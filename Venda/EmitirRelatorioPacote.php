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
<h2>Emitir Relatório de Pacotes Vendidos</h2>
			<form action="ControllerVenda.php" method="POST">
			<p>*Obrigatório definir data final para consulta</p>
			<table>
				<tr>
					<td><span>Data Inicial:</span><input type="text" name="data1" id="calendario" readonly="readonly"/></td>
				</tr>
				<tr>
					<td><span>* Data Final:</span><input type="text" name="data2" id="calendario1" readonly="readonly"/></td>
				</tr>
				<tr>
					<td><input type="submit" value="Consultar">
						<input type="reset" value="Limpar">			
						<input type="hidden" name="acao" value="consultarPacote"></td>
				</tr>
				</table>
					</form>
					<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>

		</div>
		</div>
		<div id="rodape">
			<?php
			include_once '../html/rodape.html';
		?>
		</div>
		</div>
	</body>
</html>
