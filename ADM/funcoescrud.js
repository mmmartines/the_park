function confirmarExclusao(nome_adm, id_adm){
	var resposta = confirm("Deseja remover o registro '" + nome_adm + "'?");
	
	if(resposta == true){
		window.location.href = "ControllerADM.php?acao=excluir&id_adm=" + id_adm  + ";";
	}
}