<?php
class Pacote{
	private $id_pacote;
	private $nome_pacote;
	private $ingresso;
	private $quantidade_ingresso;
	private $valor_pacote;
	private $ativa_pacote;
	
	
	public function getId_pacote(){
		return $this->id_pacote;
	}
	
	public function setId_pacote($id_pacote){
		$this->id_pacote = $id_pacote;
	}
	
	public function getNome_pacote(){
		return $this->nome_pacote;
	}
	
	public function setNome_pacote($nome_pacote){
		$this->nome_pacote = $nome_pacote;
	}

	public function getIngresso(){
		return $this->ingresso;
	}
	
	public function setIngresso($ingresso){
		$this->ingresso = $ingresso;
	}

	public function getQuantidade_ingresso(){
		return $this->quantidade_ingresso;
	}
	
	public function setQuantidade_ingresso($quantidade_ingresso){
		$this->quantidade_ingresso = $quantidade_ingresso;
	}
	
	public function getValor_pacote(){
		return $this->valor_pacote;
	}
	
	public function setValor_pacote($valor_pacote){
		$this->valor_pacote = $valor_pacote;
	}

	public function getAtiva_pacote(){
		return $this->ativa_pacote;
	}
	
	public function setAtiva_pacote($ativa_pacote){
		$this->ativa_pacote = $ativa_pacote;
	}
	
}
?>