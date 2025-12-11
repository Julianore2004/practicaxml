<?php

$xml = simplexml_load_file("ies_db.xml") or die("Error: No se puede abrir el XML");

// ======================= RECORRER PROGRAMAS ========================
foreach ($xml->children() as $pe) {

    echo "--------------------------------------------------<br>";
    echo "PROGRAMA<br>";
    echo "- Nombre: " . $pe->nombre . "<br>";
    echo "- Código: " . $pe->codigo . "<br>";
    echo "- Tipo: " . $pe->tipo . "<br>";

    // =================== RECORRER PLANES =========================
    foreach ($pe->planes_estudio->children() as $plan) {

        echo "  --- PLAN<br>";
        echo "  --- Nombre: " . $plan->nombre . "<br>";
        echo "  --- Resolución: " . $plan->resolucion . "<br>";
        echo "  --- Fecha Registro: " . $plan->fecha_registro . "<br>";
        echo "  --- Perfil Egresado: " . $plan->perfil_egresado . "<br>";

        // =================== RECORRER MÓDULOS =========================
        foreach ($plan->modulos->children() as $modulo) {

            echo "      ----- MÓDULO<br>";
            echo "      ----- Nombre: " . $modulo->nombre . "<br>";
            echo "      ----- Número módulo: " . $modulo->nro_modulo . "<br>";

            // =================== RECORRER PERIODOS ======================
            foreach ($modulo->periodos->children() as $periodo) {

                echo "          ------- PERIODO<br>";
                echo "          ------- Nombre: " . $periodo->nombre . "<br>";

                // =================== RECORRER UNIDADES ====================
                foreach ($periodo->unidades_didacticas->children() as $unidad) {

                    echo "              --------- UNIDAD DIDÁCTICA<br>";
                    echo "              --------- Nombre: " . $unidad->nombre . "<br>";
                    echo "              --------- Créditos Teórico: " . $unidad->creditos_teorico . "<br>";
                    echo "              --------- Créditos Práctico: " . $unidad->creditos_practico . "<br>";
                    echo "              --------- Tipo: " . $unidad->tipo . "<br>";
                    echo "              --------- Horas Semanales: " . $unidad->horas_semanales . "<br>";
                    echo "              --------- Horas Semestrales: " . $unidad->horas_semestrales . "<br>";
                }
            }
        }
    }

    echo "--------------------------------------------------<br><br>";
}
?>
