<?php
class Brinquedo{
	private $id_brinquedo;
	private $nome_brinquedo;
	private $imagem_brinquedo;
	private $capacidade_brinquedo;
	private $sessao_brinquedo;
	private $ingresso;
	private $ativa_brinquedo;
	
	public function getId_brinquedo(){
		return $this->id_brinquedo;
	}
	
	public function setId_brinquedo($id_brinquedo){
		$this->id_brinquedo = $id_brinquedo;
	}
	
	public function getNome_brinquedo(){
		return $this->nome_brinquedo;
	}
	
	public function setNome_brinquedo($nome_brinquedo){
		$this->nome_brinquedo = $nome_brinquedo;
	}
	
	public function getImagem_brinquedo(){
		return $this->imagem_brinquedo;
	}
	
	public function setImagem_brinquedo($imagem_brinquedo){
		$this->imagem_brinquedo = $imagem_brinquedo;
	}

	public function getCapacidade_brinquedo(){
		return $this->capacidade_brinquedo;
	}
	
	public function setCapacidade_brinquedo($capacidade_brinquedo){
		$this->capacidade_brinquedo = $capacidade_brinquedo;
	}
	
	public function getSessao_brinquedo(){
		return $this->sessao_brinquedo;
	}
	
	public function setSessao_brinquedo($sessao_brinquedo){
		$this->sessao_brinquedo = $sessao_brinquedo;
	}
	
	public function getIngresso(){
		return $this->ingresso;
	}
	
	public function setIngresso($ingresso){
		$this->ingresso = $ingresso;
	}

	public function getAtiva_brinquedo(){
		return $this->ativa_brinquedo;
	}
	
	public function setAtiva_brinquedo($ativa_brinquedo){
		$this->ativa_brinquedo = $ativa_brinquedo;
	}
}
?>
