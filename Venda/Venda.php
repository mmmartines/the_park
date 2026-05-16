<?php
class Venda{
	private $id_venda;
	private $data_venda;
	private $valor_venda;
	private $cliente;
	private $Ingressos;
	private $Pacotes;
	private $data1;
	private $data2;
	
	public function getId_venda(){
		return $this->id_venda;
	}
	
	public function setId_venda($id_venda){
		$this->id_venda = $id_venda;
	}

	public function getData_venda(){
		return $this->data_venda;
	}
	
	public function setData_venda($data_venda){
		$this->data_venda = $data_venda;
	}

	public function getValor_venda(){
		return $this->valor_venda;
	}
	
	public function setValor_venda($valor_venda){
		$this->valor_venda = $valor_venda;
	}

	public function getCliente(){
		return $this->cliente;
	}
	
	public function setCliente($cliente){
		$this->cliente = $cliente;
	}

	public function getIngressos(){
		return $this->Ingressos;
	}
	
	public function setIngressos($Ingressos){
		$this->Ingressos = $Ingressos;
	}

	public function getPacote(){
		return $this->Pacote;
	}
	
	public function setPacote($Pacote){
		$this->Pacote = $Pacote;
	}

	public function getData1(){
		return $this->data1;
	}
	
	public function setData1($data1){
		$this->data1 = $data1;
	}

	public function getData2(){
		return $this->data2;
	}
	
	public function setData2($data2){
		$this->data2 = $data2;
	}
}
?>
