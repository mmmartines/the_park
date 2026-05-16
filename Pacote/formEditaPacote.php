<h1>Atualização de Pacote</h1>
			<form action="controllerPacote.php" method="POST">
			<table>
				<tr>
				<td>Nome:</td><td> <input type="text" name="nome_pacote" value="<?php echo($pacote->getNome_pacote());?>"/></td>
				</tr>
				<tr>
				<td>Quantidade Ingresso: </td><td><input type="text" name="quantidade_ingresso" value="<?php echo($pacote->getQuantidade_ingresso());?>" /></td>
				</tr>
				<tr>
				<td>Valor Pacote:</td><td><input type="text" name="valor_pacote" value="<?php echo($pacote->getValor_pacote());?>" /></td>
				</tr>
				<?php 
					require_once ("../Ingresso/DaoIngresso.php");
					$daoIngresso = new DaoIngresso;
					$vetIngresso = $daoIngresso->consultar();	
						echo("<tr><td>Ingresso:</td>
								<td> <select id_ingresso='id_ingresso' name='id_ingresso' >");
					foreach($vetIngresso as $item){
						echo("<option value=".$item->getId_ingresso());
							if($item->getId_ingresso() == $pacote->getIngresso()->getId_ingresso()){
								echo(" selected");
							}
							echo(">" .$item->getTipo_ingresso() ."(".$item->getValor_ingresso(). ")</option>");
					}
					echo("</select></td></tr>");
				?>
	<tr>		
			<td>
				<input type="submit" value="Gravar"/>
				<input type="reset" value="Desfazer modificações"/>
				<input type="hidden" name="id_pacote" value="<?php echo($pacote->getId_pacote());?>"/>
				<input type="hidden" name="acao" value="atualizar"/>
			</td>
	</tr>
	</table>
		</form>