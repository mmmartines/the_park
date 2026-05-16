<h1>Cadastro de Cambio</h1>
			<form id="formulario" action="ControllerCambio.php" method="POST">
			<table>
			<tr>
				<td class="campo"><span>Data:</span></td> 
				<td><?php
					echo ("<input type='text' name='data_cambio' DISABLED value='".date('d/m/Y')."'>");
					?></td>
			</tr>
			<tr>
				<td class="campo"><span>Dolar:</span></td> 
				<td><input type="text" name="valor_dolar" class="required "/></td>
			</tr>
			<tr>
				<td class="campo"><span>Peso:</span></td> 
				<td><input type="text" name="valor_peso" class="required"/></td>
			</tr>
			<tr>
				<td class="campo"><span>Euro:</span></td> 
				<td><input type="text" name="valor_euro" class="required"/></td>
			</tr>
			<tr>
			<td><input type="submit" value="Cadastrar"><input type="reset" value="Limpar">
			<input type="hidden" name="acao" value="cadastrar"></td>
			
			</tr>
			</table>
			</form>

			<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>
