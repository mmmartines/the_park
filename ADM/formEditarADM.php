<h1>Atualização de ADM</h1>
			<form action="ControllerADM.php" method="POST">
			<table>
				<tr>
					<td><span>Nome:</span></td> 
					<td><input type="text" name="nome_adm" value="<?php echo($adm->getNome_adm());?>" class="required" /></td>
				</tr>
				<tr>
					<td><span>Data Nascimento:</span></td> 
					<td><input type="text" name="data_nasc_adm" id="data" value="<?php echo($adm->getData_nasc_adm());?>" class="required" /></td>
				</tr>
				<tr>
					<td><span>RG:</span></td> 
					<td><input type="text" name="rg_adm" value="<?php echo($adm->getRg_adm());?>" class="required"/></td>
				</tr>
				<tr>
					<td><span>CPF:</span></td> 
					<td><input type="text" name="cpf_adm" value="<?php echo($adm->getCpf_adm());?>"class="required "/><td>
				</tr>
				<tr>
					<td><span>Telefone:</span></td> 
					<td><input type="text" name="telefone_adm" value="<?php echo($adm->getTelefone_adm());?>" class="required digits"/></td>
				</tr>
				<tr>
					<td><span>Email:</span></td> 
					<td><input type="text" name="email_adm" value="<?php echo($adm->getEmail_adm());?>"  class="required"/></td>
				</tr>
				<tr>	
					<td><span>Senha:</span></td> 
					<td><input type="password" name="senha_adm" value="<?php echo($adm->getSenha_adm());?>" class="required password"/></td>
				</tr>
			</table>
			<input type="submit" value="Salvar"/>
			<input type="reset" value="Desfazer modificações"/>
			<input type="hidden" name="id_adm" value="<?php echo($adm->getId_adm());?>"/>
			<input type="hidden" name="acao" value="atualizar"/>
		</form>
