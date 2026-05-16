<?php
require_once 'Cliente.php';
require_once 'DaoCliente.php';

$ccliente = new ControllerClienteUnico;

class ControllerClienteUnico{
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
			//echo("Nenhuma ação a ser processada");
		}
	}

	public function processarAcao($acao){
		session_start();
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
		$cli = new Cliente;
		$cli ->setNome_cliente($_POST["nome_cliente"]);
		$data = date('Y/m/d', strtotime(str_replace('/', '-', ($_POST["data_nasc_cliente"]))));
		$cli ->setData_nasc_cliente($data);
		$cli ->setRg_cliente($_POST["rg_cliente"]);
		$cli ->setCpf_cliente($_POST["cpf_cliente"]);
		$cli ->setTelefone_cliente($_POST["telefone_cliente"]);
		$cli ->setEmail_cliente($_POST["email_cliente"]);
		$cli ->setSenha_cliente($_POST["senha_cliente"]);

		$daoCli = new DaoCliente;
		$res = $daoCli->inserir($cli);
		if($res == true){
			echo "<script type='text/javascript'> alert('Cliente inserido com sucesso'); </script>"; 
		}else{
			echo "<script type='text/javascript'> alert('Falha no banco de dados.'); </script>"; 
		}
		include_once "cadastrarCliente.php";
	}
	
	public function consultar(){
		$dao = new DaoCliente;
		
		$clienteLogado = $_SESSION['cliente'];
		$vetCli[]= $clienteLogado;
		if(isset($vetCli)){
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";

		}

		include_once 'consultarCliente.php';
	}
	
	
	public function excluir(){
		$id_cliente = $_GET["id_cliente"];
		if(isset($id_cliente)){
			$daoCli = new DaoCliente;
			$qtde = $daoCli->excluir($id_cliente);
echo "<script type='text/javascript'> alert('Qtde de registros excluidos: " . $qtde . "'); </script>"; 
		}else{
echo "<script type='text/javascript'> alert('Nada a excluir.'); </script>"; 
		}
		$this->consultar();
	}
	
	public function editar(){
		if(isset($_GET["id_cliente"])){
			$daoCli = new DaoCliente;
			$cliente = $daoCli->consultarPorId($_GET["id_cliente"]);
			
			if(isset($cliente)){
				//echo "[".$cliente->getNome()."]";
				include_once 'editarCliente.php';
			}
		}else{
echo "<script type='text/javascript'> alert('Id não informado '); </script>";
		}
	}
	
	public function atualizar(){
		if(isset($_POST["id_cliente"])){
			$cli = new Cliente;
			$cli->setId_cliente($_POST["id_cliente"]);
			$cli->setNome_cliente($_POST["nome_cliente"]);
			$data = date('Y/m/d', strtotime(str_replace('/', '-', ($_POST["data_nasc_cliente"]))));
			$cli->setData_nasc_cliente($data);
			$cli->setRg_cliente($_POST["rg_cliente"]);
			$cli->setCpf_cliente($_POST["cpf_cliente"]);
			$cli->setTelefone_cliente($_POST["telefone_cliente"]);
			$cli->setEmail_cliente($_POST["email_cliente"]);
			$cli->setSenha_cliente($_POST["senha_cliente"]);
			
			$daoCli = new DaoCliente;
			$res = $daoCli->atualizar($cli);
			
			if($res == 1){
echo "<script type='text/javascript'> alert('Dados Atualizados'); </script>"; 
				$this->consultar();
			}
		}else{
echo "<script type='text/javascript'> alert('Id não informado'); </script>"; 
		}
	}

	public function logar(){
		$cliente = new Cliente;
		$cliente->setEmail_cliente($_POST["email_cliente"]);
		$cliente->setSenha_cliente($_POST["senha_cliente"]);

		$daoCliente = new DaoCliente;

		$cliente = $daoCliente->verificarLogin($cliente);

		if($cliente != null){
			echo "<script type='text/javascript'> alert('Bem Vindo!!'); </script>"; 	
			$_SESSION['cliente'] = $cliente;
			$_SESSION['id_cliente'] = $cliente->getId_cliente();
			header("Location:telaInicialCliente.php");

		}else{
			header("Location:../php/telaInicialVisitante.php?aviso=naoDeu");
		}
	}

	public function sair(){
		session_destroy();
		header("Location:../php/telaInicialVisitante.php?aviso=saiu");
		echo(session_id());
	}

}
?>
