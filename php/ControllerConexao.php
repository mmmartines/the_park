<?php
class ControllerConexao{
	public $con = null;
	public $dbType = "mysql";
	
	//parâmetros de conexão
	public $host = "localhost";
	public $user = "root";
	public $senha = "matheusm31";
	public $db = "dbParque";
	
	public function pegarConexao(){
		try{
			//realiza a conexao
			//usando o padrao : new PDO("tipo_do_banco:host=ip_do_host;dbname=nome_da_base, "usuario", "senha");
			$this->con = new PDO($this->dbType . ":host=" . $this->host . ";dbname=" . $this->db, $this->user, $this->senha);
			return $this->con;
		}catch(PDOException $ex){
			echo "Erro: " . $ex->getMessage();
		}
	}
}
?>
