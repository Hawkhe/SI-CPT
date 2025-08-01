<?php

namespace App\Imports;

use App\Models\Estudiante;
use Maatwebsite\Excel\Concerns\ToModel;

class EstudiantesImport implements ToModel
{
    private $carreraId;
    private $importedCount = 0;

    // Posiciones de columnas (basado en 0)
    const COL_PRIMER_APELLIDO = 3; // 4ta columna
    const COL_SEGUNDO_APELLIDO = 4; // 5ta columna
    const COL_NOMBRE = 5; // 6ta columna

    public function __construct($carreraId)
    {
        $this->carreraId = $carreraId;
    }

    public function model(array $row)
    {
        if (!isset($row[self::COL_PRIMER_APELLIDO])) {
            return null;
        }

        // Obtener valores por posición
        $primerApellido = trim($row[self::COL_PRIMER_APELLIDO] ?? '');
        $nombre = trim($row[self::COL_NOMBRE] ?? '');
        $segundoApellido = trim($row[self::COL_SEGUNDO_APELLIDO] ?? '');

        // Validación mínima
        if (empty($primerApellido)) {
            return null;
        }

        if (empty($nombre)) {
            $nombre = 'SIN NOMBRE'; // Valor por defecto
        }

        $this->importedCount++;

        return new Estudiante([
            'primer_apellido' => $primerApellido,
            'segundo_apellido' => empty($segundoApellido) ? null : $segundoApellido,
            'nombre' => $nombre,
            'anio_egreso' => date('Y'), // Año actual
            'carrera_id' => $this->carreraId, // Del formulario
        ]);
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }
}