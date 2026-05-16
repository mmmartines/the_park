<h1>Cadastro de Pacote</h1>
			<form id="formulario"  action="controllerPacote.php" method="POST">
			<table>
			<tr>
				<td class="campo"><span>Nome:</span></td> 
				<td><input type="text" name="nome_pacote" class="required" /></td>
			</tr>
			<tr>
				<?php 
					require_once ("../Ingresso/DaoIngresso.php");
					$daoIng = new DaoIngresso;
					$vetIngresso = $daoIng->consultar();
						
						echo("<td><span>Ingresso:</span></td><td> <select id_ingresso='id_ingresso' name='id_ingresso'>
							<option  selected value=selecione>Selecione</option>");
					foreach ($vetIngresso as $item){
						echo("<option value=". $item->getId_ingresso() . ">".$item->getTipo_ingresso() ."(". $item->getValor_ingresso() . ")</option>");
					}
					echo("</select></td>");
				?>
			</tr>
			<tr>
				<td class="campo"><span>Quantidade Ingresso:</span></td>
				<td><input type="text" name="quantidade_ingresso" class="required"/></td>
			</tr>
			<tr>
				<td class="campo"><span>Valor Pacote:</span></td> 
				<td><input type="text" name="valor_pacote" class="required" /></td>
			</tr>
			<tr>
			<td><input type="submit" value="Cadastrar"><input type="reset" value="Limpar">
			<input type="hidden" name="acao" value="cadastrar"></td>
			</tr>
			</table>
			</form>
			<br>
			<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>
