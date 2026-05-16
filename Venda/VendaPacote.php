<?php
class VendaPacote{
	private $venda;
	private $pacote;
	private $quantidade_pac;
	
	public function getVenda(){
		return $this->venda;
	}
	
	public function setVenda($venda){
		$this->venda = $venda;
	}

	public function getPacote(){
		return $this->pacote;
	}
	
	public function setPacote($pacote){
		$this->pacote = $pacote;
	}
	
	public function getQuantidade_pac(){
		return $this->quantidade_pac;
	}
	
	public function setQuantidade_pac($quantidade_pac){
		$this->quantidade_pac = $quantidade_pac;
	}
}
?>
