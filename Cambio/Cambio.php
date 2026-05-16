<?php
class Cambio{
	private $data_cambio;
	private $valor_dolar;
	private $valor_peso;
	private $valor_euro;
	
	public function getData_cambio(){
		return $this->data_cambio;
	}
	
	public function setData_cambio($data_cambio){
		$this->data_cambio = $data_cambio;
	}
	
	public function getValor_dolar(){
		return $this->valor_dolar;
	}
	
	public function setValor_dolar($valor_dolar){
		$this->valor_dolar = $valor_dolar;
	}
	
	public function getValor_peso(){
		return $this->valor_peso;
	}
	
	public function setValor_peso($valor_peso){
		$this->valor_peso = $valor_peso;
	}
	
	public function getValor_euro(){
		return $this->valor_euro;
	}
	
	public function setValor_euro($valor_euro){
		$this->valor_euro = $valor_euro;
	}
}
?>
