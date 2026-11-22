<?php
require_once('../../assets/PhpSpreadsheet/Spreadsheet.php');
require_once('../../vendor/autoload.php');
include('../../global/model.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$model = new Model();

// Create a new Spreadsheet object
$spreadsheet = new Spreadsheet();
$customize = $model->displayReportEdit();

// Content object
$imagePath = '../../assets/images/' . $customize['logo_file'] . ''; // Update with the path to your image file
$address = $customize['address']; // Update with the address

$drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
$sheet = $spreadsheet->getActiveSheet();

if (isset($_POST['report-inventory-specificRemark-specificDate'])) {
    $fromDate = $_POST['from_date'];
    $toDate = $_POST['to_date'];
    $remarks = $_POST['remark'];

    $noteDetail = $model->getNoteDetail('inventory', $remarks);
	$note_id = $noteDetail['id'];

    $session_name = $_POST['session_name']; // Session name
    $assignedItems = $model->getInvSpecificRemarkSpecificDateReport($note_id, $fromDate ,$toDate);

	$date_now = date("Y-m-d H:i:s");

    // Logo
    $sheet->mergeCells('B1:L3'); 
    $cellWidth = $sheet->getColumnDimension('F')->getWidth();
    $logoWidth = 46; // Width of the logo
    $startX = $cellWidth - $logoWidth; // Starting X coordinate

    $drawing->setName('Logo');
    $drawing->setDescription('Logo');
    $drawing->setPath($imagePath);
    $drawing->setCoordinates('G1'); // Change coordinates to E1
    $drawing->setOffsetX($startX);; // Change coordinates to E1
    
    // Resize the logo
    $drawing->setWidth(100); // Adjust width as needed
    $drawing->setHeight(50); // Adjust height as needed
    
    $drawing->setWorksheet($sheet);
    $sheet->getStyle('B1:L3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    // (College of Information and Computing)
    $sheet->mergeCells('B4:L4'); 
    $sheet->setCellValue('B4', 'College of Information and Computing');
    $sheet->getStyle('B4:L4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B4')->getFont()->setSize(10);

    // (Address)
    $sheet->mergeCells('B5:L5'); 
    $sheet->setCellValue('B5', $address);
    $sheet->getStyle('B5:L5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B5')->getFont()->setSize(10);

    $sheet->mergeCells('B6:L6'); 
    $sheet->mergeCells('B7:L7'); 

    
    // Inventory Report
    $sheet->mergeCells('B8:L8'); 
    $sheet->setCellValue('B8', 'INVENTORY REPORT');
    $sheet->getStyle('B8:L8')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B8')->getFont()->setSize(14);
    $sheet->getStyle('B8')->getFont()->setBold(true);

     // End User Name
     $sheet->mergeCells('B9:L9');
     $sheet->setCellValue('B9', '______' . $remarks . '_____');
     $sheet->getStyle('B9:L9')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
     $sheet->getStyle('B9')->getFont()->setUnderline(true);

     // (As of)
    $sheet->mergeCells('B10:L10'); 
    $sheet->setCellValue('B10', 'In between  ' . date('F d, Y', strtotime($fromDate)) . '  to  '  . date('F d, Y', strtotime($toDate)));
    $sheet->getStyle('B10:L10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    $sheet->setCellValue('B12', 'INVENTORY NUMBER');
    $sheet->setCellValue('C12', 'PROPERTY NUMBER');
    $sheet->setCellValue('D12', 'ARTICLE');
    $sheet->setCellValue('E12', 'DESCRIPTION');
    $sheet->setCellValue('F12', 'CATEGORY');
    $sheet->setCellValue('G12', 'QTY PER PROPERTY CARD');
    $sheet->setCellValue('H12', 'QTY PER PHYSICAL COUNT');
    $sheet->setCellValue('I12', 'UNIT OF MEASUREMENT');
    $sheet->setCellValue('J12', 'UNIT VALUE');
    $sheet->setCellValue('K12', 'REMARKS');
    $sheet->setCellValue('L12', 'PROPERTY ACQUISITION DATE');

    $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L'];
    foreach ($columns as $column) {
        $sheet->getStyle($column.'12')->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle($column.'12')->getFont()->setBold(true);
    }

    $borderRange = 'B12:L12';
    $sheet->getStyle($borderRange)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            ],
        ],
    ]);


    if (!empty($assignedItems)) {
        $rowIndex = 13; // Start from the 10 row
        
        foreach ($assignedItems as $items) {
            // Insert data into spreadsheet cells
            $sheet->setCellValue('B' . $rowIndex, $items['inv_no']);
            $sheet->setCellValue('C' . $rowIndex, $items['property_no']);
            $sheet->setCellValue('D' . $rowIndex, $items['article_name']);
            $sheet->setCellValue('E' . $rowIndex, $items['description']);
            $sheet->setCellValue('F' . $rowIndex, $items['category_name']);
            $sheet->setCellValue('G' . $rowIndex, $items['qty_pcard']);
            $sheet->setCellValue('H' . $rowIndex, $items['qty_pcount']);
            $sheet->setCellValue('I' . $rowIndex, $items['unit_name']);
            $sheet->setCellValue('J' . $rowIndex, $items['unit_cost']);
            $sheet->setCellValue('K' . $rowIndex, $items['note_name']);
            $sheet->setCellValue('L' . $rowIndex, date('M. d, Y', strtotime($items['acquisition_date'])));          

            $sheet->getStyle('B' . $rowIndex . ':L' . $rowIndex)->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            
            // Apply borders to each cell in the range
            $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L'];
            foreach ($columns as $column) {
                $sheet->getStyle($column . $rowIndex)->applyFromArray([
                    'borders' => [
                        'left' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                        'right' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);
            }

            $rowIndex++;
        }
    }

    if (!empty($assignedItems)) {

        // Add content below "Printed by:"
        $rowIndex--; // Increment rowIndex to move to the next row

        // Printed by:
        $sheet->setCellValue('B' . ($rowIndex + 1), 'Printed by:');
        $sheet->getStyle('B' . ($rowIndex + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . ($rowIndex + 1))->getFont()->setBold(true);
       
        // Printed by name
        $sheet->mergeCells('B' . ($rowIndex + 2) . ':F' . ($rowIndex + 2));
        $sheet->setCellValue('B' . ($rowIndex + 2), '_______________'. $session_name .'________________');
        $sheet->getStyle('B' . ($rowIndex + 2) . ':F' . ($rowIndex + 2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . ($rowIndex + 2))->getFont()->setUnderline(true);

        // Signature over printed name
        $sheet->mergeCells('B' . ($rowIndex + 3) . ':F' . ($rowIndex + 3));
        $sheet->setCellValue('B' . ($rowIndex + 3), 'Signatue over Printed Name');
        $sheet->getStyle('B' . ($rowIndex + 3) . ':F' . ($rowIndex + 3))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        $sheet->mergeCells('B' . ($rowIndex + 4) . ':F' . ($rowIndex + 4));

        // Date printed
        $sheet->mergeCells('B' . ($rowIndex + 5) . ':F' . ($rowIndex + 5));
        $sheet->setCellValue('B' . ($rowIndex + 5), '_______________'. date('F d, Y', strtotime($date_now)) .'________________');
        $sheet->getStyle('B' . ($rowIndex + 5) . ':F' . ($rowIndex + 5))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . ($rowIndex + 5))->getFont()->setUnderline(true);

        // Date
        $sheet->mergeCells('B' . ($rowIndex + 6) . ':F' . ($rowIndex + 6));
        $sheet->setCellValue('B' . ($rowIndex + 6), 'Date');
        $sheet->getStyle('B' . ($rowIndex + 6) . ':F' . ($rowIndex + 6))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('B' . ($rowIndex + 7) . ':F' . ($rowIndex + 7));
        
        // Apply border around the content
        $borderRange = 'B' . ($rowIndex + 1) . ':F' . ($rowIndex + 7);
        $sheet->getStyle($borderRange)->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);
    

        // Noted by:
        $sheet->setCellValue('G' . ($rowIndex + 1), 'Noted by:');
        $sheet->getStyle('G' . ($rowIndex + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G' . ($rowIndex + 1))->getFont()->setBold(true);
    
        // Noted by name
        $sheet->mergeCells('G' . ($rowIndex + 2) . ':L' . ($rowIndex + 2));
        $sheet->setCellValue('G' . ($rowIndex + 2), '_______________________________________');
        $sheet->getStyle('G' . ($rowIndex + 2) . ':L' . ($rowIndex + 2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G' . ($rowIndex + 2))->getFont()->setUnderline(true);

        // Signature over printed name
        $sheet->mergeCells('G' . ($rowIndex + 3) . ':L' . ($rowIndex + 3));
        $sheet->setCellValue('G' . ($rowIndex + 3), 'Signatue over Printed Name');
        $sheet->getStyle('G' . ($rowIndex + 3) . ':L' . ($rowIndex + 3))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        $sheet->mergeCells('G' . ($rowIndex + 4) . ':L' . ($rowIndex + 4));

        // Date printed
        $sheet->mergeCells('G' . ($rowIndex + 5) . ':L' . ($rowIndex + 5));
        $sheet->setCellValue('G' . ($rowIndex + 5), '_______________________________________');
        $sheet->getStyle('G' . ($rowIndex + 5) . ':L' . ($rowIndex + 5))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G' . ($rowIndex + 5))->getFont()->setUnderline(true);

        // Date
        $sheet->mergeCells('G' . ($rowIndex + 6) . ':L' . ($rowIndex + 6));
        $sheet->setCellValue('G' . ($rowIndex + 6), 'Date');
        $sheet->getStyle('G' . ($rowIndex + 6) . ':L' . ($rowIndex + 6))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('G' . ($rowIndex + 7) . ':L' . ($rowIndex + 7));
        
        // Apply border around the content
        $borderRange = 'G' . ($rowIndex + 1) . ':L' . ($rowIndex + 7);
        $sheet->getStyle($borderRange)->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);
    }
    
    // Set the column width for columns A to F
    $widthSm = 11.00;
    $widthMd = 15.00;
    $widthLg = 35.00;
    $sheet->getColumnDimension('B')->setWidth($widthMd); // Inventory Number
    $sheet->getColumnDimension('C')->setWidth($widthMd); // Property Number
    $sheet->getColumnDimension('D')->setWidth($widthMd); // Article
    $sheet->getColumnDimension('E')->setWidth($widthLg); // Description
    $sheet->getColumnDimension('F')->setWidth($widthMd); // Category
    $sheet->getColumnDimension('G')->setWidth($widthMd); // Qty per Property Card
    $sheet->getColumnDimension('H')->setWidth($widthMd); // Qty per Physical Count
    $sheet->getColumnDimension('I')->setWidth($widthMd); // Unit of Measurement
    $sheet->getColumnDimension('J')->setWidth($widthMd); // Unit Value
    $sheet->getColumnDimension('K')->setWidth($widthMd); // Remarks
    $sheet->getColumnDimension('L')->setWidth($widthMd); // Acquisition Date

    $sheet->getStyle('B')->getAlignment()->setWrapText(true); // Inventory Number
    $sheet->getStyle('C')->getAlignment()->setWrapText(true); // Property Number
    $sheet->getStyle('D')->getAlignment()->setWrapText(true); // Article
    $sheet->getStyle('E')->getAlignment()->setWrapText(true); // Description
    $sheet->getStyle('F')->getAlignment()->setWrapText(true); // Category
    $sheet->getStyle('G')->getAlignment()->setWrapText(true); // Remarks
    $sheet->getStyle('H')->getAlignment()->setWrapText(true); // Qty per Propert Count
    $sheet->getStyle('I')->getAlignment()->setWrapText(true); // Qty per Physical Count 
    $sheet->getStyle('J')->getAlignment()->setWrapText(true); // Unit of Measurement
    $sheet->getStyle('K')->getAlignment()->setWrapText(true); // Unit Value
    $sheet->getStyle('L')->getAlignment()->setWrapText(true); // Acquisition Date
    
    // Set the Excel sheet size to A4 for printing
    $spreadsheet->getActiveSheet()->getPageSetup()
    ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);

    // Set the orientation to portrait (vertical)
    $spreadsheet->getActiveSheet()->getPageSetup()
    ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT);

    // Set the print area to fit the content
    $spreadsheet->getActiveSheet()->getPageSetup()
    ->setFitToWidth(1)
    ->setFitToHeight(0);

    // Adjust margins if needed
    $spreadsheet->getActiveSheet()->getPageMargins()
    ->setTop(0.75)
    ->setBottom(0.75)
    ->setLeft(0.7)
    ->setRight(0.7);

    // Save the spreadsheet to a file
    $writer = new Xlsx($spreadsheet);
    $filename = 'Inventory-Report-' . $remarks  . '-Remarks-Between-' . $fromDate . '-' . $toDate . '.xlsx'; // Specify the file name
    $filePath = __DIR__ . '/downloads/' . $filename; // Update file path
    $writer->save($filePath);

    // Force download the Excel file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    readfile($filePath);// Output the file for download
    exit;

}
?>