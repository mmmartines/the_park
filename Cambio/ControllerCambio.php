<?php
require_once 'Cambio.php';
require_once 'DaoCambio.php';

$ccambio = new ControllerCambio;

class ControllerCambio{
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
	if($acao == "cadastrar"){
		$this->cadastrar();
	}else if($acao == "consultar"){
		$this->consultar();
	}else if($acao == "editar"){
		$this->editar();
	}else if($acao == "atualizar"){
		$this->atualizar();
	}
	
	}
	
	public function cadastrar(){
		$cam = new Cambio;
		$data = date('Y/m/d');
		$cam ->setData_cambio($data);
		$cam ->setValor_dolar($_POST["valor_dolar"]);
		$cam ->setValor_peso($_POST["valor_peso"]);
		$cam ->setValor_euro($_POST["valor_euro"]);
		$daoCam = new DaoCambio;
		$res = $daoCam->inserir($cam);
		if($res == true){
echo "<script type='text/javascript'> alert('Câmbio inserido com sucesso'); </script>"; 
		}else{
echo "<script type='text/javascript'> alert('Câmbio já cadastrado'); </script>"; 
		}
		include_once "cadastrarCambio.php";
	}
	
	public function consultar(){
		$cam = new Cambio;
		$cam ->setData_cambio($_POST["data_cambio"]);
		
		$daoCam = new DaoCambio;
		
		if(($cam->getData_cambio() != "")){ //se existem critérios de busca
			$vetCam = $daoCam->consultarComFiltro($cam);
		}else{//senão traz tudo
			$vetCam = $daoCam->consultar();
		}
		
		if(isset($vetCam)){
		//echo("voltaram itens do banco.");
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'consultarCambio.php';
	}
	
	public function editar(){
		if(isset($_GET["data_cambio"])){
			$daoCam = new DaoCambio;
			$cambio = $daoCam->consultarPorData($_GET["data_cambio"]);
			if(isset($cambio)){
				//echo "[".$cambio->getData_cambio()."]";
				include_once 'editarCambio.php';
			}
		}else{
			echo "Id nao informado.";
		}
	}
	
	public function atualizar(){
		if(isset($_POST["data_cambio"])){
			$cam = new Cambio;
			$data = date('Y/m/d', strtotime(str_replace('/', '-', ($_POST["data_cambio"]))));
			$cam->setData_cambio($data);
			$cam->setValor_dolar($_POST["valor_dolar"]);
			$cam->setValor_peso($_POST["valor_peso"]);
			$cam->setValor_euro($_POST["valor_euro"]);
			
			$daoCam = new DaoCambio;
			$res = $daoCam->atualizar($cam);
			
			if($res == 1){
echo "<script type='text/javascript'> alert('Dados atualizados'); </script>"; 
				$this->consultar();
			}
		}else{
			echo "Id não informado";
		}
	}
}
?>
