<h1>Cadastro de Brinquedos</h1>
			<form id="formulario"  action="ControllerBrinquedo.php" method="POST">
									<p color="black">(*) Campos Obrigatórios</p>			
			<table>
			<tr>
				<td class="campo"><span>Nome*:</span></td> 
				<td><input type="text" name="nome_brinquedo" id="nome" class="required" /></td>
			</tr>
			<tr>
				<td class="campo"><span>Imagem:</span></td> 
				<td><input type="text" name="imagem_brinquedo" class="required" /></td>
			</tr>
			<tr>
				<td class="campo"><span>Sessão*:</span></td>
				<td><input type="text" name="sessao_brinquedo" class="required"/></td>
			</tr>
			<tr>
				<td class="campo"><span>Capacidade*:</span></td> 
				<td><input type="text" name="capacidade_brinquedo" class="required digits" /></td>
			</tr>
			<tr>
			<?php 
				require_once ("../Ingresso/DaoIngresso.php");
				$daoIng = new DaoIngresso;
				$vetIngresso = $daoIng->consultar();	

		echo("<td><span>Ingresso*:</span></td><td> <select id_ingresso='id_ingresso' name='id_ingresso'>
		<option selected value='selecione' >Selecione</option>");
		foreach ($vetIngresso as $item){
			echo("<option value=" . $item->getId_ingresso() . ">" .$item->getTipo_ingresso()."(". $item->getValor_ingresso() . ")</option>");
		}
		echo("</select></td>");
	?>
	</tr>
			<tr>
			<td><input type="submit" value="Cadastrar"><input type="reset" value="Limpar">
			<input type="hidden" name="acao" value="cadastrar"></td>
			</tr>
			</table>
			</form>
			<br>
			<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>
