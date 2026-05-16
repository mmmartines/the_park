
	<?php
		foreach($vetBri as $item){
			echo   "<div id='rbri'><img class='photo' src= ./fotos/".$item->getImagem_brinquedo().".jpg>".
						"<ol class='conteudo'>".
							"<li class='letrinhas'> Código: ".$item->getId_brinquedo()."&nbsp;</li>".
							"<li class='letrinhas'> ".$item->getNome_brinquedo()."&nbsp;</li>".
							"<li class='letrinhas'> Sessão: ".$item->getSessao_brinquedo()." minutos&nbsp;</li>".
							"<li class='letrinhas'> Capacidade: ".$item->getCapacidade_brinquedo()." pessoas&nbsp;</li>".
							"<li class='letrinhas'> Ingresso: ".$item->getIngresso()->getValor_ingresso() . " reais&nbsp;</li>" .														
						"</ol></div>";
		
		}
		
	?>

