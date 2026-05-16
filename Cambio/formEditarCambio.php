<h1>Atualização de Câmbio</h1>
			<form action="ControllerCambio.php" method="POST">
			<table>
				<tr>
					<td><span>Dolar: </span></td> 
					<td><input type="text" name="valor_dolar" value="<?php echo($cambio->getValor_dolar());?>"/></td>
				</tr>
				<tr>	
					<td><span>Peso: </span></td> 
					<td><input type="text" name="valor_peso" value="<?php echo($cambio->getValor_peso());?>" /></td>
				</tr>
				<tr>
					<td><span>Euro: </span> </td> 
					<td><input type="text" name="valor_euro" value="<?php echo($cambio->getValor_euro());?>" /></td>
				</tr>
			</table>
				<input type="submit" value="Gravar"/>
				<input type="reset" value="Desfazer modificações"/>
				<input type="hidden" name="data_cambio" value="<?php echo($cambio->getData_cambio());?>"/>
				<input type="hidden" name="acao" value="atualizar"/>
		</form>
