<?php
require_once 'Venda.php';
require_once 'DaoVenda.php';
require_once '../Cliente/Cliente.php';
require_once '../Ingresso/Ingresso.php';
require_once '../Pacote/Pacote.php';
require_once 'VendaIngresso.php';
require_once 'DaoVendaIngresso.php';
require_once 'VendaPacote.php';
require_once 'DaoVendaPacote.php';

$cvenda = new ControllerVenda;

class ControllerVenda {
	//isset testa se o atributo Ã© diferente de null
	function __construct(){
		//echo "chegou";
		if(isset($_POST["acao"])){
			$acao = $_POST["acao"];
		}else if(isset($_GET["acao"])){
			$acao = $_GET["acao"];
				}
	
	
		if(isset($acao)){
			$this->processarAcao($acao);
		}else{
			echo "<script type='text/javascript'> alert('Nenhuma ação a ser processada.'); </script>"; 
		}
	}

	public function processarAcao($acao){
		session_start();
		//echo '[acao=' . $acao . ']';
		if($acao == "cadastrarIngresso"){
			$this->cadastrarIngresso();
		}else if($acao == "consultarIngresso"){
			$this->consultarIngresso();
		}else if($acao == "cadastrarPacote"){
			$this->cadastrarPacote();
		}else if($acao == "consultarPacote"){
			$this->consultarPacote();
		}else if($acao == "consultarIngressoC"){
			$this->consultarIngressoC();
		}else if($acao == "consultarPacoteC"){
			$this->consultarPacoteC();
		}
	}

	public function cadastrarIngresso(){
		$venda = new Venda;

		$data = date('Y/m/d');
		$venda->setData_venda($data);


		$venda->setValor_venda($_POST["valor_venda"]);
		//$venda->setIngressos($_POST["Ingressos"]);

		$cliente = new Cliente;
		$cliente->setId_cliente($_POST["id_cliente"]);
		$venda->setCliente($cliente);

		$DaoVenda = new DaoVenda;
		$id = $DaoVenda->inserir($venda);

		for($i = 1; $i < 5; $i++){
			$venI = new VendaIngresso;
			$venI->setVenda($id);

			$ingresso = new Ingresso;
			$ingresso->setId_ingresso($_POST["id_ingresso"]);
			$venI->setIngresso($ingresso);

			$venI->setQuantidade_ing($_POST["quantidade_ing"]);
			$VIngressos[] = $venI;
		}

		$DaoVendaIngresso = new DaoVendaIngresso;
		$res = $DaoVendaIngresso->inserir($VIngressos);
		//echo "passando pelo inserir";

		if($res == true){
			$tipoRes = "cadastrado";
echo "<script type='text/javascript'> alert('Confirmar realizada com sucesso.'); </script>"; 
		}else{
			$tipoRes = "erro";
		}
		include_once 'EfetuarVenda.php';
	}

	public function consultarIngresso(){
		$ven = new Venda;
		$data1 = date('Y-m-d', strtotime(str_replace('/', '-', ($_POST["data1"]))));
		$ven->setData1($data1);
		$data2 = date('Y-m-d', strtotime(str_replace('/', '-', ($_POST["data2"]))));
		$ven->setData2($data2);
		
		$daoVenI = new DaoVendaIngresso;
		
		if(($ven->getData1() != "") or ($ven->getData2() != "")){ //se existem critérios de busca
			$vetVenI = $daoVenI->consultarComFiltro($ven);
		}else{//senão traz tudo
			//echo "aki";
			$vetVenI = $daoVenI->consultar();
		}
		
		if(isset($vetVenI)){
			//echo("voltaram itens do banco.");
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'RelatorioIngresso.php';
	}

	public function consultarIngressoC(){
		
		$daoVenI = new DaoVendaIngresso;
		
		
			$vetVenI = $daoVenI->consultar();
		
		if(isset($vetVenI)){
			//echo("voltaram itens do banco.");
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'RelatorioIngressoC.php';
	}

	public function cadastrarPacote(){
		$venda = new Venda;

		$data = date('Y/m/d');
		$venda->setData_venda($data);


		$venda->setValor_venda($_POST["valor_venda"]);
		//$venda->setIngressos($_POST["Ingressos"]);

		$cliente = new Cliente;
		$cliente->setId_cliente($_POST["id_cliente"]);
		$venda->setCliente($cliente);

		$DaoVenda = new DaoVenda;
		$id = $DaoVenda->inserir($venda);

		for($i = 1; $i < 5; $i++){
			$venP = new VendaPacote;
			$venP->setVenda($id);

			$pacote = new Pacote;
			$pacote->setId_pacote($_POST["id_pacote"]);
			$venP->setPacote($pacote);

			$venP->setQuantidade_pac($_POST["quantidade_pac"]);
			$VPacotes[] = $venP;
		}

		$DaoVendaPacote = new DaoVendaPacote;
		$res = $DaoVendaPacote->inserir($VPacotes);
		//echo "passando pelo inserir";

		if($res == true){
			$tipoRes = "cadastrado";
echo "<script type='text/javascript'> alert('Confirmar realizada com sucesso.'); </script>"; 
		}else{
			$tipoRes = "erro";
		}
		include_once 'EfetuarVendaPacote.php';
	}

	public function consultarPacote(){
		$ven = new Venda;
		$data1 = date('Y-m-d', strtotime(str_replace('/', '-', ($_POST["data1"]))));
		$ven->setData1($data1);
		$data2 = date('Y-m-d', strtotime(str_replace('/', '-', ($_POST["data2"]))));
		$ven->setData2($data2);
		
		$daoVenP = new DaoVendaPacote;
		
		if(($ven->getData1() != "") or ($ven->getData2() != "")){ //se existem critérios de busca
			$vetVenP = $daoVenP->consultarComFiltro($ven);
		}else{//senão traz tudo
			//echo "aki";
			$vetVenP = $daoVenP->consultar();
		}
		
		if(isset($vetVenP)){
			//echo("voltaram itens do banco.");
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'RelatorioPacote.php';
	}
	
	public function consultarPacoteC(){
		$ven = new Venda;
		$ven ->setData_venda($_POST["data_venda"]);
		
		$daoVenP = new DaoVendaPacote;
		
			$vetVenP = $daoVenP->consultar();
		
		if(isset($vetVenP)){
			//echo("voltaram itens do banco.");
			$tipoRes = "tabela";
		}else{
			$tipoRes = "mensagem";
		}
		include_once 'RelatorioPacoteC.php';
	}
}
?>
