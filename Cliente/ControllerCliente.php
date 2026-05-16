<?php
require_once 'Cliente.php';
require_once 'DaoCliente.php';

$cclienteA = new ControllerCliente;

class ControllerCliente{
	//isset testa se o atributo é diferente de null
	function __construct(){
		if(isset($_POST["acao"])){
				$acao = $_POST["acao"];
		}else{
			echo "Pegando acao por GET ...";
			$acao = $_GET["acao"];
			echo $acao;
		}

	if(isset($acao)){
		$this->processarAcao($acao);
	}else{
		echo("Nenhuma ação a ser processada");
	}
}

public function processarAcao($acao){
	echo '[acao=' . $acao . ']';
	if($acao == "consultar"){
		$this->consultar();
	}
	}
	
	public function consultar(){
		$cli = new Cliente;
		$cli ->setNome_cliente($_POST["nome_cliente"]);
		$cli ->setTelefone_cliente($_POST["telefone_cliente"]);
		
		$daoCli = new DaoCliente;
		
		if(($cli->getNome_cliente() != "") or ($cli->getTelefone_cliente() != "")){ //se existem critérios de busca
			$vetCli = $daoCli->consultarComFiltro($cli);
		}else{//senão traz tudo
			$vetCli = $daoCli->consultar();
		}
		
		if(isset($vetCli)){
			//echo("voltaram itens do banco.");
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'consultarClienteADM.php';
	}
}
?>
