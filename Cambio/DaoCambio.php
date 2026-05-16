<?php
require_once '../php/ControllerConexao.php';
require_once 'Cambio.php';

class DaoCambio{
	private $conexao;
	
	private function conectar(){
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}
	
	private function desconectar(){
		$this->conexao = null;
	}
	
	public function inserir($cambio){
		$this->conectar();
		
		try{
			//montando a query
			$stmt = $this->conexao->prepare("INSERT INTO tbCambio(data_cambio, valor_dolar, valor_peso, valor_euro) VALUES (?,?,?,?)");
			//sequencia de parâmetros para o lugar dos ?
			$stmt->bindValue(1, $cambio->getData_cambio());
			$stmt->bindValue(2, $cambio->getValor_dolar());
			$stmt->bindValue(3, $cambio->getValor_peso());
			$stmt->bindValue(4, $cambio->getValor_euro());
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
			$vetCambio = null;
			$this->conectar();
			$stmt = $this->conexao->query("SELECT * FROM tbCambio");

			foreach ($stmt as $row) {
				$cambio = new Cambio;
				$cambio->setData_cambio($row["data_cambio"]);
				$cambio->setValor_dolar($row["valor_dolar"]);
				$cambio->setValor_peso($row["valor_peso"]);
				$cambio->setValor_euro($row["valor_euro"]);
			
				$vetCambio[] = $cambio;
			}
			
			$this->desconectar();
			return $vetCambio;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}

	public function consultarComFiltro($cambio){
		$this->conectar();

		try{
			$query = "SELECT * FROM tbCambio where";
			$criterios = 0;

			if($cambio->getData_cambio() != ""){
				$query = $query . " data_cambio = ?";
				$criterios++;
			}

			//echo "[" . $query . "]";
			$stmt = $this->conexao->prepare($query);
			// sequencia de parâmetros para o lugar dos ?
			$pos = 0;
			if($cambio->getData_cambio() != ""){
				$pos++;
				$stmt->bindValue($pos, $cambio->getData_cambio());
			}
			// executando a query
			$stmt->execute();

			$vetCambio = null;
			foreach ($stmt as $row){
				$cambio = new Cambio;
				$cambio->setData_cambio($row["data_cambio"]);
				$cambio->setValor_dolar($row["valor_dolar"]);
				$cambio->setValor_peso($row["valor_peso"]);
				$cambio->setValor_euro($row["valor_euro"]);
				$vetCambio[] = $cambio;
			}

			$this->desconectar();
			return $vetCambio;
		}catch( PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}

	public function consultarPorData($data_cambio){
		try{
			$this->conectar();
			$stmt = $this->conexao->query("SELECT * FROM tbCambio where data_cambio=".$data_cambio);

			foreach ($stmt as $row) {
				$cambio = new Cambio;
				$cambio->setData_cambio($row["data_cambio"]);
				$cambio->setValor_dolar($row["valor_dolar"]);
				$cambio->setValor_peso($row["valor_peso"]);
				$cambio->setValor_euro($row["valor_euro"]);
			}

			$this->desconectar();
			return $cambio;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}

	public function atualizar($cambio){
		try{
			$this->conectar();
			$stmt = $this->conexao->prepare("UPDATE tbCambio set valor_dolar = ?, valor_peso = ?, valor_euro = ?  where data_cambio = ?");
			$stmt->bindValue(1, $cambio->getValor_dolar());
			$stmt->bindValue(2, $cambio->getValor_peso());
			$stmt->bindValue(3, $cambio->getValor_euro());
			$stmt->bindValue(4, $cambio->getData_cambio());

			$resultado = $stmt->execute();
			$this->desconectar();
			return $resultado;
		}catch (PDOException $ex){
				echo "Erro: ".$ex->getMessage();
		}
	}
}
?>
