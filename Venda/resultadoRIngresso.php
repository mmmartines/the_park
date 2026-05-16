<h2 class="center">Relatório de Ingressos</h2>
<table class="result">
	<tr class="result">
		<th class="th">Código da Venda</th>
		<th class="th">Data </th>
		<th class="th">Código do Ingresso</th>
		<th class="th">Tipo do Ingresso</th>
		<th class="th">Código do Cliente</th>
		<th class="th">Valor do Ingresso</th>
		<th class="th">Quantidade de Ingressos</th>
		<th class="th">Valor da Venda</th>
	</tr>
	<?php
		foreach($vetVenI as $item){
			echo "<tr class='result'><td class='td'>".$item->getVenda()->getId_venda()."&nbsp;</td>".
				"<td class='td'>".$item->getVenda()->getData_venda()."&nbsp;</td>".
				"<td class='td'>".$item->getIngresso()->getId_ingresso()."&nbsp;</td>".
				"<td class='td'>".$item->getIngresso()->getTipo_ingresso()."&nbsp;</td>".
				"<td class='td'>".$item->getVenda()->getCliente()."&nbsp;</td>".
				"<td class='td'>".$item->getIngresso()->getValor_ingresso() . "&nbsp;</td>".
				"<td class='td'>".$item->getQuantidade_ing()."&nbsp;</td>".
				"<td class='td'>".$item->getVenda()->getValor_venda()."&nbsp;</td>".
				"</tr>";
				
		}
	?>
</table>
			<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>
