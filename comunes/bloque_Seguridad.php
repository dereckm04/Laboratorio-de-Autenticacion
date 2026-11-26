<?PHP
//bloque de seguridad
session_start();  
//comprueba que el usuario esta autenticado
// Se exigen DOS sesiones: la del login ("autenticado") y la que confirma
// que la fase del código 2FA fue exitosa ("doble_factor_ok").
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] != "SI" || empty($_SESSION['doble_factor_ok'])){
	// si no existe va a la p�gina de autenticado
	//Para Eliminar una sesi�n en particular. 

    unset($_SESSION['Usuario']);//libera la variable de sesi�n registrada

	session_destroy();//elimina la sesi�n actual, elimina cualquier dato de la sesi�n
	header("location:login.php");
	//salimos de este script
	exit();
}

	function nvl(&$var, $default="") {
		/* if $var is undefined, return $default, otherwise return $var */
		return isset($var) ? $var : $default;
	}//fin del la función

?>