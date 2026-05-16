<table class="result">
	<tr class="result">
		<th class="th">Código</th>
		<th class="th">Nome</th>
		<th class="th">Valor Ingresso</th>
		<th class="th">Quantidade Ingresso</th>
		<th class="th">Valor Pacote</th>
	</tr>
	<?php
		foreach($vetPac as $item){
			echo "<tr class='result'><td class='td'>".$item->getId_pacote()."&nbsp;</td>".
				"<td class='td'>".$item->getNome_pacote()."&nbsp;</a></td>".
				"<td class='td'>".$item->getIngresso()->getValor_ingresso() . "&nbsp;</td>" .
				"<td class='td'>".$item->getQuantidade_ingresso()."&nbsp;</td>".
				"<td class='td'>".$item->getValor_pacote()."&nbsp;</td></tr>";
						
		}
	?>
</table>
			<a href="../Cliente/telaInicialCliente.php"><input type="submit" value="Voltar"></a>
