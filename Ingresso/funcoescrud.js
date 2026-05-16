function confirmarExclusao(valor_ingresso, id_ingresso){
	var resposta = confirm("Deseja remover o registro '" + valor_ingresso + "'?");
	
	if(resposta == true){
		window.location.href = "ControllerIngresso.php?acao=excluir&id_ingresso=" + id_ingresso;
	}
}
