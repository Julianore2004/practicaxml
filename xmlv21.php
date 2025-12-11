<?php
// ======================= CONEXIÓN A LA BASE DE DATOS =========================

// Crear conexión a MySQL (host, usuario, contraseña, base de datos)
$conexion = new mysqli("localhost", "root", "", "sigi_huanta");

// Verificar si ocurrió un error al conectar
if ($conexion->connect_errno) {
    echo "Fallo al conectar a MySQL: (" . $conexion->connect_errno . ") " . $conexion->connect_error;
    exit(); // Detener ejecución si falla la conexión
}

// =========================== CREACIÓN DEL XML ===============================

// Crear un nuevo documento XML versión 1.0 codificado en UTF-8
$xml = new DOMDocument("1.0", "UTF-8");

// Formatear la salida para que el XML quede ordenado y legible
$xml->formatOutput = true;

// Crear el nodo raíz <programas_estudio>
$et1 = $xml->createElement('programas_estudio');

// Agregar el nodo raíz al documento
$xml->appendChild($et1);

// =========================== CONSULTA PROGRAMAS =============================

// Consulta para obtener todos los programas de estudio
$consulta = "SELECT * FROM sigi_programa_estudios";
$resultado = $conexion->query($consulta);

// Recorrer cada Programa de Estudio
while ($pe = $resultado->fetch_assoc()) {

    // Crear nodo padre de cada programa: <pe_ID>
    $num_pe = $xml->createElement('pe_' . $pe['id']);

    // Crear y agregar <codigo>
    $codigo_pe = $xml->createElement('codigo', $pe['codigo']);
    $num_pe->appendChild($codigo_pe);

    // Crear y agregar <tipo>
    $tipo_pe = $xml->createElement('tipo', $pe['tipo']);
    $num_pe->appendChild($tipo_pe);

    // Crear y agregar <nombre>
    $nombre_pe = $xml->createElement('nombre', $pe['nombre']);
    $num_pe->appendChild($nombre_pe);

    // Crear contenedor para los planes: <planes_estudio>
    $et_plan = $xml->createElement('planes_estudio');

    // =========================== CONSULTA PLANES =============================

    // Traer los planes de estudio asociados a este programa
    $consulta_plan = "SELECT * FROM sigi_planes_estudio WHERE id_programa_estudios=" . $pe['id'];
    $resultado_plan = $conexion->query($consulta_plan);

    // Recorrer cada plan de estudio
    while ($plan = $resultado_plan->fetch_assoc()) {

        // Crear nodo <plan_ID>
        $num_plan = $xml->createElement('plan_' . $plan['id']);

        // Agregar <nombre> del plan
        $nombre_plan = $xml->createElement('nombre', $plan['nombre']);
        $num_plan->appendChild($nombre_plan);

        // Agregar <resolucion>, <fecha_registro>, <perfil_egresado>
        $num_plan->appendChild($xml->createElement('resolucion', $plan['resolucion']));
        $num_plan->appendChild($xml->createElement('fecha_registro', $plan['fecha_registro']));
        $num_plan->appendChild($xml->createElement('perfil_egresado', $plan['perfil_egresado']));

        // Crear contenedor de módulos: <modulos>
        $et_modulos = $xml->createElement('modulos');

        // =========================== CONSULTA MÓDULOS =========================

        $consulta_modulos = "SELECT * FROM sigi_modulo_formativo WHERE id_plan_estudio=" . $plan['id'];
        $resultado_modulos = $conexion->query($consulta_modulos);

        while ($modulo = $resultado_modulos->fetch_assoc()) {

            $num_modulo = $xml->createElement('modulo_' . $modulo['id']);
            $num_modulo->appendChild($xml->createElement('nombre', $modulo['descripcion']));
            $num_modulo->appendChild($xml->createElement('nro_modulo', $modulo['nro_modulo']));

            // Crear contenedor <periodos>
            $et_periodos = $xml->createElement('periodos');

            // =========================== CONSULTA PERIODOS ======================

            $consulta_periodos = "SELECT * FROM sigi_semestre WHERE id_modulo_formativo=" . $modulo['id'];
            $resultado_periodos = $conexion->query($consulta_periodos);

            while ($periodo = $resultado_periodos->fetch_assoc()) {

                $num_periodo = $xml->createElement('periodo_' . $periodo['id']);
                $num_periodo->appendChild($xml->createElement('nombre', $periodo['descripcion']));

                // Crear contenedor <unidades_didacticas>
                $et_unidades = $xml->createElement('unidades_didacticas');

                // ===================== CONSULTA UNIDADES DIDÁCTICAS ===============

                $consulta_unidades = "SELECT * FROM sigi_unidad_didactica WHERE id_semestre=" . $periodo['id'];
                $resultado_unidades = $conexion->query($consulta_unidades);

                while ($unidad = $resultado_unidades->fetch_assoc()) {

                    $num_unidad = $xml->createElement('unidad_' . $unidad['id']);
                    $num_unidad->appendChild($xml->createElement('nombre', $unidad['nombre']));
                    $num_unidad->appendChild($xml->createElement('creditos_teorico', $unidad['creditos_teorico']));
                    $num_unidad->appendChild($xml->createElement('creditos_practico', $unidad['creditos_practico']));
                    $num_unidad->appendChild($xml->createElement('tipo', $unidad['tipo']));

                    // Cálculo de horas
                    $horas_semanales = $unidad['creditos_teorico'] + (2 * $unidad['creditos_practico']);
                    $horas_semestrales = $horas_semanales * 16;

                    $num_unidad->appendChild($xml->createElement('horas_semanales', $horas_semanales));
                    $num_unidad->appendChild($xml->createElement('horas_semestrales', $horas_semestrales));

                    $et_unidades->appendChild($num_unidad);
                }

                $num_periodo->appendChild($et_unidades);
                $et_periodos->appendChild($num_periodo);
            }

            $num_modulo->appendChild($et_periodos);
            $et_modulos->appendChild($num_modulo);
        }

        $num_plan->appendChild($et_modulos);
        $et_plan->appendChild($num_plan);
    }

    $num_pe->appendChild($et_plan);
    $et1->appendChild($num_pe);
}

// =========================== GUARDAR XML ===============================

// Ruta donde se guardará el archivo
$archivo = __DIR__ . "/ies_db.xml";

// Guardar archivo XML en el directorio
$xml->save($archivo);

// =========================== MOSTRAR XML EN PANTALLA =======================

// Enviar encabezado para mostrar XML como texto
header("Content-Type: text/xml; charset=UTF-8");

// Imprimir el contenido del XML formateado
echo $xml->saveXML();

?>
