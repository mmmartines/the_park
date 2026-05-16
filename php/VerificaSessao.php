<?php
	class VerificaSessao{
		function verificarLogin() {
			if(isset($_SESSION['cliente'])){
				return true;
			}else{
				return false;
			echo "<script type='text/javascript'> alert('Erro ao logar.'); </script>"; 				
			}
		}
		function verificarLoginADM() {
			if(isset($_SESSION['adm'])){
				return true;
			}else{
				return false;
			}
		}
	}

?>
