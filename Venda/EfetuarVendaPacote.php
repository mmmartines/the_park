<?php
require_once '../php/VerificaSessao.php';

if(!isset($_SESSION['cliente'])){
	session_start();
session_id();
}

$sessao = new VerificaSessao;

$resultado = $sessao->verificarLogin();

if($resultado == false){
    session_destroy();
    header("Location:../Cliente/telaLogin.php?aviso=naoDeu");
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
				require_once ("../Pacote/DaoPacote.php");
				$daoPac = new DaoPacote;
				$vetPacote = $daoPac->consultar();	
				echo("<td><span>Pacote:</span></td><td> <select id_pacote='id_pacote' id='id_pacote'  name='id_pacote'>");
				foreach ($vetPacote as $item){
					echo("<option value=" . $item->getId_pacote() . ">" .$item->getNome_pacote()."(". $item->getValor_pacote() . ")</option>");
				}			
				echo("</select></td>");

				foreach ($vetPacote as $item){
					$idHidden = 'pacote' . $item->getId_pacote();
					echo("<input type='hidden' id=" . $idHidden ." name='pacote' value=". $item->getValor_pacote() .">");
				}			

				?> 
			</tr>
			<tr>
				<td><span>Quantidade: </span></td>
				<td><input type="text" id="quantidade" name="quantidade_pac"></td>
			</tr>
			
			<tr>
				<td><span>Total:</span></td>
				<td><input type="text"   id="valor_venda" name="valor_venda" readonly="readonly" value="0.00"></td>
			</tr>
			<tr>
		<td><input type="submit" value="Cadastrar"><input type="reset" value="Limpar">
		<input type="hidden" name="acao" value="cadastrarPacote">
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
