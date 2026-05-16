<?php
require_once 'ADM.php';
require_once 'DaoADM.php';

$cadm = new ControllerADM;

class ControllerADM{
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
	}else if($acao == "logar"){
		$this->logar();
	}else if($acao == "sair"){
		$this->sair();
	}
	
	}
	
	public function cadastrar(){
		$adm = new ADM;
		$adm ->setNome_adm($_POST["nome_adm"]);
		$data = date('Y/m/d', strtotime(str_replace('/', '-', ($_POST["data_nasc_adm"]))));
		$adm ->setData_nasc_adm($data);
		$adm ->setRg_adm($_POST["rg_adm"]);
		$adm ->setCpf_adm($_POST["cpf_adm"]);
		$adm ->setTelefone_adm($_POST["telefone_adm"]);
		$adm ->setEmail_adm($_POST["email_adm"]);
		$adm ->setSenha_adm($_POST["senha_adm"]);

		$daoAdm = new DaoADM;
		$res = $daoAdm->inserir($adm);
		if($res == true){
echo "<script type='text/javascript'> alert('Administrador inserido com sucesso.'); </script>"; 
		}else{
echo "<script type='text/javascript'> alert('Falha no Banco de Dados'); </script>"; 
		}
		include_once 'cadastrarADM.php';
	}
	
	public function consultar(){
		$adm = new ADM;
		$adm ->setNome_adm($_POST["nome_adm"]);
		$adm ->setTelefone_adm($_POST["telefone_adm"]);
		
		$daoAdm = new DaoADM;
		
		if(($adm->getNome_adm() != "") or ($adm->getTelefone_adm() != "")){ //se existem critérios de busca
			$vetAdm = $daoAdm->consultarComFiltro($adm);
		}else{//senão traz tudo
			$vetAdm = $daoAdm->consultar();
		}
		
		if(isset($vetAdm)){
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'consultarADM.php';
	}
	
	public function excluir(){
		$id_adm = $_GET["id_adm"];
		if(isset($id_adm)){
			$daoAdm = new DaoADM;
			$qtde = $daoAdm->excluir($id_adm);

		}else{
			//echo "Nada a excluir";
		}
		$this->consultar();
	}
	
	public function editar(){
		if(isset($_GET["id_adm"])){
			$daoAdm = new DaoAdm;
			$adm = $daoAdm->consultarPorId($_GET["id_adm"]);
			if(isset($adm)){
				//echo "[".$adm->getNome()."]";
				include_once 'editarADM.php';
			}
		}else{
echo "<script type='text/javascript'> alert('Id não informado.'); </script>"; 
		}
	}
	
	public function atualizar(){
		if(isset($_POST["id_adm"])){
			$adm = new ADM;
			$adm->setId_adm($_POST["id_adm"]);
			$adm->setNome_adm($_POST["nome_adm"]);
			$data = date('Y/m/d', strtotime(str_replace('/', '-', ($_POST["data_nasc_adm"]))));
			$adm->setData_nasc_adm($data);
			$adm->setRg_adm($_POST["rg_adm"]);
			$adm->setCpf_adm($_POST["cpf_adm"]);
			$adm->setTelefone_adm($_POST["telefone_adm"]);
			$adm->setEmail_adm($_POST["email_adm"]);
			$adm->setSenha_adm($_POST["senha_adm"]);
			
			$daoAdm = new DaoAdm;
			$res = $daoAdm->atualizar($adm);
			
			if($res == 1){
echo "<script type='text/javascript'> alert('Dados atualizados.'); </script>"; 
				$this->consultar();
			}
		}else{
echo "<script type='text/javascript'> alert('Id n�o informado'); </script>"; 
		}
	}
	public function logar(){
		$adm = new ADM;
		$adm->setEmail_adm($_POST["email_adm"]);
		$adm->setSenha_adm($_POST["senha_adm"]);

		$daoADM = new DaoADM;

		$resultado = $daoADM->verificarLogin($adm);

		if($resultado != false){
			session_start();
			$_SESSION["adm"] = $resultado[0];
			$_SESSION["id_adm"] = $resultado[0]->getId_adm();
			header("Location:telaADM.php");
		}else{
			header("Location:../php/telaLoginADM.php?aviso=naoDeu");
		}
	}

	public function sair(){
		session_start();
		session_destroy();
		header("Location: telaLoginADM.php?aviso=saiu");
		echo session_id();
	}

}
?>
