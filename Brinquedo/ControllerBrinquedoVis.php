<?php
require_once 'Brinquedo.php';
require_once 'DaoBrinquedo.php';
require_once '../Ingresso/Ingresso.php';

$cbrinquedoV = new ControllerBrinquedoVis;

class ControllerBrinquedoVis{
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
echo "<script type='text/javascript'> alert('Nenhuma ação a ser processada.'); </script>"; 	}
}

public function processarAcao($acao){
	//echo '[acao=' . $acao . ']';
	if($acao == "consultar"){
		$this->consultar();
	}
}
	
	
	public function consultar(){
		$bri = new Brinquedo;
		$bri ->setNome_brinquedo($_POST["nome_brinquedo"]);
		
		$daoBri = new DaoBrinquedo;
		
		if(($bri->getNome_brinquedo() != "")){ //se existem critérios de busca
			$vetBri = $daoBri->consultarComFiltro($bri);
		}else{//senão traz tudo
			$vetBri = $daoBri->consultar();
		}
		
		if(isset($vetBri)){
echo "<script type='text/javascript'> alert('Voltou do banco: '); </script>"; 			
$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'consultarBrinquedoVisitante.php';
	}
	
}
?>