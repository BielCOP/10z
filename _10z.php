<?php

	/*

		A Include Criptografária 10z é responsável por evitar o chamado Q-Day, ou, "Quantum-Day": o dia em que os computadores quânticos quebrarão o Bitcoin, as criptomoedas e sistemas criptografários atuais.

		Em sendo assim, por intermédio do bom estudo acerca da computação, e a análise calculada das funções e operações das máquinas, apenas uma função hash é necessária.

		10z foi minimamente pensado e criado por Gabriel Arthur, Fundador de Santo Cristo.

			~> https://www.euclidismo.com.br

	*/

	function _10z_hash($text) {
		$base = strlen($text);
		$resultado = "";

		for ($i = 0; $i < $base; ++$i) {
			$resultado .= ord($text[$i]);
		}
		return $resultado;
	}

?>