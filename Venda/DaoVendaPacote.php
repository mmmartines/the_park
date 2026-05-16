<?php
require_once '../php/ControllerConexao.php';
require_once 'VendaPacote.php';
require_once 'ControllerVenda.php';
require_once 'Venda.php';
require_once 'DaoVenda.php';
require_once '../Pacote/Pacote.php';
require_once '../Cliente/Cliente.php';

class DaoVendaPacote{
	private $conexao;

	private function conectar() {
		$ccon = new ControllerConexao;
		$this->conexao = $ccon->pegarConexao();
	}

	private function desconectar(){
		$this->conexao = null;
	}

	public function inserir($VPacotes){
		$this->conectar();
		try{
			foreach ($VPacotes as $venP) {
				$stmt = $this->conexao->prepare("INSERT INTO tbVendaPacote(tbVenda_id_venda, tbPacote_id_pacote, quantidade_pac) VALUES (?,?,?);");
				//$teste = "INSERT INTO tbVendaIngresso(tbVenda_id_venda, tbIngresso_id_ingresso, quantidade_ing) VALUES (".$venI->getVenda().", ". $venI->getIngresso()->getId_ingresso().", ". $venI->getQuantidade_ing().");";
				//echo $teste;
				//sequencia de parametros para o lugar dos ?
				$stmt->bindValue(1, $venP->getVenda());
				$stmt->bindValue(2, $venP->getPacote()->getId_pacote());
				$stmt->bindValue(3, $venP->getQuantidade_pac());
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
			$stmt = $this->conexao->query("select v.id_venda,v.data_venda, v.tbCliente_id_cliente, c.nome_cliente, p.id_pacote, p.nome_pacote, p.valor_pacote, vp.quantidade_pac, v.valor_venda from tbVendaPacote vp, tbVenda v, tbPacote p, tbCliente c where tbVenda_id_venda = v.id_venda and tbPacote_id_pacote = p.id_pacote;");
			
			foreach ($stmt as $row){
				$venP = new VendaPacote;
				
				$venda = new Venda;
				$venda->setId_venda($row["id_venda"]);
				$venda->setData_venda($row["data_venda"]);
				$venda->setValor_venda($row["valor_venda"]);
				$venda->setCliente($row["tbCliente_id_cliente"]);
				$venP->setVenda($venda);
				
				//$cliente = new Cliente;
				//$cliente->setId_cliente($row["id_cliente"]);
				//$cliente->setNome_cliente($row["nome_cliente"]);
				//$venda->setCliente($row[$cliente]);
				
				$pacote = new Pacote;
				$pacote->setId_pacote($row["id_pacote"]);
				$pacote->setValor_pacote($row["valor_pacote"]);
				$pacote->setNome_pacote($row["nome_pacote"]);
				$venP->setPacote($pacote);
				
				$venP->setQuantidade_pac($row["quantidade_pac"]);
				$vetVenP[] = $venP;
			}
			
			$this->desconectar();
			return $vetVenP;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
	}

	public function consultarComFiltro($venP){
		$this->conectar();
		try{
			$query = "select v.id_venda,v.data_venda, v.tbCliente_id_cliente, c.nome_cliente, p.id_pacote, p.nome_pacote, p.valor_pacote, vp.quantidade_pac, v.valor_venda from tbVendaPacote vp, tbVenda v, tbPacote p, tbCliente c where tbVenda_id_venda = v.id_venda and tbPacote_id_pacote = p.id_pacote and tbCliente_id_cliente = c.id_cliente and data_venda BETWEEN ";
			$criterios = 0;

			if($venP->getData1() != ""){
				$query = $query . "?";
				$criterios++;
			}

			if($venP->getData2() != ""){
				if ($criterios > 0) {
					$query .= " AND ";
				}
				$query = $query . "?";
			}
			//echo "[" . $query . "]";
			$stmt = $this->conexao->prepare($query);
			// sequencia de parâmetros para o lugar dos ?
			$pos = 0;
			if($venP->getData1() != ""){
				$pos++;
				$stmt->bindValue($pos, $venP->getData1());
			}
			if($venP->getData2() != ""){
				$pos++;
				$stmt->bindValue($pos, $venP->getData2());
			}
			
			// executando a query
			$stmt->execute();
			$vetVenP = null;
			foreach ($stmt as $row){
				$venP = new VendaPacote;
				
				$venda = new Venda;
				$venda->setId_venda($row["id_venda"]);
				$venda->setData_venda($row["data_venda"]);
				$venda->setValor_venda($row["valor_venda"]);
				$venda->setCliente($row["tbCliente_id_cliente"]);
				$venP->setVenda($venda);
				
				//$cliente = new Cliente;
				//$cliente->setId_cliente($row["id_cliente"]);
				//$cliente->setNome_cliente($row["nome_cliente"]);
				//$venda->setCliente($row[$cliente]);
				
				$pacote = new Pacote;
				$pacote->setId_pacote($row["id_pacote"]);
				$pacote->setValor_pacote($row["valor_pacote"]);
				$pacote->setNome_pacote($row["nome_pacote"]);
				$venP->setPacote($pacote);
				
				$venP->setQuantidade_pac($row["quantidade_pac"]);
				$vetVenP[] = $venP;
			}
			
			$this->desconectar();
			return $vetVenP;
		}catch ( PDOException $ex ){
			echo "Erro:".$ex->getMessage();
		}
		
	}
}
?>
