<?php
class ADM{
	private $id_adm;
	private $nome_adm;
	private $data_nasc_adm;
	private $rg_adm;
	private $cpf_adm;
	private $telefone_adm;
	private $email_adm;
	private $senha_adm;
	private $ativa_adm;
	
	public function getId_adm(){
		return $this->id_adm;
	}
	
	public function setId_adm($id_adm){
		$this->id_adm = $id_adm;
	}
	
	public function getNome_adm(){
		return $this->nome_adm;
	}
	
	public function setNome_adm($nome_adm){
		$this->nome_adm = $nome_adm;
	}
	
	public function getData_nasc_adm(){
		return $this->data_nasc_adm;
	}
	
	public function setData_nasc_adm($data_nasc_adm){
		$this->data_nasc_adm = $data_nasc_adm;
	}
	
	public function getRg_adm(){
		return $this->rg_adm;
	}
	
	public function setRg_adm($rg_adm){
		$this->rg_adm = $rg_adm;
	}

   public function getCpf_adm(){
		return $this->cpf_adm;
	}
	
	public function setCpf_adm($cpf_adm){
		$this->cpf_adm = $cpf_adm;
	}
   
   public function getTelefone_adm(){
		return $this->telefone_adm;
	}
	
	public function setTelefone_adm($telefone_adm){
		$this->telefone_adm = $telefone_adm;
	}
	
	public function getEmail_adm(){
		return $this->email_adm;
	}
	
	public function setEmail_adm($email_adm){
		$this->email_adm = $email_adm;
	}
    
   public function getSenha_adm(){
		return $this->senha_adm;
	}	
	public function setSenha_adm($senha_adm){
		$this->senha_adm = $senha_adm;
	}

	public function getAtiva_adm(){
		return $this->ativa_adm;
	}	
	public function setAtiva_adm($ativa_adm){
		$this->ativa_adm = $ativa_adm;
	}
}
?>
