<?php 

$ies = [];

// ======================================================================
// ======================   DISEÑO Y PROGRAMACIÓN WEB   =================
// ======================================================================

// ------------------------- UNIDADES DIDÁCTICAS POR PERIODO (DPW) -------------------------

$udp1_dpw = [
    'Fundamentos de programación',
    'Redes e internet',
    'Análisis y diseño de sistemas',
    'Introducción de base de datos',
    'Arquitectura de computadoras',
    'Comunicación oral',
    'Aplicaciones en internet'
];

$udp2_dpw = [
    'Ofimática',
    'Interpretación y producción de textos',
    'Metodología de desarrollo de software',
    'Programación orientada a objetos',
    'Arquitectura de servidores web',
    'Aplicaciones sistematizadas',
    'Taller de base de datos'
];

$udp3_dpw = [
    'Administración de base de datos',
    'Programación de aplicaciones web',
    'Diseño de interfaces web',
    'Pruebas de software',
    'Inglés para la comunicación oral'
];

$udp4_dpw = [
    'Desarrollo de entornos web',
    'Programación de soluciones web',
    'Proyectos de software',
    'Seguridad en aplicaciones web',
    'Comprensión y redacción en inglés',
    'Comportamiento ético'
];

$udp5_dpw = [
    'Programación de aplicaciones móviles',
    'Marketing digital',
    'Diseño de soluciones web',
    'Gestión y administración de sitios web',
    'Diagramación digital',
    'Solución de problemas',
    'Oportunidades de negocios'
];

$udp6_dpw = [
    'Plataforma de servicios web',
    'Ilustración y gráfica digital',
    'Administración de servidores web',
    'Comercio electrónico',
    'Plan de negocios'
];

// ------------------------- PERIODOS (DPW) ----------------------------------------------

$p1_dpw = ['nombre'=>"I", 'unidades_didacticas'=>$udp1_dpw];
$p2_dpw = ['nombre'=>"II", 'unidades_didacticas'=>$udp2_dpw];
$p3_dpw = ['nombre'=>"III", 'unidades_didacticas'=>$udp3_dpw];
$p4_dpw = ['nombre'=>"IV", 'unidades_didacticas'=>$udp4_dpw];
$p5_dpw = ['nombre'=>"V", 'unidades_didacticas'=>$udp5_dpw];
$p6_dpw = ['nombre'=>"VI", 'unidades_didacticas'=>$udp6_dpw];

// ------------------------- MODULOS (DPW) ----------------------------------------------

$m1_dpw = [
    'nombre' => "Análisis y Diseño de Sistemas Web",
    'periodos' => [$p1_dpw, $p2_dpw]
];

$m2_dpw = [
    'nombre' => "Desarrollo de Aplicaciones Web",
    'periodos' => [$p3_dpw, $p4_dpw]
];

$m3_dpw = [
    'nombre' => "Diseño de Servicios Web",
    'periodos' => [$p5_dpw, $p6_dpw]
];

// ------------------------- PROGRAMA DE ESTUDIOS (DPW) ----------------------------------------------

$pe1 = [];
$pe1['nombre'] = "Diseño y Programación Web";
$pe1['modulos'] = [$m1_dpw, $m2_dpw, $m3_dpw];

// ======================================================================
// ===========================   ENFERMERÍA TÉCNICA   ===================
// ======================================================================

// ------------------------- UNIDADES DIDÁCTICAS POR PERIODO (ENF) -------------------------

$udp1_enf = [
    'Salud comunitaria',
    'Promoción de la salud',
    'Educación para la salud',
    'Asistencia en inmunizaciones',
    'Seguridad y salud en el trabajo',
    'Comunicación oral',
    'Aplicaciones en internet'
];

$udp2_enf = [
    'Epidemiología',
    'Salud en desastres naturales',
    'Prevención en salud pública',
    'Anatomía y fisiología humana',
    'Fundamentos de bioseguridad',
    'Interpretación y producción de textos',
    'Ofimática'
];

$udp3_enf = [
    'Asistencia básica hospitalaria',
    'Administración de medicamentos',
    'Documentación en salud',
    'Microbiología y muestras biológicas',
    'Inglés para la comunicación oral',
    'Comunicación efectiva en Quechua'
];

$udp4_enf = [
    'Atención en urgencias y emergencias',
    'Procedimientos invasivos y no invasivos',
    'Bioestadística en salud',
    'Dietas y nutrición',
    'Comprensión y redacción en inglés',
    'Medio ambiente y desarrollo sostenible'
];

$udp5_enf = [
    'Salud materno neonatal',
    'Atención del niño y adolescente',
    'Atención al usuario quirúrgico',
    'Atención del adulto y adulto mayor',
    'Técnicas de resolución de conflictos',
    'Comportamiento ético'
];

$udp6_enf = [
    'Medicina alternativa',
    'Fisioterapia y rehabilitación',
    'Salud mental',
    'Atención del paciente en estado crítico',
    'Innovación tecnológica',
    'Plan de negocios'
];

// ------------------------- PERIODOS (ENF) ----------------------------------------------

$p1_enf = ['nombre'=>"I", 'unidades_didacticas'=>$udp1_enf];
$p2_enf = ['nombre'=>"II", 'unidades_didacticas'=>$udp2_enf];
$p3_enf = ['nombre'=>"III", 'unidades_didacticas'=>$udp3_enf];
$p4_enf = ['nombre'=>"IV", 'unidades_didacticas'=>$udp4_enf];
$p5_enf = ['nombre'=>"V", 'unidades_didacticas'=>$udp5_enf];
$p6_enf = ['nombre'=>"VI", 'unidades_didacticas'=>$udp6_enf];

// ------------------------- MODULOS (ENF) ----------------------------------------------

$m1_enf = [
    'nombre' => "Promoción y Prevención en Salud",
    'periodos' => [$p1_enf, $p2_enf]
];

$m2_enf = [
    'nombre' => "Atención Básica en Enfermería",
    'periodos' => [$p3_enf, $p4_enf]
];

$m3_enf = [
    'nombre' => "Asistencia Clínica Especializada",
    'periodos' => [$p5_enf, $p6_enf]
];

// ------------------------- PROGRAMA DE ESTUDIOS (ENF) ----------------------------------------------

$pe2 = [];
$pe2['nombre'] = "Enfermería Técnica";
$pe2['modulos'] = [$m1_enf, $m2_enf, $m3_enf];

// ======================================================================
// =========================== ARCHIVO FINAL =============================
// ======================================================================

$ies['nombre'] = "IES Público HUANTA";
$ies['programas_estudio'] = [$pe1, $pe2];

// =========================== XML =============================

$xml = new DOMDocument('1.0', 'UTF-8');
$xml->formatOutput = true;

$root = $xml->createElement('ies');
$xml->appendChild($root);

$nombre_ies = $xml->createElement("nombre", $ies['nombre']);
$root->appendChild($nombre_ies);

$programas_ies = $xml->createElement("programas_estudio");
$root->appendChild($programas_ies);

foreach ($ies["programas_estudio"] as $indice => $PEs) {

    // NUEVO contenedor de programa
    $contenedor_pe = $xml->createElement("programa_estudio");

    $num_pe = $xml->createElement("pe".($indice+1));
    $nombre_pe = $xml->createElement("nombre", $PEs['nombre']);
    $num_pe->appendChild($nombre_pe);

    // contenedor de módulos
    $cont_mods = $xml->createElement("modulos");
    $num_pe->appendChild($cont_mods);

    foreach ($PEs['modulos'] as $indice_modulo => $Modulo) {

        // NUEVO contenedor de módulo
        $contenedor_mod = $xml->createElement("modulo");

        $num_mod = $xml->createElement("mod".($indice_modulo+1));
        $non_mod = $xml->createElement("nombre", $Modulo['nombre']);
        $num_mod->appendChild($non_mod);

        // contenedor de periodos
        $cont_periodos = $xml->createElement("periodos");
        $num_mod->appendChild($cont_periodos);

        foreach ($Modulo['periodos'] as $indice_periodo => $Periodo) {

            // NUEVO contenedor de periodo
            $contenedor_per = $xml->createElement("periodo");

            $num_per = $xml->createElement("per".($indice_periodo+1));
            $nom_per = $xml->createElement("nombre", $Periodo['nombre']);
            $num_per->appendChild($nom_per);

            $uds = $xml->createElement("unidades_didacticas");

            foreach ($Periodo['unidades_didacticas'] as $indice_ud => $Ud) {

                $num_ud = $xml->createElement("ud".($indice_ud+1));
                $nom_ud = $xml->createElement("nombre", $Ud);

                $num_ud->appendChild($nom_ud);
                $uds->appendChild($num_ud);
            }

            $num_per->appendChild($uds);

            // agregar periodo dentro de su contenedor
            $contenedor_per->appendChild($num_per);
            $cont_periodos->appendChild($contenedor_per);
        }

        // agregar módulo dentro de su contenedor
        $contenedor_mod->appendChild($num_mod);
        $cont_mods->appendChild($contenedor_mod);
    }

    // agregar PE dentro de su contenedor
    $contenedor_pe->appendChild($num_pe);
    $programas_ies->appendChild($contenedor_pe);
}

$archivo = __DIR__ . "/ies.xml";
$xml->save($archivo);

?>






