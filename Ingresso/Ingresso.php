<?php
class Ingresso{
	private $id_ingresso;
	private $tipo_ingresso;
	private $valor_ingresso;
	private $ativa_ingresso;

	public function getId_ingresso(){
		return $this->id_ingresso;
	}
	
	public function setId_ingresso($id_ingresso){
		$this->id_ingresso = $id_ingresso;
	}
	
	public function getTipo_ingresso(){
		return $this->tipo_ingresso;
	}
	
	public function setTipo_ingresso($tipo_ingresso){
		$this->tipo_ingresso = $tipo_ingresso;
	}
	
	public function getValor_ingresso(){
		return $this->valor_ingresso;
	}
	
	public function setValor_ingresso($valor_ingresso){
		$this->valor_ingresso = $valor_ingresso;
	}

	public function getAtiva_ingresso(){
		return $this->ativa_ingresso;
	}

	public function setAtiva_ingresso($ativa_ingresso){
		$this->ativa_ingresso = $ativa_ingresso;
	}
}
?>
