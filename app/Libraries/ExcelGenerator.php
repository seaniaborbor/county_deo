<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ExcelGenerator
{
    protected $spreadsheet;
    
    public function __construct()
    {
        $this->spreadsheet = new Spreadsheet();
    }
    
    /**
     * Generate Excel file from data
     */
    public function generate($data, $filename = 'report')
    {
        if (empty($data)) {
            $data = [['No data available']];
        }
        
        $sheet = $this->spreadsheet->getActiveSheet();
        
        // Convert data to array if objects
        $arrayData = [];
        foreach ($data as $item) {
            $arrayData[] = (array) $item;
        }
        
        // Add headers
        if (!empty($arrayData)) {
            $headers = array_keys($arrayData[0]);
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '1', ucwords(str_replace('_', ' ', $header)));
                $sheet->getStyle($col . '1')->getFont()->setBold(true);
                $sheet->getStyle($col . '1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('002868');
                $sheet->getStyle($col . '1')->getFont()->getColor()->setRGB('FFFFFF');
                $col++;
            }
        }
        
        // Add data rows
        $row = 2;
        foreach ($arrayData as $item) {
            $col = 'A';
            foreach ($item as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }
        
        // Auto-size columns
        foreach (range('A', $col) as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
        
        // Set filename
        $filename = $filename . '_' . date('Y-m-d') . '.xlsx';
        
        // Output file
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $writer = new Xlsx($this->spreadsheet);
        $writer->save('php://output');
        exit();
    }
}