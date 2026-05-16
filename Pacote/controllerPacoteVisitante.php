<?php
require_once 'Pacote.php';
require_once 'DaoPacote.php';
require_once '../Ingresso/Ingresso.php';

$cpacoteV = new controllerPacoteVisitante;

class controllerPacoteVisitante{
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
		$this -> processarAcao($acao);
	}else{
			echo "<script type='text/javascript'> alert('Nenhuma ação a ser processada. '); </script>"; 
	}
}

public function processarAcao($acao){
	//echo '[acao=' . $acao . ']';
	if($acao == "consultar"){
		$this->consultar();
	}
}

	public function consultar(){
		$pac = new Pacote;
		$pac->setNome_pacote($_POST["nome_pacote"]);
		
		$daoPac = new DaoPacote;
		
		if(($pac->getNome_pacote() != "")){ //se existem critérios de busca
			$vetPac= $daoPac->consultarComFiltro($pac);
		}else{//senão traz tudo
			$vetPac = $daoPac->consultar();
		}
		
		if(isset($vetPac)){
			//echo("voltaram itens do banco.");
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		
		include_once 'consultarPacoteVisitante.php';
	}
	
	
}
?>
