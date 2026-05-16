<h1>Cadastro de ADM</h1>
			<form id="formulario" class="validate"action="ControllerADM.php" method="POST">
						<p color="black">(*) Campos Obrigatórios</p>			
			<table>
			<tr class="tr">
				<td class="campo"><span>Nome*:</span></td> 
				<td><input type="text" name="nome_adm" class="required"/></td>
			</tr>
			<tr class="tr">
				<td class="campo"><span>Data de nascimento*:</span></td> 
				<td><input type="text" name="data_nasc_adm" id="data" class="required" /></td>
			</tr>
			<tr class="tr">
				<td class="campo"><span>RG*:</span></td> 
				<td><input type="text" name="rg_adm" maxlength="13" id="rg" class="required"/></td>
			</tr>
			<tr class="tr">
				<td class="campo"><span>CPF*:</span></td> 
				<td><input type="text" name="cpf_adm" id="cpf" class="required"/></td>
			</tr>
			<tr class="tr">
				<td class="campo"><span>Telefone:</span></td> 
				<td><input type="text" name="telefone_adm" id="telefone" class="required"/></td>
			</tr>
			<tr class="tr">
				<td class="campo"><span>Digite um email*:</span></td> 
				<td><input type="text" name="email_adm" class="required email"/></td>
			</tr>
			<tr class="tr">
				<td class="campo"><span>Digite uma senha*:</span></td> 
				<td><input type="password" name="senha_adm" id="senha"/></td>
			</tr>
			<tr class="tr">
				<td class="campo"><span>Confirme a senha*:</span></td> 
				<td><input type="password" name="confirme_adm" /></td>
			</tr>
			<tr class="tr">
			<td><input type="submit" value="Cadastrar"><input type="hidden" name="acao" value="cadastrar"><input type="reset" value="Limpar"></td>
			</tr>
			</table>
			</form>
			<a href="telaADM.php"><input type="submit" value="Voltar"></a> 
