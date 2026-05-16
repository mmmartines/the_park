<table class="result" >
	<tr class="result">
		<th class="th">Codigo</th>
		<th class="th">Nome</th>
		<th class="th">Data de Nascimento</th>
		<th class="th">Rg</th>
		<th class="th">Cpf</th>
		<th class="th">Telefone</th>
		<th class="th">Email</th>
		<th class="th">Editar</th>
		<th class="th">Excluir</th>
	</tr>
	<?php
		foreach ($vetAdm as $item){
			echo"<tr class='result'>" . 
				"<td class='td'>" . $item->getId_adm() . "&nbsp;</td>" . 
				"<td class='td'>" . $item-> getNome_adm() . " &nbsp;</td>" . 
				"<td class='td'>" . $item->getData_nasc_adm() . "&nbsp;</td>" . 
				"<td class='td'>" . $item->getRg_adm() . "&nbsp;</td>" .
				"<td class='td'>" . $item->getCpf_adm() . "&nbsp;</td>" .
				"<td class='td'>" . $item->getTelefone_adm() . "&nbsp;</td>" .
				"<td class='td'>" . $item->getEmail_adm() . "&nbsp;</td>" .
				"<td class='td'><a href='ControllerADM.php?acao=editar&id_adm=" . $item -> getId_adm() . "'><img class='fotinhas' src='../imagens/edit.ico'> </a></td>".
				"<td class='td'><a href=\"javascript:confirmarExclusao('".$item->getNome_adm() ."','". $item ->getId_adm()."');\"><img class='fotinhas'src='../imagens/trash.ico'></a></td>" .
				"</tr>";
		
		}
	?>
</table>
			<a href="telaADM.php"><input type="submit" value="Voltar"></a>
