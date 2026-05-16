<?php
require_once '../php/ControllerConexao.php';
require_once 'Pacote.php';
require_once '../Ingresso/Ingresso.php';

class DaoPacote{
	private $conexao;
	
	private function conectar() {
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}
	
	private function desconectar(){
		$this->conexao = null;
	}
	
	public function inserir($pacote){
		$this->conectar();
		
		try{
			//montando a query
			$stmt = $this->conexao->prepare("INSERT INTO tbPacote (id_pacote, nome_pacote, tbIngresso_id_ingresso, quantidade_ingresso, valor_pacote, ativa_pacote ) VALUES (?, ?, ?, ?, ?, true)");
			//sequencia de parâmetros para o lugar dos ?
			$stmt->bindValue(1, $pacote->getId_pacote());
			$stmt->bindValue(2, $pacote->getNome_pacote());
			$stmt->bindValue(3, $pacote->getIngresso()->getId_ingresso());
			$stmt->bindValue(4, $pacote->getQuantidade_ingresso());
			$stmt->bindValue(5, $pacote->getValor_pacote());
			
			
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
			$vetPacote = null;
			$this->conectar();
			$stmt = $this->conexao->query("SELECT p.*, i.id_ingresso, i.valor_ingresso FROM tbPacote p, tbIngresso i where i.id_ingresso = p.tbIngresso_id_ingresso and ativa_pacote = 1");
			
			foreach ($stmt as $row){
				$pacote = new Pacote;
				$pacote->setId_pacote($row["id_pacote"]);
				$pacote->setNome_pacote($row["nome_pacote"]);
				$ingresso = new Ingresso;
				$ingresso->setId_ingresso($row["id_ingresso"]);
				$ingresso->setValor_ingresso($row["valor_ingresso"]);
				$pacote->setIngresso($ingresso);
				$pacote->setQuantidade_ingresso($row["quantidade_ingresso"]);
				$pacote->setValor_pacote($row["valor_pacote"]);
				
				$vetPacote[] = $pacote;
			}
			
			$this->desconectar();
			return $vetPacote;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}
	

public function consultarComFiltro($pacote){
		$this->conectar();
		
		try{
			$query = "SELECT p.*, i.id_ingresso, i.valor_ingresso FROM tbPacote p, tbIngresso i where i.id_ingresso = p.tbIngresso_id_ingresso and ativa_pacote = 1";
			$criterios = 0;
			
			if($pacote->getNome_pacote() != ""){
				$query =  $query . "nome_pacote = ? ";
				$criterios++;
			}
		
			
			//echo "[" . $query . "]";
			$stmt = $this->conexao->prepare($query);
			//sequencia de parâmetros para o lugar dos ?
			$pos = 0;
			if($pacote->getNome_pacote() != ""){
				$pos++;
				$stmt->bindValue($pos, $pacote->getNome_pacote());
			}
			
			//executando a query
			$stmt->execute();

			$vetPacote = null;
			foreach ($stmt as $row){
				$pacote = new Pacote;
				$pacote->setId_pacote($row["id_pacote"]);
				$pacote->setNome_pacote($row["nome_pacote"]);
				$ing = new Ingresso;
				$ing->setId_ingresso($row["id_ingresso"]);
				$ing->setValor_ingresso($row["valor_ingresso"]);
				$pacote->setIngresso($ing);
				$pacote->setQuantidade_ingresso($row["quantidade_ingresso"]);
				$pacote->setValor_pacote($row["valor_pacote"]);
				
				
				
				$vetPacote[] = $pacote;
			}
			
			$this->desconectar();
			return $vetPacote;
		}catch ( PDOException $ex ){
			echo "Erro:" .$ex->getMessage();
		}
		
	}
	
	public function excluir($id_pacote){
		try{
			$this->conectar();
			$qt = $this->conexao->exec("UPDATE tbPacote SET ativa_pacote = 0 where id_pacote =" . $id_pacote);
			$this->desconectar();
			return $qt;
		}catch (PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}	

	public function consultarPorId($id_pacote){
		try{
			$this->conectar();
			$stmt = $this->conexao->query("SELECT p.*, i.id_ingresso, i.valor_ingresso FROM tbPacote p, tbIngresso i where i.id_ingresso = p.tbIngresso_id_ingresso and p.id_pacote = " . $id_pacote);
			
			foreach ($stmt as $row){
				$pacote = new Pacote;				
				$pacote->setId_pacote($row["id_pacote"]);
				$pacote->setNome_pacote($row["nome_pacote"]);
				$ingresso = new Ingresso;
				$ingresso->setId_ingresso($row["id_ingresso"]);
				$ingresso->setValor_ingresso($row["valor_ingresso"]);
				$pacote->setIngresso($ingresso);
				$pacote->setQuantidade_ingresso($row["quantidade_ingresso"]);
				$pacote->setValor_pacote($row["valor_pacote"]);
				
			}
			
			$this->desconectar();
			return $pacote;
		}catch( PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}
	
	public function atualizar($pacote){
		try{
			$this->conectar();
			//montando a query
			$stmt = $this->conexao->prepare("UPDATE tbPacote set nome_pacote = ?, tbIngresso_id_ingresso = ?, quantidade_ingresso = ?, valor_pacote = ? where id_pacote = ?");
			//sequencia de parametros para o lugar dos ?
			$stmt->bindValue(1, $pacote->getNome_pacote());
			$stmt->bindValue(2, $pacote->getIngresso()->getId_ingresso());
			$stmt->bindValue(3, $pacote->getQuantidade_ingresso());
			$stmt->bindValue(4, $pacote->getValor_pacote());
			$stmt->bindValue(5, $pacote->getId_pacote());
			
			//executando a query
			$resultado = $stmt->execute();
			$this->desconectar();
			return $resultado;
		}catch (PDOException $ex){
				echo "Erro: ".$ex->getMessage();
		}
	}
}
?>
