<?php
require_once '../php/ControllerConexao.php';
require_once 'Cliente.php';

class DaoCliente{
	private $conexao;
	
	private function conectar(){
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}
	
	private function desconectar(){
		$this->conexao = null;
	}
	
	public function inserir($cliente){
		$this->conectar();
		
		try{
			//montando a query
			$stmt = $this->conexao->prepare("INSERT INTO tbCliente(id_cliente, nome_cliente, data_nasc_cliente, rg_cliente, cpf_cliente, telefone_cliente, email_cliente, senha_cliente, ativa_cliente) VALUES (?,?,?,?,?,?,?,?, true)");
			//sequencia de parâmetros para o lugar dos ?
			$stmt->bindValue(1, $cliente->getId_cliente());
			$stmt->bindValue(2, $cliente->getNome_cliente());
			$stmt->bindValue(3, $cliente->getData_nasc_cliente());
			$stmt->bindValue(4, $cliente->getRg_cliente());
			$stmt->bindValue(5, $cliente->getCpf_cliente());
			$stmt->bindValue(6, $cliente->getTelefone_cliente());
			$stmt->bindValue(7, $cliente->getEmail_cliente());
			$stmt->bindValue(8, $cliente->getSenha_cliente());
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
			$vetCliente = null;
			$this->conectar();
			$stmt = $this->conexao->query("SELECT * FROM tbCliente where ativa_cliente = 1");

			foreach ($stmt as $row) {
				$cliente = new Cliente;
				$cliente->setId_cliente($row["id_cliente"]);
				$cliente->setNome_cliente($row["nome_cliente"]);
				$cliente->setData_nasc_cliente($row["data_nasc_cliente"]);
				$cliente->setRg_cliente($row["rg_cliente"]);
				$cliente->setCpf_cliente($row["cpf_cliente"]);
				$cliente->setTelefone_cliente($row["telefone_cliente"]);
				$cliente->setEmail_cliente($row["email_cliente"]);
				$cliente->setSenha_cliente($row["senha_cliente"]);
			
				$vetCliente[] = $cliente;
			}
			
			$this->desconectar();
			return $vetCliente;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}

	public function consultarComFiltro($cliente){
		$this->conectar();

		try{
			$query = "SELECT * FROM tbCliente where ativa_cliente = 1 and ";
			$criterios = 0;

			if($cliente->getNome_cliente() != ""){
				$query = $query . " nome_cliente = ?";
				$criterios++;
			}

			if($cliente->getTelefone_cliente() != ""){
				if ($criterios > 0) {
					$query .= " and";
				}
				$query .= " telefone_cliente = ?";
			}
			
			//echo "[" . $query . "]";
			$stmt = $this->conexao->prepare($query);
			// sequencia de parâmetros para o lugar dos ?
			$pos = 0;
			if($cliente->getNome_cliente() != ""){
				$pos++;
				$stmt->bindValue($pos, $cliente->getNome_cliente());
			}
			if($cliente->getTelefone_cliente() != ""){
				$pos++;
				$stmt->bindValue($pos, $cliente->getTelefone_cliente());
			}

			// executando a query
			$stmt->execute();

			$vetCliente = null;
			foreach ($stmt as $row){
				$cliente = new Cliente;
				$cliente->setId_cliente($row["id_cliente"]);
				$cliente->setNome_cliente($row["nome_cliente"]);
				$cliente->setData_nasc_cliente($row["data_nasc_cliente"]);
				$cliente->setRg_cliente($row["rg_cliente"]);
				$cliente->setCpf_cliente($row["cpf_cliente"]);				
				$cliente->setTelefone_cliente($row["telefone_cliente"]);
				$cliente->setEmail_cliente($row["email_cliente"]);
				$cliente->setSenha_cliente($row["senha_cliente"]);
				$vetCliente[] = $cliente;
			}

			$this->desconectar();
			return $vetCliente;
		}catch ( PDOException $ex ){
			echo"Erro:" .$ex->getMessage();
		}
		
	}

	public function excluir($id_cliente){
		try{
			$this->conectar();
			$qt = $this->conexao->exec("UPDATE tbCliente SET ativa_cliente = 0 where id_cliente = " . $id_cliente);
			$this->desconectar();
			return $qt;
		}catch (PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}	

	public function consultarPorId($id_cliente){
		try{
			$this->conectar();
			$stmt = $this->conexao->query("SELECT * FROM tbCliente where id_cliente=".$id_cliente.";");

			foreach ($stmt as $row) {
				$cliente = new Cliente;
				$cliente->setId_cliente($row["id_cliente"]);
				$cliente->setNome_cliente($row["nome_cliente"]);
				$cliente->setData_nasc_cliente($row["data_nasc_cliente"]);
				$cliente->setRg_cliente($row["rg_cliente"]);
				$cliente->setCpf_cliente($row["cpf_cliente"]);
				$cliente->setTelefone_cliente($row["telefone_cliente"]);
				$cliente->setEmail_cliente($row["email_cliente"]);
				$cliente->setSenha_cliente($row["senha_cliente"]);
				
			}

			$this->desconectar();
			return $cliente;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}	

	public function atualizar($cliente){
		try{
			$this->conectar();

			$stmt = $this->conexao->prepare("UPDATE tbCliente set nome_cliente = ?, data_nasc_cliente = ?, rg_cliente = ?, cpf_cliente = ?, telefone_cliente = ?, email_cliente = ?, senha_cliente = ? where id_cliente = ?");

			$stmt->bindValue(1, $cliente->getNome_cliente());
			$stmt->bindValue(2, $cliente->getData_nasc_cliente());
			$stmt->bindValue(3, $cliente->getRg_cliente());
			$stmt->bindValue(4, $cliente->getCpf_cliente());
			$stmt->bindValue(5, $cliente->getTelefone_cliente());
			$stmt->bindValue(6, $cliente->getEmail_cliente());
			$stmt->bindValue(7, $cliente->getSenha_cliente());
			$stmt->bindValue(8, $cliente->getId_cliente());

			$resultado = $stmt->execute();
			$this->desconectar();
			return $resultado;
		}catch (PDOException $ex){
				echo "Erro: ".$ex->getMessage();
		}
	}

	public function verificarLogin($cliente){
		$this->conectar();
		
		try{
			$stmt = $this->conexao->query("SELECT * FROM tbCliente WHERE email_cliente = '".$cliente->getEmail_cliente()."' and senha_cliente = '".$cliente->getSenha_cliente()."';");
			foreach ($stmt as $row){
			$cliente = new Cliente;
				$cliente->setId_cliente($row["id_cliente"]);
				$cliente->setNome_cliente($row["nome_cliente"]);
				$cliente->setData_nasc_cliente($row["data_nasc_cliente"]);
				$cliente->setRg_cliente($row["rg_cliente"]);
				$cliente->setCpf_cliente($row["cpf_cliente"]);
				$cliente->setTelefone_cliente($row["telefone_cliente"]);
				$cliente->setEmail_cliente($row["email_cliente"]);

			}
			
			$this->desconectar();
			return $cliente;
		}catch ( PDOException $ex ){
			echo "Erro: ".$ex->getMessage();
		}	
	}
}
?>
