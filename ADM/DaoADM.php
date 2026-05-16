<?php
require_once '../php/ControllerConexao.php';
require_once 'ADM.php';

class DaoADM{
	private $conexao;
	
	private function conectar(){
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}
	
	private function desconectar(){
		$this->conexao = null;
	}
	
	public function inserir($adm){

		$this->conectar();
		try{
			//montando a query
			$stmt = $this->conexao->prepare("INSERT INTO tbAdministrador(id_adm, nome_adm, data_nasc_adm, rg_adm, cpf_adm, telefone_adm, email_adm, senha_adm, ativa_adm) VALUES (?,?,?,?,?,?,?,?, true)");
			//sequencia de parametros para o lugar dos ?
			$stmt->bindValue(1, $adm->getId_adm());
			$stmt->bindValue(2, $adm->getNome_adm());
			$stmt->bindValue(3, $adm->getData_nasc_adm());
			$stmt->bindValue(4, $adm->getRg_adm());
			$stmt->bindValue(5, $adm->getCpf_adm());
			$stmt->bindValue(6, $adm->getTelefone_adm());
			$stmt->bindValue(7, $adm->getEmail_adm());
			$stmt->bindValue(8, $adm->getSenha_adm());
			//executando a query
			$resultado = $stmt->execute();
			
			$this->desconectar();
			return $resultado;
		}catch (PDOException $ex){
			echo "Erro: " .$ex->getMessage();
		}
	
	}

	public function consultar(){
		try{
			$vetAdm = null;
			$this->conectar();
			$stmt = $this->conexao->query("SELECT * FROM tbAdministrador where ativa_adm = 1");

			foreach ($stmt as $row) {
				$adm = new ADM;
				$adm->setId_adm($row["id_adm"]);
				$adm->setNome_adm($row["nome_adm"]);
				$adm->setData_nasc_adm($row["data_nasc_adm"]);
				$adm->setRg_adm($row["rg_adm"]);
				$adm->setCpf_adm($row["cpf_adm"]);
				$adm->setTelefone_adm($row["telefone_adm"]);
				$adm->setEmail_adm($row["email_adm"]);
				$adm->setSenha_adm($row["senha_adm"]);
				$vetAdm[] = $adm;
			}
			
			$this->desconectar();
			return $vetAdm;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}

	public function consultarComFiltro($adm){
		$this->conectar();

		try{
			$query = "SELECT * FROM tbAdministrador where ativa_adm = 1 and";
			$criterios = 0;

			if($adm->getNome_adm() != ""){
				$query = $query . " nome_adm = ?";
				$criterios++;
			}

			if($adm->getTelefone_adm() != ""){
				if ($criterios > 0) {
					$query .= " and";
				}
				$query .= " telefone_adm = ?";
			}
			
			//echo "[" . $query . "]";
			$stmt = $this->conexao->prepare($query);
			// sequencia de parâmetros para o lugar dos ?
			$pos = 0;
			if($adm->getNome_adm() != ""){
				$pos++;
				$stmt->bindValue($pos, $adm->getNome_adm());
			}
			if($adm->getTelefone_adm() != ""){
				$pos++;
				$stmt->bindValue($pos, $adm->getTelefone_adm());
			}

			// executando a query
			$stmt->execute();

			$vetAdm = null;
			foreach ($stmt as $row){
				$adm = new ADM;
				$adm->setId_adm($row["id_adm"]);
				$adm->setNome_adm($row["nome_adm"]);
				$adm->setData_nasc_adm($row["data_nasc_adm"]);
				$adm->setRg_adm($row["rg_adm"]);
				$adm->setCpf_adm($row["cpf_adm"]);				
				$adm->setTelefone_adm($row["telefone_adm"]);
				$adm->setEmail_adm($row["email_adm"]);
				$adm->setSenha_adm($row["senha_adm"]);
				$vetAdm[] = $adm;
			}

			$this->desconectar();
			return $vetAdm;
		}catch ( PDOException $ex ){
			echo"Erro:" .$ex->getMessage();
		}
		
	}

	public function excluir($id_adm){
		try{
			$this->conectar();
			$qt = $this->conexao->exec("UPDATE tbAdministrador SET ativa_adm = 0 where id_adm =" . $id_adm.";");
			$this->desconectar();
			return $qt;
		}catch(PDOException $ex){
			echo"Erro: ".$ex->getMessage();
		}
	}	

	public function consultarPorId($id_adm){
		try{
			$this->conectar();
			$stmt = $this->conexao->query("SELECT * FROM tbAdministrador where id_adm= ".$id_adm.";");

			foreach ($stmt as $row) {
				$adm = new ADM;
				$adm->setId_adm($row["id_adm"]);
				$adm->setNome_adm($row["nome_adm"]);
				$adm->setData_nasc_adm($row["data_nasc_adm"]);
				$adm->setRg_adm($row["rg_adm"]);
				$adm->setCpf_adm($row["cpf_adm"]);
				$adm->setTelefone_adm($row["telefone_adm"]);
				$adm->setEmail_adm($row["email_adm"]);
				$adm->setSenha_adm($row["senha_adm"]);
				
			}

			$this->desconectar();
			return $adm;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}

	public function atualizar($adm){
		try{
			$this->conectar();

			$stmt = $this->conexao->prepare("UPDATE tbAdministrador set nome_adm = ?, data_nasc_adm = ?, rg_adm = ?, cpf_adm = ?, telefone_adm = ?, email_adm = ?, senha_adm = ? where id_adm = ?");

			$stmt->bindValue(1, $adm->getNome_adm());
			$stmt->bindValue(2, $adm->getData_nasc_adm());
			$stmt->bindValue(3, $adm->getRg_adm());
			$stmt->bindValue(4, $adm->getCpf_adm());
			$stmt->bindValue(5, $adm->getTelefone_adm());
			$stmt->bindValue(6, $adm->getEmail_adm());
			$stmt->bindValue(7, $adm->getSenha_adm());
			$stmt->bindValue(8, $adm->getId_adm());
			
			$resultado = $stmt->execute();
			$this->desconectar();
			return $resultado;
		}catch (PDOException $ex){
				echo "Erro: ".$ex->getMessage();
		}
	}
	
	public function verificarLogin($adm){
		$this->conectar();
		
		try{
			$stmt = $this->conexao->query("SELECT * FROM tbAdministrador WHERE email_adm = '" .$adm->getEmail_adm(). "' and senha_adm = '".$adm->getSenha_adm()."';");
			
			foreach ($stmt as $row){
				$adm = new ADM;
				$adm->setId_adm($row["id_adm"]);
				$adm->setNome_adm($row["nome_adm"]);
				$adm->setEmail_adm($row["email_adm"]);
				
				$vetADM[] = $adm;
			}
			
			$this->desconectar();
			if(isset($vetADM)){
				return $vetADM;
			}else{
				return false;
			}
		}catch (PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}
}
?>
