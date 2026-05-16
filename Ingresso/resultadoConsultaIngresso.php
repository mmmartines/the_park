<table class="result">
	<tr class="result">
		<th class="th">Código</th>
		<th class="th">Tipo de Ingresso</th>
		<th class="th">Valor</th>
		<th class="th">Excluir</th>
	</tr>
	<?php
		foreach($vetIng as $item){
			echo "<tr class=result>".
				"<td class='td'>".$item->getId_ingresso()."&nbsp;</td>".
				"<td class='td'>".$item->getTipo_ingresso()."&nbsp;</td>".
				"<td class='td'>".$item->getValor_ingresso()."&nbsp;</td>".
				"<td class='td'><a href=\"javascript:confirmarExclusao('".$item->getValor_ingresso()."',".$item->getId_Ingresso().")\"><img class='imgCam' src='../imagens/trash.ico'></a></td>". 
				"</tr>";
		}
	?>
</table>
			<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>
