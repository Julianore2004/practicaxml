<?php
// ======================= CONEXIÓN A LA BASE DE DATOS =========================
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "para_examen_Julian";

// Crear conexión
$conn = new mysqli($servername, $username, $password);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// ======================= VERIFICAR Y CREAR BASE DE DATOS =========================
$sql_check_db = "SHOW DATABASES LIKE '$dbname'";
$result_check_db = $conn->query($sql_check_db);

if ($result_check_db->num_rows == 0) {
    $conn->query("CREATE DATABASE $dbname");
}

// Seleccionar la base de datos
$conn->select_db($dbname);

// ======================= VERIFICAR Y CREAR TABLAS =========================
$tablas = [
    "sigi_programa_estudios" => "
    CREATE TABLE IF NOT EXISTS sigi_programa_estudios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        codigo VARCHAR(10) NOT NULL,
        tipo VARCHAR(20) NOT NULL,
        nombre VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;",

    "sigi_planes_estudio" => "
    CREATE TABLE IF NOT EXISTS sigi_planes_estudio (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_programa_estudios INT NOT NULL,
        nombre VARCHAR(20) NOT NULL,
        resolucion VARCHAR(100) NOT NULL,
        fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        perfil_egresado VARCHAR(3000) NOT NULL,
        FOREIGN KEY (id_programa_estudios) REFERENCES sigi_programa_estudios(id) ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;",

    "sigi_modulo_formativo" => "
    CREATE TABLE IF NOT EXISTS sigi_modulo_formativo (
        id INT AUTO_INCREMENT PRIMARY KEY,
        descripcion VARCHAR(1000) NOT NULL,
        nro_modulo INT NOT NULL,
        id_plan_estudio INT NOT NULL,
        FOREIGN KEY (id_plan_estudio) REFERENCES sigi_planes_estudio(id) ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;",

    "sigi_semestre" => "
    CREATE TABLE IF NOT EXISTS sigi_semestre (
        id INT AUTO_INCREMENT PRIMARY KEY,
        descripcion VARCHAR(5) NOT NULL,
        id_modulo_formativo INT NOT NULL,
        FOREIGN KEY (id_modulo_formativo) REFERENCES sigi_modulo_formativo(id) ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;",

    "sigi_unidad_didactica" => "
    CREATE TABLE IF NOT EXISTS sigi_unidad_didactica (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(200) NOT NULL,
        id_semestre INT NOT NULL,
        creditos_teorico INT NOT NULL,
        creditos_practico INT NOT NULL,
        tipo VARCHAR(20) NOT NULL,
        orden INT NOT NULL,
        FOREIGN KEY (id_semestre) REFERENCES sigi_semestre(id) ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;"
];

foreach ($tablas as $nombre_tabla => $sql_tabla) {
    $sql_check_tabla = "SHOW TABLES LIKE '$nombre_tabla'";
    $result_check_tabla = $conn->query($sql_check_tabla);
    if ($result_check_tabla->num_rows == 0) {
        $conn->query($sql_tabla);
    }
}

// ======================= LEER Y PROCESAR XML =========================
$xmlFile = "ies_db.xml";
if (!file_exists($xmlFile)) {
    die();
}

$xml = simplexml_load_file($xmlFile);
if ($xml === false) {
    die();
}

// ======================= INSERTAR DATOS DESDE XML =========================
foreach ($xml->children() as $pe) {
    $codigo = (string) $pe->codigo;
    $tipo = (string) $pe->tipo;
    $nombre = (string) $pe->nombre;

    $sql_check_pe = "SELECT id FROM sigi_programa_estudios WHERE codigo = '$codigo'";
    $result_check_pe = $conn->query($sql_check_pe);

    if ($result_check_pe->num_rows == 0) {
        $conn->query("INSERT INTO sigi_programa_estudios (codigo, tipo, nombre) VALUES ('$codigo', '$tipo', '$nombre')");
        $id_programa = $conn->insert_id;
    } else {
        $id_programa = $result_check_pe->fetch_assoc()['id'];
    }

    foreach ($pe->planes_estudio->children() as $plan) {
        $nombre_plan = (string) $plan->nombre;
        $resolucion = (string) $plan->resolucion;
        $fecha_registro = (string) $plan->fecha_registro;
        $perfil_egresado = $conn->real_escape_string((string) $plan->perfil_egresado);

        $sql_check_plan = "SELECT id FROM sigi_planes_estudio WHERE nombre = '$nombre_plan' AND id_programa_estudios = $id_programa";
        $result_check_plan = $conn->query($sql_check_plan);

        if ($result_check_plan->num_rows == 0) {
            $conn->query("INSERT INTO sigi_planes_estudio (id_programa_estudios, nombre, resolucion, fecha_registro, perfil_egresado)
                          VALUES ($id_programa, '$nombre_plan', '$resolucion', '$fecha_registro', '$perfil_egresado')");
            $id_plan = $conn->insert_id;
        } else {
            $id_plan = $result_check_plan->fetch_assoc()['id'];
        }

        foreach ($plan->modulos_formativos->children() as $modulo) {
            $descripcion = $conn->real_escape_string((string) $modulo->descripcion);
            $nro_modulo = (int) $modulo->nro_modulo;

            $sql_check_modulo = "SELECT id FROM sigi_modulo_formativo WHERE descripcion = '$descripcion' AND id_plan_estudio = $id_plan";
            $result_check_modulo = $conn->query($sql_check_modulo);

            if ($result_check_modulo->num_rows == 0) {
                $conn->query("INSERT INTO sigi_modulo_formativo (descripcion, nro_modulo, id_plan_estudio)
                              VALUES ('$descripcion', $nro_modulo, $id_plan)");
                $id_modulo = $conn->insert_id;
            } else {
                $id_modulo = $result_check_modulo->fetch_assoc()['id'];
            }

            foreach ($modulo->periodos->children() as $periodo) {
                $descripcion_periodo = (string) $periodo->descripcion;

                $sql_check_periodo = "SELECT id FROM sigi_semestre WHERE descripcion = '$descripcion_periodo' AND id_modulo_formativo = $id_modulo";
                $result_check_periodo = $conn->query($sql_check_periodo);

                if ($result_check_periodo->num_rows == 0) {
                    $conn->query("INSERT INTO sigi_semestre (descripcion, id_modulo_formativo)
                                  VALUES ('$descripcion_periodo', $id_modulo)");
                    $id_periodo = $conn->insert_id;
                } else {
                    $id_periodo = $result_check_periodo->fetch_assoc()['id'];
                }

                foreach ($periodo->unidades_didacticas->children() as $unidad) {
                    $nombre_unidad = $conn->real_escape_string((string) $unidad->nombre);
                    $creditos_teorico = (int) $unidad->creditos_teorico;
                    $creditos_practico = (int) $unidad->creditos_practico;
                    $tipo = (string) $unidad->tipo;
                    $nodo_nombre = $unidad->getName();
                    $orden = (int) str_replace('ud_', '', $nodo_nombre);

                    $sql_check_unidad = "SELECT id FROM sigi_unidad_didactica WHERE nombre = '$nombre_unidad' AND id_semestre = $id_periodo";
                    $result_check_unidad = $conn->query($sql_check_unidad);

                    if ($result_check_unidad->num_rows == 0) {
                        $conn->query("INSERT INTO sigi_unidad_didactica
                                      (nombre, id_semestre, creditos_teorico, creditos_practico, tipo, orden)
                                      VALUES
                                      ('$nombre_unidad', $id_periodo, $creditos_teorico, $creditos_practico, '$tipo', $orden)");
                    }
                }
            }
        }
    }
}

// Cerrar conexión
$conn->close();
?>
