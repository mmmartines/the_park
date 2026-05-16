<?php
require_once '../php/ControllerConexao.php';
require_once 'Brinquedo.php';

class DaoBrinquedo{
	private $conexao;
	
	private function conectar() {
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}
	
	private function desconectar(){
		$this->conexao = null;
	}
	
	public function inserir($brinquedo){
		$this->conectar();
		
		try{
			//montando a query
			$stmt = $this->conexao->prepare("INSERT INTO tbBrinquedo (id_brinquedo, nome_brinquedo, imagem_brinquedo, sessao_brinquedo, capacidade_brinquedo, tbIngresso_id_ingresso, ativa_brinquedo) VALUES (?, ?, ?, ?, ?, ?, true)");
			//sequencia de parametros para o lugar dos ?
			$stmt->bindValue(1, $brinquedo->getId_brinquedo());
			$stmt->bindValue(2, $brinquedo->getNome_brinquedo());
			$stmt->bindValue(3, $brinquedo->getImagem_brinquedo());
			$stmt->bindValue(4, $brinquedo->getSessao_brinquedo());
			$stmt->bindValue(5, $brinquedo->getCapacidade_brinquedo());
			$stmt->bindValue(6, $brinquedo->getIngresso()->getId_ingresso());
			
			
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
			$vetBrinquedo = null;
			$this->conectar();
			$stmt = $this->conexao->query("SELECT b.*, i.id_ingresso, i.valor_ingresso FROM tbBrinquedo b, tbIngresso i where i.id_ingresso = b.tbIngresso_id_ingresso and ativa_brinquedo = 1");
			
			foreach ($stmt as $row){
				$brinquedo = new Brinquedo;
				$brinquedo->setId_brinquedo($row["id_brinquedo"]);
				$brinquedo->setNome_brinquedo($row["nome_brinquedo"]);
				$brinquedo->setImagem_brinquedo($row["imagem_brinquedo"]);
				$brinquedo->setSessao_brinquedo($row["sessao_brinquedo"]);
				$brinquedo->setCapacidade_brinquedo($row["capacidade_brinquedo"]);
				
				$ingresso = new Ingresso;
				$ingresso->setId_ingresso($row["id_ingresso"]);
				$ingresso->setValor_ingresso($row["valor_ingresso"]);
				$brinquedo->setIngresso($ingresso);
				$vetBrinquedo[] = $brinquedo;
			}
			
			$this->desconectar();
			return $vetBrinquedo;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}
	

public function consultarComFiltro($brinquedo){
		$this->conectar();
		
		try{
			$query = "SELECT b.*, i.id_ingresso, i.valor_ingresso FROM tbBrinquedo b, tbIngresso i where i.id_ingresso = b.tbIngresso_id_ingresso and ativa_brinquedo = 1 and";
			$criterios = 0;
			
			if($brinquedo->getNome_brinquedo() != ""){
				$query =  $query . "nome_brinquedo = ?";
				$criterios++;
			}
		
			
			//echo "[" . $query . "]";
			$stmt = $this->conexao->prepare($query);
			//sequencia de parâmetros para o lugar dos ?
			$pos = 0;
			if($brinquedo->getNome_brinquedo() != ""){
				$pos++;
				$stmt->bindValue($pos, $brinquedo->getNome_brinquedo());
			}
			
			//executando a query
			$stmt->execute();

			$vetBrinquedo = null;
			foreach ($stmt as $row){
				$brinquedo = new Brinquedo;
				$brinquedo->setId_brinquedo($row["id_brinquedo"]);
				$brinquedo->setNome_brinquedo($row["nome_brinquedo"]);
				$brinquedo->setImagem_brinquedo($row["imagem_brinquedo"]);
				$brinquedo->setSessao_brinquedo($row["sessao_brinquedo"]);
				$brinquedo->setCapacidade_brinquedo($row["capacidade_brinquedo"]);
				
				$ing = new Ingresso;
				$ing->setId_ingresso($row["id_ingresso"]);
				$ing->setValor_ingresso($row["valor_ingresso"]);
				$brinquedo->setIngresso($ing);
				
				$vetBrinquedo[] = $brinquedo;
			}
			
			$this->desconectar();
			return $vetBrinquedo;
		}catch ( PDOException $ex ){
			echo "Erro:" .$ex->getMessage();
		}
		
	}
	
	public function excluir($id_brinquedo){
		try{
			$this->conectar();
			$qt = $this->conexao->exec("UPDATE tbBrinquedo SET ativa_brinquedo = 0 where id_brinquedo =  " . $id_brinquedo);
			$this->desconectar();
			return $qt;
		}catch (PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}	

	public function consultarPorId($id_brinquedo){
		try{
			$this->conectar();
			$stmt = $this->conexao->query("SELECT b.*, i.id_ingresso, i.valor_ingresso FROM tbBrinquedo b, tbIngresso i where i.id_ingresso = b.tbIngresso_id_ingresso and b.id_brinquedo = " . $id_brinquedo);
			
			foreach ($stmt as $row){
				$brinquedo = new Brinquedo;				
				$brinquedo->setId_brinquedo($row["id_brinquedo"]);
				$brinquedo->setNome_brinquedo($row["nome_brinquedo"]);
				$brinquedo->setImagem_brinquedo($row["imagem_brinquedo"]);
				$brinquedo->setSessao_brinquedo($row["sessao_brinquedo"]);
				$brinquedo->setCapacidade_brinquedo($row["capacidade_brinquedo"]);
				
				$ing = new Ingresso;
				$ing->setId_ingresso($row["id_ingresso"]);
				$ing->setValor_ingresso($row["valor_ingresso"]);
				$brinquedo->setIngresso($ing);
			}
			
			$this->desconectar();
			return $brinquedo;
		}catch( PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}
	
	public function atualizar($brinquedo){
		try{
			$this->conectar();
			//montando a query
			$stmt = $this->conexao->prepare("UPDATE tbBrinquedo set nome_brinquedo = ?, imagem_brinquedo = ?, sessao_brinquedo = ?, capacidade_brinquedo = ?, tbIngresso_id_ingresso = ? where id_brinquedo = ?");
			//sequencia de parametros para o lugar dos ?
			$stmt->bindValue(1, $brinquedo->getNome_brinquedo());
			$stmt->bindValue(2, $brinquedo->getImagem_brinquedo());
			$stmt->bindValue(3, $brinquedo->getSessao_brinquedo());
			$stmt->bindValue(4, $brinquedo->getCapacidade_brinquedo());
			$stmt->bindValue(5, $brinquedo->getIngresso()->getId_ingresso());
			$stmt->bindValue(6, $brinquedo->getId_brinquedo());
			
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
