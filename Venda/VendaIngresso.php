<?php
class VendaIngresso{
	private $venda;
	private $ingresso;
	private $quantidade_ing;
	
	public function getVenda(){
		return $this->venda;
	}
	
	public function setVenda($venda){
		$this->venda = $venda;
	}

	public function getIngresso(){
		return $this->ingresso;
	}
	
	public function setIngresso($ingresso){
		$this->ingresso = $ingresso;
	}
	
	public function getQuantidade_ing(){
		return $this->quantidade_ing;
	}
	
	public function setQuantidade_ing($quantidade_ing){
		$this->quantidade_ing = $quantidade_ing;
	}
}
?>
