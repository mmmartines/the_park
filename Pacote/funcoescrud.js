function confirmarExclusao(nome_pacote, id_pacote){
	var resposta = confirm("Deseja remover o registro '" + nome_pacote + "'?");
	
	if(resposta == true){
		window.location.href = "controllerPacote.php?acao=excluir&id_pacote=" + id_pacote;
	}
}