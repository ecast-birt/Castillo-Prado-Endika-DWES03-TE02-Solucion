<?php
declare(strict_types=1);

namespace src\app\models;

<<<<<<< HEAD
class CollectModel {
    protected int $id ;
    protected string $nombre ;
    protected int $tamanio ;
    protected array $posesion ;
    protected string $fechaIn ; 
    protected string $fechaFin ;
}

=======
class CollectModel
{
    protected int $id;
    protected string $nombre;
    protected int $tamanio;
    protected array $posesion;
    protected string $fechaIn;
    protected string $fechaFin;

    private string $csvFile;

    public function __construct()
    {
        $this->csvFile = __DIR__ . '/../../data/data.csv';
    }

    // Devuelve un array asociativo con todas las filas del CSV
    public function leerCSV(): array
    {
        if (!file_exists($this->csvFile)) {
            return [];
        }

        $handle = fopen($this->csvFile, 'r');
        if ($handle === false) {
            return [];
        }

        $headers = fgetcsv($handle, 0, ',');
        $items = [];

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            if ($headers !== false && count($row) === count($headers)) {
                $items[] = array_combine($headers, $row);
            }
        }

        fclose($handle);
        return $items;
    }

    // Añade una nueva fila al final del CSV
    public function escribirCSV(array $item): bool
    {
        $handle = fopen($this->csvFile, 'a');
        if ($handle === false) {
            return false;
        }

        fputcsv($handle, $item);
        fclose($handle);

        return true;
    }

    // Reescribe todo el CSV 
    public function guardarTodo(array $items): bool     {
        $handle = fopen($this->csvFile, 'w');
        if ($handle === false) {
            return false;
        }

        $headers = ['id', 'nombre', 'tamanio', 'posesion', 'fechaIn', 'fechaFin'];
        fputcsv($handle, $headers);

        foreach ($items as $item) {
            fputcsv($handle, $item);
        }

        fclose($handle);
        return true;
    }
}
>>>>>>> desarrollo
