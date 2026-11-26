<?php

class mod_db
{
	private $conexion; // Conexión a la base de datos
	private $perpage = 5; // Cantidad de registros por página
	private $total;
	private $pagecut_query;
	private $debug = false; // Cambiado a false para mantener la configuración original

	public function __construct($usuarioBD = null, $claveBD = null)
	{
		
		##### Setting SQL Vars #####
		$sql_host = "localhost";
		$sql_name = "company_info";
		$sql_user = "lab2fa_user";   // usuario con privilegios mínimos (NO root)
		$sql_pass = "Lab2fa_Clave123";
		if ($usuarioBD !== null) {    // permite conectar con otra cuenta (p.ej. solo lectura)
			$sql_user = $usuarioBD;
			$sql_pass = $claveBD;
		}

		$dsn = "mysql:host=$sql_host;dbname=$sql_name;charset=utf8";
		try {
			$this->conexion = new PDO($dsn, $sql_user, $sql_pass);
			$this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			if ($this->debug) {
				echo "Conexión exitosa a la base de datos<br>";
			}
		} catch (PDOException $e) {
			echo "Error de conexión: " . $e->getMessage();
			exit;
		}
	}

	public function getConexion (){

		return $this->conexion;
	}

	public function disconnect()
	{
		$this->conexion = null; // Cierra la conexión a la base de datos
	}

	public function insert($tb_name, $cols, $val)
{
    $cols = $cols ? "($cols)" : "";
    $sql = "INSERT INTO $tb_name $cols VALUES ($val)";
    
    try {
        $this->conexion->exec($sql);
    } catch (PDOException $e) {
        echo "Error al insertar: " . $e->getMessage();
    }
}

public function insertSeguro($tb_name, $data)
{
    $columns = implode(", ", array_keys($data));
    $placeholders = ":" . implode(", :", array_keys($data));

    $sql = "INSERT INTO $tb_name ($columns) VALUES ($placeholders)";

    try {
        $stmt = $this->conexion->prepare($sql);

        // Asignar valores con bind
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        echo "Error en INSERT: " . $e->getMessage();
        return false;
    }
}

	public function update($tb_name, $string, $astriction)
	{
		$sql = "UPDATE $tb_name SET $string";
		$this->executeQuery($sql, $astriction);
	}

	public function del($tb_name, $astriction)
	{
		$sql = "DELETE FROM $tb_name";
		if ($astriction) {
			$sql .= " WHERE $astriction"; // Agrega la restricción si existe
		}
		$this->executeQuery($sql);
	}

	public function query($string)
	{
		return $this->executeQuery($string);
	}


	public function log($Usuario){

	 // Preparar la consulta

		 try {
		 $sql = "SELECT * FROM usuarios WHERE Usuario = :User";
		 $stmt = $this->conexion->prepare($sql);
		 $stmt->bindParam(':User', $Usuario, PDO::PARAM_STR);

		 // Ejecutar la consulta
		 $stmt->execute();

			// Retornar el objeto directamente
            return $stmt->fetchObject();
		
		} catch (PDOException $e) {
			echo "Error: " . $e->getMessage();
            return null;
		}

	} //log(usuario)



	// ===== Métodos agregados para 2FA / registro / auditoría =====
	public function obtenerSecret2fa($usuario)
	{
		try {
			$stmt = $this->conexion->prepare("SELECT secret_2fa FROM usuarios WHERE Usuario = :u");
			$stmt->bindParam(':u', $usuario, PDO::PARAM_STR);
			$stmt->execute();
			$fila = $stmt->fetch(PDO::FETCH_OBJ);
			return $fila ? $fila->secret_2fa : null;
		} catch (PDOException $e) {
			echo "Error: " . $e->getMessage();
			return null;
		}
	}

	public function guardarSecret2fa($usuario, $secret)
	{
		try {
			$stmt = $this->conexion->prepare("UPDATE usuarios SET secret_2fa = :s WHERE Usuario = :u");
			$stmt->bindParam(':s', $secret, PDO::PARAM_STR);
			$stmt->bindParam(':u', $usuario, PDO::PARAM_STR);
			return $stmt->execute();
		} catch (PDOException $e) {
			echo "Error: " . $e->getMessage();
			return false;
		}
	}

	public function obtenerCorreo($usuario)
	{
		try {
			$stmt = $this->conexion->prepare("SELECT Correo FROM usuarios WHERE Usuario = :u");
			$stmt->bindParam(':u', $usuario, PDO::PARAM_STR);
			$stmt->execute();
			$fila = $stmt->fetch(PDO::FETCH_OBJ);
			return $fila ? $fila->Correo : null;
		} catch (PDOException $e) {
			return null;
		}
	}

	// Comprueba si ya existe un Usuario o un Correo (solo columnas permitidas)
	public function existeEnUsuarios($campo, $valor)
	{
		if (!in_array($campo, array('Usuario', 'Correo'), true)) {
			return false;
		}
		try {
			$stmt = $this->conexion->prepare("SELECT COUNT(id) FROM usuarios WHERE $campo = :v");
			$stmt->bindParam(':v', $valor, PDO::PARAM_STR);
			$stmt->execute();
			return ((int)$stmt->fetchColumn()) > 0;
		} catch (PDOException $e) {
			return false;
		}
	}

	// Privilegios de la cuenta con la que se abrió esta conexión
	public function usuarioActual()
	{
		return $this->conexion->query("SELECT CURRENT_USER()")->fetchColumn();
	}

	public function obtenerPrivilegios()
	{
		return $this->conexion->query("SHOW GRANTS FOR CURRENT_USER()")->fetchAll(PDO::FETCH_COLUMN);
	}

	public function contarFilas($tabla)
	{
		if (!in_array($tabla, array('usuarios', 'intentos_login'), true)) {
			return 0;
		}
		return (int)$this->conexion->query("SELECT COUNT(id) FROM $tabla")->fetchColumn();
	}

	// Nunca incluye HashMagic ni secret_2fa
	public function listarUsuariosSeguro()
	{
		return $this->conexion->query("SELECT id, Nombre, Apellido, Usuario, Correo, Sexo, FechaDelSistema FROM usuarios ORDER BY id DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
	}

	public function listarIntentos()
	{
		return $this->conexion->query("SELECT id, Usuario, ipRemoto, deteccion_anomalia, fecha FROM intentos_login ORDER BY id DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
	}
	// ===== Fin de métodos agregados =====

	public function nums($string = "", $stmt = null)
	{
		if ($string) {
			$stmt = $this->query($string);
		}
		$this->total = $stmt ? $stmt->rowCount() : 0; // Cuenta el número de filas
		return $this->total;
	}

	public function objects($string = "", $stmt = null)
	{
		if ($string) {
			$stmt = $this->query($string);
		}
		return $stmt ? $stmt->fetch(PDO::FETCH_OBJ) : null; // Retorna un objeto
	}

	public function insert_id()
	{
		return $this->db->lastInsertId(); // Retorna el último ID insertado
	}

	public function page_cut($string, $nowpage = 0)
	{
		$start = $nowpage ? ($nowpage - 1) * $this->perpage : 0; // Calcula el inicio de la página
		$this->pagecut_query = "$string LIMIT $start, $this->perpage";
		return $this->pagecut_query;
	}

	public function show_page_cut($string = "", $num = "", $url = "")
	{
		$nowpage = isset($_REQUEST['nowpage']) ? $_REQUEST['nowpage'] : 1; // Obtiene la página actual
		$this->total = $string ? $this->nums($string) : $num; // Total de registros
		$pages = ceil($this->total / $this->perpage); // Calcula el total de páginas
		$pagecut = "";

		for ($i = 1; $i <= $pages; $i++) {
			if ($nowpage == $i) {
				$pagecut .= $i; // Página actual
			} else {
				$pagecut .= "<a href='$url&nowpage=$i'><font color='336600' style='font-size:10pt'>$i</font></a>";
			}
		}

		return $pagecut; // Retorna el paginador
	}

	private function executeQuery($sql, $astriction = "")
	{
		try {
			if ($astriction) {
				$sql .= " WHERE $astriction"; // Agrega la restricción si existe
			}
			$stmt = $this->db->prepare($sql); // Prepara la consulta
			$stmt->execute(); // Ejecuta la consulta
			if ($this->debug) {
				echo "Query ejecutada: $sql<br>";
			}
			return $stmt; // Retorna el resultado
		} catch (PDOException $e) {
			echo "Error en la consulta: " . $e->getMessage();
			return null;
		}
	}
}
