<h1>Atualização de Brinquedos</h1>
			<form action="ControllerBrinquedo.php" method="POST">
			<table>
				<tr>
					<td><span>Nome:</span></td> 
					<td><input type="text" name="nome_brinquedo" value="<?php echo($brinquedo->getNome_brinquedo());?>"/></td>
				</tr>
				<tr>
					<td><span>Imagem:</span></td> 
					<td><input type="text" name="imagem_brinquedo" value="<?php echo($brinquedo->getImagem_brinquedo());?>"/></td>
				</tr>
				<tr>
					<td><span>Sessão:</span></td> 
					<td><input type="text" name="sessao_brinquedo" value="<?php echo($brinquedo->getSessao_brinquedo());?>" /><td>
				</tr>
				<tr>
					<td><span>Capacidade:</span></td> 
					<td><input type="text" name="capacidade_brinquedo" value="<?php echo($brinquedo->getCapacidade_brinquedo());?>" /></td>
				</tr>
				<tr>
				<?php 
					require_once ("../Ingresso/DaoIngresso.php");
					$daoIngresso = new DaoIngresso;
					$vetIngresso = $daoIngresso->consultar();	
						echo("<td><span>Ingresso:</span></td>
								<td> <select id_ingresso='id_ingresso' name='id_ingresso' >");
					foreach($vetIngresso as $item){
						echo("<option value=".$item->getId_ingresso());
							if($item->getId_ingresso() == $brinquedo->getIngresso()->getId_ingresso()){
								echo(" selected");
							}
							echo(">" .$item->getValor_ingresso() . "</option>");
					}
					echo("</select></td>");
				?>
				</tr>
			</table>
			<input type="submit" value="Gravar"/>
			<input type="reset" value="Desfazer modificações"/>
			<input type="hidden" name="id_brinquedo" value="<?php echo($brinquedo->getId_brinquedo());?>"/>
			<input type="hidden" name="acao" value="atualizar"/>
		</form>
