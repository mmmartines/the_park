<table class="result" >
	<tr class="result">
		<th class="th">Data </th>
		<th class="th">Dolar</th>
		<th class="th">Peso</th>
		<th class="th">Euro</th>
		<th class="th">Editar</th>
	</tr>
	<?php
		foreach ($vetCam as $item){
			echo"<tr class='result'>" . 
				"<td class='td'>" . $item -> getData_cambio() . "&nbsp;</td>" . 
				"<td class='td'>" . $item->getValor_dolar() . "&nbsp;</td>" . 
				"<td class='td'>" . $item->getValor_peso() . "&nbsp;</td>" .
				"<td class='td'>" . $item->getValor_euro() . "&nbsp;</td>" .
				"<td class='td'> <a href=ControllerCambio.php?acao=editar&data_cambio='" . $item ->getData_cambio() . "'><img class='imgADM' src='../imagens/edit.ico'></a></td>".
				"</tr>";
		
		}
	?>
</table>
			<a href="../ADM/telaADM.php"><input type="submit" value="Voltar"></a>
