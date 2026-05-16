<?php
require_once '../php/ControllerConexao.php';
require_once 'Venda.php';
require_once 'VendaIngresso.php';
require_once '../Cliente/Cliente.php';
require_once '../Ingresso/Ingresso.php';

class DaoVenda{
	private $conexao;
	private function conectar() {
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}	
	private function desconectar(){
		$this->conexao = null;
	}
	public function inserir($venda){
		$this->conectar();
		try{
			$stmt = $this->conexao->prepare("INSERT INTO tbVenda(id_venda, data_venda, valor_venda, tbCliente_id_cliente) VALUES (?,?,?,?)");
			//sequencia de parametros para o lugar dos ?
			$stmt->bindValue(1, $venda->getId_venda());
			$stmt->bindValue(2, $venda->getData_venda());
			$stmt->bindValue(3, $venda->getValor_venda());
			$stmt->bindValue(4, $venda->getCliente()->getId_cliente());
			//executando a query
			$resultado = $stmt->execute();
			$this->desconectar();
			
			$resultado = $this->pegarId();
			
			return $resultado;
		}catch (PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}

	public function pegarId(){
		//echo "entrou no pegar id";
		$this->conectar();
		try{
			//echo "entrou no try";
			$stmt = $this->conexao->query("SELECT MAX(id_venda) as id_venda FROM tbVenda");
			$id = null;
			foreach($stmt as $row){
				//echo ("entrou no foreach" . $row["id_venda"]) ;
				$id = $row["id_venda"];
			}
			$this->desconectar();
			//echo "aki";
			return $id;
		}catch (PDOException $ex){
			echo "Erro: " .$ex->getMessage();
		}
	}

	
	
/*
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
		
	}*/
}
?>
