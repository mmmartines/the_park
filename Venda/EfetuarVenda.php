<?php
require_once '../php/VerificaSessao.php';

if(!isset($_SESSION['cliente'])){
	session_start();
//session_id();
}

$sessao = new VerificaSessao;

$resultado = $sessao->verificarLogin();

if($resultado == false){
    session_destroy();
    header("Location:../Cliente/telaLogin.php?aviso=naoDeu");
}else{

}
?>
<html>
<head>
	<?php
	include_once '../html/head.html';
?>

</head>
<body>
<div id="titulo">
		<?php 
		include_once '../html/titulo.html';
		?>
</div>
	<div id="menuCliente">
			<?php
		include_once '../html/menuInicioCliente.html';
	?>
	</div>
<div id="site">
	
	<div id="formularioADM">
		<form id="formulario" action="ControllerVenda.php" method="POST">
		<h1>Compra de Ingressos</h1><br>
		<?php echo ('<input type="hidden" name="id_cliente" id="id_cliente" value="'. $_SESSION['id_cliente'].'">');?>	
		<table>
			<tr>
				<td><span>Data</span></td>
				<td>
					<?php
					echo ("<input type='text' name='data' DISABLED value='".date('d/m/Y')."'>");
					?>
				</td>
			</tr>
			<tr>
			<?php 
				require_once ("../Ingresso/DaoIngresso.php");
				$daoIng = new DaoIngresso;
				$vetIngresso = $daoIng->consultar();	
				echo("<td><span>Ingresso:</span></td><td> <select id_ingresso='id_ingresso' id='id_ingresso'  name='id_ingresso'>");
				foreach ($vetIngresso as $item){
					echo("<option value=" . $item->getId_ingresso() . ">" .$item->getTipo_ingresso()."(". $item->getValor_ingresso() . ")</option>");
				}			
				echo("</select></td>");

				foreach ($vetIngresso as $item){
					$idHidden = 'ingresso' . $item->getId_ingresso();
					echo("<input type='hidden' id=" . $idHidden ." name='ingresso' value=". $item->getValor_ingresso() .">");
				}			

				?> 
			</tr>
			<tr>
				<td><span>Quantidade: </span></td>
				<td><input type="text" id="quantidadeI" name="quantidade_ing"></td>
			</tr>
			
			<tr>
				<td><span>Total:</span></td>
				<td><input type="text"   id="valor_venda" name="valor_venda" readonly="readonly" value="0.00"></td>
			</tr>
			<tr>
		<td><input type="submit" value="Cadastrar"><input type="reset" value="Limpar">
		<input type="hidden" name="acao" value="cadastrarIngresso">
		</tr>
		</table>
		</form>
	</div>
	</div>
	<div id="rodape">
		<?php
		include_once '../html/rodape.html';
	?>
	</div>
</body>
</html>
