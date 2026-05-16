<?php
require_once 'Ingresso.php';
require_once 'DaoIngresso.php';

$cingresso = new ControllerIngresso;

class ControllerIngresso{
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
			echo "<script type='text/javascript'> alert('Nenhuma ação a ser processada'); </script>"; 
	}
}

public function processarAcao($acao){
	//echo '[acao=' . $acao . ']';
	if($acao == "consultar"){
		$this->consultar();
	}
}
	
	public function consultar(){
		$ing = new Ingresso;
		$ing ->setTipo_ingresso($_POST["tipo_ingresso"]);
		$ing ->setValor_ingresso($_POST["valor_ingresso"]);
		
		$daoIng = new DaoIngresso;
		
		if(($ing->getTipo_ingresso() != "")){ //se existem critÃ©rios de busca
			$vetIng = $daoIng->consultarComFiltro($ing);
		}else{//senÃ£o traz tudo
			$vetIng = $daoIng->consultar();
		}
		
		if(isset($vetIng)){
			//echo("voltaram itens do banco.");
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'consultarIngressoCli.php';
	}

}
?>
