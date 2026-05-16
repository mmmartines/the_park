function confirmarExclusao(nome_brinquedo, id_brinquedo){
	var resposta = confirm("Deseja remover o registro '" + nome_brinquedo + "'?");
	
	if(resposta == true){
		window.location.href = "ControllerBrinquedo.php?acao=excluir&id_brinquedo=" + id_brinquedo;
	}
}