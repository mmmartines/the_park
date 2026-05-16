<?php
class Cliente{
	private $id_cliente;
	private $nome_cliente;
	private $data_nasc_cliente;
	private $rg_cliente;
	private $cpf_cliente;
	private $telefone_cliente;
	private $email_cliente;
	private $senha_cliente;
	private $ativa_cliente;
	
	public function getId_cliente(){
		return $this->id_cliente;
	}
	
	public function setId_cliente($id_cliente){
		$this->id_cliente = $id_cliente;
	}
	
	public function getNome_cliente(){
		return $this->nome_cliente;
	}
	
	public function setNome_cliente($nome_cliente){
		$this->nome_cliente = $nome_cliente;
	}
	
	public function getData_nasc_cliente(){
		return $this->data_nasc_cliente;
	}
	
	public function setData_nasc_cliente($data_nasc_cliente){
		$this->data_nasc_cliente = $data_nasc_cliente;
	}
	
	public function getRg_cliente(){
		return $this->rg_cliente;
	}
	
	public function setRg_cliente($rg_cliente){
		$this->rg_cliente = $rg_cliente;
	}

   public function getCpf_cliente(){
		return $this->cpf_cliente;
	}
	
	public function setCpf_cliente($cpf_cliente){
		$this->cpf_cliente = $cpf_cliente;
	}
   
   public function getTelefone_cliente(){
		return $this->telefone_cliente;
	}
	
	public function setTelefone_cliente($telefone_cliente){
		$this->telefone_cliente = $telefone_cliente;
	}
	
	public function getEmail_cliente(){
		return $this->email_cliente;
	}
	
	public function setEmail_cliente($email_cliente){
		$this->email_cliente = $email_cliente;
	}
    
   public function getSenha_cliente(){
		return $this->senha_cliente;
	}	
	public function setSenha_cliente($senha_cliente){
		$this->senha_cliente = $senha_cliente;
	}
	public function getAtiva_cliente(){
		return $this->ativa_cliente;
	}	
	public function setAtiva_cliente($ativa_cliente){
		$this->ativa_cliente = $ativa_cliente;
	}
}
?>
