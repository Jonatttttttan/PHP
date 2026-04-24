<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Reader\Csv;

/*ini_set('memory_limit', '512M');

// Caminho do arquivo Excel
$arquivo = "C:\\Users\\Nitro\\Desktop\\Python_IA_projetos\\Databases\\Dengue_Brasil\\data_2000_2019.csv";
echo "Início";
$reader = new Csv();
$reader -> setReadDataOnly(true);

$spreadsheet = $reader->load($arquivo);
$sheet = $spreadsheet->getActiveSheet();

foreach($sheet->getRowIterator() as $row){
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(false);

    foreach ($cellIterator as $cell){
        echo $cell->getValue() . " | ";
    }
    echo "\n";
}

*/

use PhpOffice\PhpSpreadsheet\IOFactory;

$caminho = "C:\\Users\\Nitro\\Desktop\\PHP\\teste.xlsx";

// Carregar o arquivo Excel (.xlsx)
$spreadsheet = IOFactory::load($caminho);
$sheet = $spreadsheet->getActiveSheet();

// Converter para array
$dados = $sheet->toArray();

// Exibir
foreach ($dados as $linha){
    echo implode(" | ", $linha) . "\n"; // Implode é o .join()
}


?>