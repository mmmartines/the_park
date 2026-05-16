<?php
require_once 'Brinquedo.php';
require_once 'DaoBrinquedo.php';
require_once '../Ingresso/Ingresso.php';

$cbrinquedo = new ControllerBrinquedo;

class ControllerBrinquedo{
	//isset testa se o atributo é diferente de null
	function __construct(){
		if(isset($_POST["acao"])){
				$acao = $_POST["acao"];
		}else{
			//echo "Pegando acao por GET ...";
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
	}else if($acao == "excluir"){
		$this->excluir();
	}else if($acao == "editar"){
		$this->editar();
	}else if($acao == "atualizar"){
		$this->atualizar();
	}
}
	
	public function cadastrar(){
		$bri = new Brinquedo;
		$bri ->setNome_brinquedo($_POST["nome_brinquedo"]);
		$bri ->setImagem_brinquedo($_POST["imagem_brinquedo"]);
		$bri ->setSessao_brinquedo($_POST["sessao_brinquedo"]);
		$bri ->setCapacidade_brinquedo($_POST["capacidade_brinquedo"]);
		$ing = new Ingresso;
		$ing->setId_ingresso($_POST["id_ingresso"]);
		$bri->setIngresso($ing);
		
		$daoBri = new DaoBrinquedo;
		$res = $daoBri->inserir($bri);
		if($res == true){
		echo "<script type='text/javascript'> alert('Brinquedo inserido com sucesso'); </script>"; 
		}else{
		echo "<script type='text/javascript'> alert('Falha ao cadastrar brinquedo'); </script>"; 
		}
		include_once "cadastrarBrinquedo.php";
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
		include_once 'consultarBrinquedo.php';
	}
	
	public function excluir(){
		$id_brinquedo = $_GET["id_brinquedo"];
		if(isset($id_brinquedo)){
			$daoBri = new DaoBrinquedo;
			$qtde = $daoBri->excluir($id_brinquedo);
			//echo Qtde de registros excluidos: " . $qtde;
			echo "<script type='text/javascript'> alert('Qtde de registros excluidos: " . $qtde. "'); </script>"; 
		}else{
			//echo "Nada a excluir.";
		}
		$this->consultar();
	}
	
	public function editar(){
		if(isset($_GET["id_brinquedo"])){
			$daoBri = new DaoBrinquedo;
			$brinquedo = $daoBri->consultarPorId($_GET["id_brinquedo"]);
			if(isset($brinquedo)){
				//echo "[".$brinquedo->getNome()."]";
				include_once 'editarBrinquedo.php';
			}
		}else{
			echo "<script type='text/javascript'> alert('Id não informado'); </script>"; 
		}
	}
	
	public function atualizar(){
		if(isset($_POST["id_brinquedo"])){
			$bri = new Brinquedo;
			$bri->setId_brinquedo($_POST["id_brinquedo"]);
			$bri->setNome_brinquedo($_POST["nome_brinquedo"]);
			$bri->setImagem_brinquedo($_POST["imagem_brinquedo"]);
			$bri->setSessao_brinquedo($_POST["sessao_brinquedo"]);
			$bri->setCapacidade_brinquedo($_POST["capacidade_brinquedo"]);
			
			$ing = new Ingresso;
			$ing->setId_ingresso($_POST["id_ingresso"]);
			$bri->setIngresso($ing);
			
			$daoBri = new DaoBrinquedo;
			$res = $daoBri->atualizar($bri);
			
			if($res == 1){
			echo "<script type='text/javascript'> alert('Dados atualizados'); </script>"; 
				$this->consultar();
			}
		}else{
			echo "<script type='text/javascript'> alert('Id não informado'); </script>"; 
		}
	}
}
?>
