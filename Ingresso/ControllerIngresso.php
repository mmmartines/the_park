<?php
require_once 'Ingresso.php';
require_once 'DaoIngresso.php';

$cingresso = new ControllerIngresso;

class ControllerIngresso{
	//isset testa se o atributo � diferente de null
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
echo "<script type='text/javascript'> alert('Nenhuma ação a ser processada.'); </script>"; 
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
	}
}
	
	public function cadastrar(){
		$ing = new Ingresso;
		$ing->setTipo_ingresso($_POST["tipo_ingresso"]);
		$ing->setValor_ingresso($_POST["valor_ingresso"]);
		$daoIng = new DaoIngresso;
		$res = $daoIng->inserir($ing);
		if($res == true){
echo "<script type='text/javascript'> alert('NÃ£o foram encontrados itens que atendam a pesquisa'); </script>"; 
		}else{
echo "<script type='text/javascript'> alert('Erro no banco de dados'); </script>"; 
		}
		include_once "cadastrarIngresso.php";
	}
	
	public function consultar(){
		$ing = new Ingresso;
		$ing ->setTipo_ingresso($_POST["tipo_ingresso"]);
		$ing ->setValor_ingresso($_POST["valor_ingresso"]);
		
		$daoIng = new DaoIngresso;
		
		if(($ing->getTipo_ingresso() != "")){ //se existem critérios de busca
			$vetIng = $daoIng->consultarComFiltro($ing);
		}else{//senão traz tudo
			$vetIng = $daoIng->consultar();
		}
		
		if(isset($vetIng)){
			//echo("voltaram itens do banco.");
			
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'consultarIngresso.php';
	}
	
	public function excluir(){
		$id_ingresso = $_GET["id_ingresso"];
		if(isset($id_ingresso)){
			$daoIng = new DaoIngresso;
			$qtde = $daoIng->excluir($id_ingresso);

			echo "<script type='text/javascript'> alert('Qtde de registros excluidos: " . $qtde."'); </script>"; 

		}else{
			echo "<script type='text/javascript'> alert('Nada a excluir'); </script>"; 
		}
		$this->consultar();
	}

}
?>
