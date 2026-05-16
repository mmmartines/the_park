<h1>Atualização de Cliente</h1>
			<form action="ControllerClienteUnico.php" method="POST">
			<table>
			<tr>
				<td><span>Nome:</span></td> 
				<td><input type="text" name="nome_cliente" value="<?php echo($cliente->getNome_cliente());?>"/></td>
			</tr>
			<tr>	
				<td><span>Data de Nascimento:</span></td> 
				<td><input type="text" name="data_nasc_cliente" value="<?php echo($cliente->getData_nasc_cliente());?>" /></td>
			</tr>
			<tr>
				<td><span>RG:</span></td> 
				<td><input type="text" name="rg_cliente" value="<?php echo($cliente->getRg_cliente());?>" /></td>
			</tr>
			<tr>
				<td><span>CPF:</span></td> 
				<td><input type="text" name="cpf_cliente" value="<?php echo($cliente->getCpf_cliente());?>" /></td>
			</tr>
			<tr>
				<td><span>Telefone:</span></td> 
				<td><input type="text" name="telefone_cliente" value="<?php echo($cliente->getTelefone_cliente());?>" /></td>
			</tr>
			<tr>
				<td><span>Email:</span></td> 
				<td><input type="text" name="email_cliente" value="<?php echo($cliente->getEmail_cliente());?>" /></td>
			</tr>
			<tr>
				<td><span>Senha:</span></td> 
				<td><input type="text" name="senha_cliente" value="<?php echo($cliente->getSenha_cliente());?>" /></td>
			</tr>	
			</table>
			<input type="submit" value="Gravar"/>
			<input type="reset" value="Desfazer modificações"/>
			<input type="hidden" name="id_cliente" value="<?php echo($cliente->getId_cliente());?>"/>
			<input type="hidden" name="acao" value="atualizar"/>
		</form>
