
	<?php
		foreach($vetBri as $item){
			echo   "<div id='rbri'><img class='photo' src= ./fotos/".$item->getImagem_brinquedo().".jpg>".
						"<ol class='conteudo'>".
							"<li class='letrinhas'> Código: ".$item->getId_brinquedo()."&nbsp;</li>".
							"<li class='letrinhas'> ".$item->getNome_brinquedo()."&nbsp;</li>".
							"<li class='letrinhas'> Sessão: ".$item->getSessao_brinquedo()."&nbsp;</li>".
							"<li class='letrinhas'> Capacidade: ".$item->getCapacidade_brinquedo()."&nbsp;</li>".
							"<li class='letrinhas'> Ingresso: ".$item->getIngresso()->getValor_ingresso() . "&nbsp;</li>" .
							"<a href='ControllerBrinquedo.php?acao=editar&id_brinquedo= ".$item->getId_brinquedo()."'><img class='fotinhas' src='../imagens/edit.ico'></a> ". 
							"<a href=\"javascript:confirmarExclusao('".$item->getNome_brinquedo()."',".$item->getId_brinquedo().")\"><img class='fotinhas' src='../imagens/trash.ico'></a>".
						"</ol></div>";
		
		}
		
	?>

