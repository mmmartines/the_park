<h2 class="center">Relatório de Pacotes</h2>
<table class="result">
	<tr class="result">
		<th class="th">Código da Venda</th>
		<th class="th">Data </th>
		<th class="th">Código do Pacote</th>
		<th class="th">Nome do Pacote</th>
		<th class="th">Código do Cliente</th>
		<th class="th">Valor do Pacote</th>
		<th class="th">Quantidade de Pacotes</th>
		<th class="th">Valor da Venda</th>
	</tr>
	<?php
		foreach($vetVenP as $item){
			echo "<tr class='result'><td class='td'>".$item->getVenda()->getId_venda()."&nbsp;</td>".
				"<td class='td'>".$item->getVenda()->getData_venda()."&nbsp;</td>".
				"<td class='td'>".$item->getPacote()->getId_pacote()."&nbsp;</td>".
				"<td class='td'>".$item->getPacote()->getNome_pacote()."&nbsp;</td>".
				"<td class='td'>".$item->getVenda()->getCliente()."&nbsp;</td>".
				"<td class='td'>".$item->getPacote()->getValor_pacote() . "&nbsp;</td>".
				"<td class='td'>".$item->getQuantidade_pac()."&nbsp;</td>".
				"<td class='td'>".$item->getVenda()->getValor_venda()."&nbsp;</td>".
				"</tr>";
				
		}
	?>
</table>

