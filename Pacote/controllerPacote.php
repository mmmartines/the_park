<?php
require_once 'Pacote.php';
require_once 'DaoPacote.php';
require_once '../Ingresso/Ingresso.php';

$cpacote = new controllerPacote;

class controllerPacote{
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
		$pac = new Pacote;
		$pac->setNome_pacote($_POST["nome_pacote"]);
		$ing = new Ingresso;
		$ing->setId_ingresso($_POST["id_ingresso"]);
		$pac->setIngresso($ing);
		$pac->setQuantidade_ingresso($_POST["quantidade_ingresso"]);
		$pac->setValor_pacote($_POST["valor_pacote"]);

		
	
		$daoPac = new DaoPacote;
		$res = $daoPac->inserir($pac);
		if($res == true){
			echo "<script type='text/javascript'> alert('Pacote inserido com sucesso '); </script>"; 
		}else{
			echo "<script type='text/javascript'> alert('Falha no banco de dados'); </script>"; 
		}
		include_once 'cadastrarPacote.php';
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
		
		include_once 'consultarPacote.php';
	}
	
	public function excluir(){
		$id_pacote = $_GET["id_pacote"];
		if(isset($id_pacote)){
			$daoPac= new DaoPacote;
			$qtde = $daoPac->excluir($id_pacote);
			echo "<script type='text/javascript'> alert('Qtde de registros excluidos: ".$qtde."'); </script>"; 

		}else{
			echo "<script type='text/javascript'> alert('Nada a excluir'); </script>"; 
		}
		
		$this->consultar();
	}
	
	public function editar(){
		if(isset($_GET["id_pacote"])){
			$daoPac = new DaoPacote;
			$pacote = $daoPac->consultarPorId($_GET["id_pacote"]);
			if(isset($pacote)){
				//echo "[".$brinquedo->getNome()."]";
				include_once 'editarPacote.php';
			}
		}else{
			echo "<script type='text/javascript'> alert('Id não informado '); </script>"; 
		}
	}
	
	public function atualizar(){
		if(isset($_POST["id_pacote"])){
			$pac = new Pacote;
			$pac->setId_pacote($_POST["id_pacote"]);
			$pac->setNome_pacote($_POST["nome_pacote"]);
			$ing = new Ingresso;
			$ing->setId_ingresso($_POST["id_ingresso"]);
			$pac->setIngresso($ing);
			$pac->setQuantidade_ingresso($_POST["quantidade_ingresso"]);
			$pac->setValor_pacote($_POST["valor_pacote"]);
			
			
			
			$daoPac = new DaoPacote;
			$res = $daoPac->atualizar($pac);
			
			if($res == 1){
			echo "<script type='text/javascript'> alert('Dados atualizados '); </script>"; 
				$this->consultar();
			}
		}else{
			echo "<script type='text/javascript'> alert('Id não informado'); </script>"; 
		}
	}
}
?>
