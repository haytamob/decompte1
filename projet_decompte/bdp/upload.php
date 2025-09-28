<?php
// Start session first to avoid headers already sent error
session_start();

// Include required files
require 'config.php';
require 'vendor/autoload.php';

// Use PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\IOFactory;

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data
        $nom = $_POST['nom_marche'] ?? '';
        $numero = $_POST['numero_marche'] ?? '';
        
        // Check if file was uploaded
        if (!isset($_FILES['bp_file']) || $_FILES['bp_file']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('No file uploaded or upload error occurred.');
        }
        
        $file_tmp = $_FILES['bp_file']['tmp_name'];
        
        // Load the Excel file
        $spreadsheet = IOFactory::load($file_tmp);
        $sheet = $spreadsheet->getActiveSheet();
        
        // Extract data from Excel
        $bp_data = [];
        foreach ($sheet->getRowIterator(2) as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $rowData = [];
            foreach ($cellIterator as $cell) {
                $rowData[] = $cell->getValue();
            }
            $bp_data[] = $rowData;
        }
        
        // Store data in session
        $_SESSION['bp_temp'] = [
            'nom_marche' => $nom,
            'numero_marche' => $numero,
            'articles' => $bp_data
        ];
        
        // Redirect to modification page
        header("Location: modifier_bp.php");
        exit;
        
    } catch (Exception $e) {
        // Handle errors gracefully
        die('Error processing file: ' . $e->getMessage());
    }
}
?>