<table class="result">
	<tr class="result">
		<th class="th">Código</th>
		<th class="th">Nome</th>
		<th class="th">Valor Ingresso</th>
		<th class="th">Quantidade Ingresso</th>
		<th class="th">Valor Pacote</th>
		<th class="th">Editar</th>
		<th class="th">Excluir</th>
	</tr>
	<?php
		foreach($vetPac as $item){
			echo "<tr class='result'><td class='td'>".$item->getId_pacote()."&nbsp;</td>".
				"<td class='td'>".$item->getNome_pacote()."&nbsp;</td>".
				"<td class='td'>".$item->getIngresso()->getValor_ingresso() . "&nbsp;</td>" .
				"<td class='td'>".$item->getQuantidade_ingresso()."&nbsp;</td>".
				"<td class='td'>".$item->getValor_pacote()."&nbsp;</td>".
				"<td class='td'><a href='controllerPacote.php?acao=editar&id_pacote= ".$item->getId_pacote()."'><img class='fotinhas' src='../imagens/edit.ico'></a></td>".
				"<td class='td'><a href=\"javascript:confirmarExclusao('".$item->getNome_pacote()."',".$item->getId_pacote().")\"><img class='fotinhas' src='../imagens/trash.ico'></a></td>	</tr>";
						
		}
	?>
</table>
			<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>
