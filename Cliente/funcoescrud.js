function confirmarExclusao(nome_cliente, id_cliente){
	var resposta = confirm("Deseja remover o registro '" + nome_cliente + "'?");
	
	if(resposta == true){
		window.location.href = "ControllerCliente.php?acao=excluir&id_cliente="+ id_cliente;
	}
}