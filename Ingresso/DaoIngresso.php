<?php
require_once '../php/ControllerConexao.php';
require_once 'Ingresso.php';

class DaoIngresso{
	private $conexao;
	
	private function conectar() {
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}
	
	private function desconectar(){
		$this->conexao = null;
	}
	
	public function inserir($ingresso){
		$this->conectar();
		
		try{
			//montando a query
			$stmt = $this->conexao->prepare("INSERT INTO tbIngresso (id_ingresso, tipo_ingresso, valor_ingresso, ativa_ingresso) VALUES (?, ?, ?, true)");
			//sequencia de parâmetros para o lugar dos ?
			$stmt->bindValue(1, $ingresso->getId_ingresso());
			$stmt->bindValue(2, $ingresso->getTipo_ingresso());
			$stmt->bindValue(3, $ingresso->getValor_ingresso());

			//executando a query
			$resultado = $stmt->execute();
			
			$this->desconectar();
			return $resultado;                          
		}catch (PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	
	}
	
	public function consultar(){
		try{
			$vetIngresso = null;
			$this->conectar();
			$stmt = $this->conexao->query("SELECT * FROM tbIngresso where ativa_ingresso = 1");
			
			foreach ($stmt as $row){
				$ingresso = new Ingresso;
				$ingresso->setId_ingresso($row["id_ingresso"]);
				$ingresso->setTipo_ingresso($row["tipo_ingresso"]);
				$ingresso->setValor_ingresso($row["valor_ingresso"]);
				$vetIngresso[] = $ingresso;
			}
			$this->desconectar();
			return $vetIngresso;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}
	
	public function consultarComFiltro($ingresso){
		$this->conectar();
		
		try{
			$query = "SELECT * FROM tbIngresso where id_ingresso = id_ingresso and ";
			$criterios = 0;
			
			if($ingresso->getTipo_ingresso() != ""){
				$query =  $query . "tipo_ingresso = ?";
				$criterios++;
			}
		
			
			//echo "[" . $query . "]";
			$stmt = $this->conexao->prepare($query);
			//sequencia de parâmetros para o lugar dos ?
			$pos = 0;
			if($ingresso->getTipo_ingresso() != ""){
				$pos++;
				$stmt->bindValue($pos, $ingresso->getTipo_ingresso());
			}
			
			//executando a query
			$stmt->execute();

			$vetIngresso = null;
			foreach ($stmt as $row){
				$ingresso = new Ingresso;
				$ingresso->setId_ingresso($row["id_ingresso"]);
				$ingresso->setTipo_ingresso($row["tipo_ingresso"]);
				$ingresso->setValor_ingresso($row["valor_ingresso"]);
				
				$vetIngresso[] = $ingresso;
			}
			
			$this->desconectar();
			return $vetIngresso;
		}catch ( PDOException $ex ){
			echo "Erro:" .$ex->getMessage();
		}
		
	}
		
	public function excluir($id_ingresso){
		try{
			$this->conectar();
			$qt = $this->conexao->exec(" UPDATE tbIngresso SET ativa_ingresso = 0 where id_ingresso = " . $id_ingresso);
			$this->desconectar();
			return $qt;
		}catch (PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}	
}
?>
