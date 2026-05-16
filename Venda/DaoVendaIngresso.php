<?php
require_once '../php/ControllerConexao.php';
require_once 'VendaIngresso.php';
require_once 'ControllerVenda.php';
require_once 'Venda.php';
require_once 'DaoVenda.php';
require_once '../Ingresso/Ingresso.php';
require_once '../Cliente/Cliente.php';

class DaoVendaIngresso{
	private $conexao;

	private function conectar() {
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}

	private function desconectar(){
		$this->conexao = null;
	}

	public function inserir($VIngressos){
		$this->conectar();
		try{
			foreach ($VIngressos as $venI) {
				$stmt = $this->conexao->prepare("INSERT INTO tbVendaIngresso(tbVenda_id_venda, tbIngresso_id_ingresso, quantidade_ing) VALUES (?,?,?);");
				$teste = "INSERT INTO tbVendaIngresso(tbVenda_id_venda, tbIngresso_id_ingresso, quantidade_ing) VALUES (".$venI->getVenda().", ". $venI->getIngresso()->getId_ingresso().", ". $venI->getQuantidade_ing().");";
				//echo $teste;
				//sequencia de parametros para o lugar dos ?
				$stmt->bindValue(1, $venI->getVenda());
				$stmt->bindValue(2, $venI->getIngresso()->getId_ingresso());
				$stmt->bindValue(3, $venI->getQuantidade_ing());
				$resultado = $stmt->execute();
			}	
			$resultado = "ok";
			$this->desconectar();
			return $resultado;
		}catch (PDOException $ex){
			echo "Erro: ".$ex->getMessage();
		}
	}
	
	public function consultar(){
		try{
			$vetVenI = null;
			$this->conectar();
			$stmt = $this->conexao->query("select v.id_venda,v.data_venda, v.tbCliente_id_cliente, c.nome_cliente, i.id_ingresso, i.tipo_ingresso, i.valor_ingresso, vi.quantidade_ing, v.valor_venda from tbVendaIngresso vi, tbVenda v, tbIngresso i, tbCliente c where tbVenda_id_venda = v.id_venda and tbIngresso_id_ingresso = i.id_ingresso and tbCliente_id_cliente = c.id_cliente; ");
			
			foreach ($stmt as $row){
				$venI = new VendaIngresso;
				
				$venda = new Venda;
				$venda->setId_venda($row["id_venda"]);
				$venda->setData_venda($row["data_venda"]);
				$venda->setValor_venda($row["valor_venda"]);
				$venda->setCliente($row["tbCliente_id_cliente"]);
				$venI->setVenda($venda);
				
				//$cliente = new Cliente;
				//$cliente->setId_cliente($row["id_cliente"]);
				//$cliente->setNome_cliente($row["nome_cliente"]);
				//$venda->setCliente($row[$cliente]);
				
				$ingresso = new Ingresso;
				$ingresso->setId_ingresso($row["id_ingresso"]);
				$ingresso->setValor_ingresso($row["valor_ingresso"]);
				$ingresso->setTipo_ingresso($row["tipo_ingresso"]);
				$venI->setIngresso($ingresso);
				
				$venI->setQuantidade_ing($row["quantidade_ing"]);
				$vetVenI[] = $venI;
			}
			
			$this->desconectar();
			return $vetVenI;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}

	public function consultarComFiltro($venI){
		$this->conectar();
		try{
			$query = "select v.id_venda,v.data_venda, v.tbCliente_id_cliente, c.nome_cliente, i.id_ingresso, i.tipo_ingresso, i.valor_ingresso, vi.quantidade_ing, v.valor_venda from tbVendaIngresso vi, tbVenda v, tbIngresso i, tbCliente c where tbVenda_id_venda = v.id_venda and tbIngresso_id_ingresso = i.id_ingresso and tbCliente_id_cliente = c.id_cliente and data_venda BETWEEN ";
			$criterios = 0;

			if($venI->getData1() != ""){
				$query = $query . "?";
				$criterios++;
			}

			if($venI->getData2() != ""){
				if ($criterios > 0) {
					$query .= " AND ";
				}
				$query = $query . "?";
			}
			//echo "[" . $query . "]";
			$stmt = $this->conexao->prepare($query);
			// sequencia de parâmetros para o lugar dos ?
			$pos = 0;
			if($venI->getData1() != ""){
				$pos++;
				$stmt->bindValue($pos, $venI->getData1());
			}
			if($venI->getData2() != ""){
				$pos++;
				$stmt->bindValue($pos, $venI->getData2());
			}
			
			// executando a query
			$stmt->execute();
			$vetVenI = null;
			foreach ($stmt as $row){
				$venI = new VendaIngresso;
				
				$venda = new Venda;
				$venda->setId_venda($row["id_venda"]);
				$venda->setData_venda($row["data_venda"]);
				$venda->setValor_venda($row["valor_venda"]);
				$venda->setCliente($row["tbCliente_id_cliente"]);
				$venI->setVenda($venda);
				
				//$cliente = new Cliente;
				//$cliente->setId_cliente($row["id_cliente"]);
				//$cliente->setNome_cliente($row["nome_cliente"]);
				//$venda->setCliente($row[$cliente]);
				
				$ingresso = new Ingresso;
				$ingresso->setId_ingresso($row["id_ingresso"]);
				$ingresso->setValor_ingresso($row["valor_ingresso"]);
				$ingresso->setTipo_ingresso($row["tipo_ingresso"]);
				$venI->setIngresso($ingresso);
				
				$venI->setQuantidade_ing($row["quantidade_ing"]);
				$vetVenI[] = $venI;
			}
			
			$this->desconectar();
			return $vetVenI;
		}catch ( PDOException $ex ){
			echo "Erro:" .$ex->getMessage();
		}
		
	}
}
?>
