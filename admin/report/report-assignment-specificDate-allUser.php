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

if (isset($_POST['report-assignment-specificDate-allUser'])) {
    $fromDate = $_POST['from_date'];
    $toDate = $_POST['to_date'];
    $session_name = $_POST['session_name']; // Session name

    $assignmentItems = $model->getAllEndUserAssignmentReport($fromDate, $toDate);
    $transferredItems = $model->getAllEndUserTransferredAssignmentReport($fromDate, $toDate);

	$date_now = date("Y-m-d H:i:s");

    // Logo
    $sheet->mergeCells('B1:J3'); 
    $cellWidth = $sheet->getColumnDimension('F')->getWidth();
    $logoWidth = 50; // Width of the logo
    $startX = $cellWidth - $logoWidth; // Starting X coordinate

    $drawing->setName('Logo');
    $drawing->setDescription('Logo');
    $drawing->setPath($imagePath);
    $drawing->setCoordinates('F1'); // Change coordinates to E1
    $drawing->setOffsetX($startX);; // Change coordinates to E1
    
    // Resize the logo
    $drawing->setWidth(100); // Adjust width as needed
    $drawing->setHeight(50); // Adjust height as needed
    
    $drawing->setWorksheet($sheet);
    $sheet->getStyle('B1:J3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    // (College of Information and Computing)
    $sheet->mergeCells('B4:J4'); 
    $sheet->setCellValue('B4', 'College of Information and Computing');
    $sheet->getStyle('B4:J4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B4')->getFont()->setSize(10);

    // (Address)
    $sheet->mergeCells('B5:J5'); 
    $sheet->setCellValue('B5', $address);
    $sheet->getStyle('B5:J5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B5')->getFont()->setSize(10);

    $sheet->mergeCells('B6:J6'); 
    $sheet->mergeCells('B7:J7'); 

    
    // Property Acknowledgement Report
    $sheet->mergeCells('B8:J8'); 
    $sheet->setCellValue('B8', 'PROPERTY ACKNOWLEDGEMENT RECEIPT');
    $sheet->getStyle('B8:J8')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B8')->getFont()->setSize(14);
    $sheet->getStyle('B8')->getFont()->setBold(true);

     // End User Name
     $sheet->mergeCells('B9:J9');
     $sheet->setCellValue('B9', '______All Inventory Assignment_____');
     $sheet->getStyle('B9:J9')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
     $sheet->getStyle('B9')->getFont()->setUnderline(true);

     // (As of)
    $sheet->mergeCells('B10:J10'); 
    $sheet->setCellValue('B10', 'In between  ' . date('F d, Y', strtotime($fromDate)) . '  to  '  . date('F d, Y', strtotime($toDate)));
    $sheet->getStyle('B10:J10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    $sheet->setCellValue('B12', 'PROPERTY NUMBER');
    $sheet->setCellValue('C12', 'DESCRIPTION');
    $sheet->setCellValue('D12', 'ACCOUNTABLE END USER');
    $sheet->setCellValue('E12', 'QUANTITY');
    $sheet->setCellValue('F12', 'UNIT OF MEASUREMENT');
    $sheet->setCellValue('G12', 'UNIT VALUE');
    $sheet->setCellValue('H12', 'AMOUNT');
    $sheet->setCellValue('I12', 'PROPERTY ACQUISITION DATE');
    $sheet->setCellValue('J12', 'PROPERTY ASSIGNED TO END USER');


    $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
    foreach ($columns as $column) {
        $sheet->getStyle($column.'12')->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle($column.'12')->getFont()->setBold(true);
    }

    $borderRange = 'B12:J12';
    $sheet->getStyle($borderRange)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            ],
        ],
    ]);


    if (!empty($assignmentItems || $transferredItems)) {
        $rowIndex = 13; // Start from the 10 row
        
        foreach ($assignmentItems as $items) {
            if(!empty($items['property_no'])) {
                // Insert data into spreadsheet cells
                $sheet->setCellValue('B' . $rowIndex, $items['property_no']);
                $sheet->setCellValue('C' . $rowIndex, $items['description']);
                $sheet->setCellValue('D' . $rowIndex, $items['username']);
                $sheet->setCellValue('E' . $rowIndex, $items['qty']);
                $sheet->setCellValue('F' . $rowIndex, $items['unit']);
                $sheet->setCellValue('G' . $rowIndex, $items['unit_cost']);
                $sheet->setCellValue('H' . $rowIndex, $items['total_cost']);
                $sheet->setCellValue('I' . $rowIndex, date('M. d, Y', strtotime($items['acquisition_date'])));
                $sheet->setCellValue('J' . $rowIndex, date('M. d, Y', strtotime($items['date_added'])));
            

                $sheet->getStyle('B' . $rowIndex . ':J' . $rowIndex)->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                
                // Apply borders to each cell in the range
                $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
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

        foreach ($transferredItems as $transferredItem) {
            if(!empty($transferredItem['property_no'])) {
                // Insert data into spreadsheet cells
                $sheet->setCellValue('B' . $rowIndex, $transferredItem['property_no']);
                $sheet->setCellValue('C' . $rowIndex, $transferredItem['description']);
                $sheet->setCellValue('D' . $rowIndex, $transferredItem['new_end_user']);
                $sheet->setCellValue('E' . $rowIndex, $transferredItem['qty']);
                $sheet->setCellValue('F' . $rowIndex, $transferredItem['unit']);
                $sheet->setCellValue('G' . $rowIndex, $transferredItem['unit_cost']);
                $sheet->setCellValue('H' . $rowIndex, $transferredItem['total_cost']);
                $sheet->setCellValue('I' . $rowIndex, date('M. d, Y', strtotime($transferredItem['acquisition_date'])));
                $sheet->setCellValue('J' . $rowIndex, date('M. d, Y', strtotime($transferredItem['date_added'])));
            

                $sheet->getStyle('B' . $rowIndex . ':J' . $rowIndex)->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                
                // Apply borders to each cell in the range
                $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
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
    }

  
    if (!empty($assignmentItems || $transferredItems)) {

        // Add content below "Printed by:"
        $rowIndex--; // Increment rowIndex to move to the next row

        // Printed by:
        $sheet->setCellValue('B' . ($rowIndex + 1), 'Printed by:');
        $sheet->getStyle('B' . ($rowIndex + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . ($rowIndex + 1))->getFont()->setBold(true);
       
        // Printed by name
        $sheet->mergeCells('B' . ($rowIndex + 2) . ':E' . ($rowIndex + 2));
        $sheet->setCellValue('B' . ($rowIndex + 2), '_______________'. $session_name .'________________');
        $sheet->getStyle('B' . ($rowIndex + 2) . ':E' . ($rowIndex + 2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . ($rowIndex + 2))->getFont()->setUnderline(true);

        // Signature over printed name
        $sheet->mergeCells('B' . ($rowIndex + 3) . ':E' . ($rowIndex + 3));
        $sheet->setCellValue('B' . ($rowIndex + 3), 'Signatue over Printed Name');
        $sheet->getStyle('B' . ($rowIndex + 3) . ':E' . ($rowIndex + 3))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        $sheet->mergeCells('B' . ($rowIndex + 4) . ':E' . ($rowIndex + 4));

        // Date printed
        $sheet->mergeCells('B' . ($rowIndex + 5) . ':E' . ($rowIndex + 5));
        $sheet->setCellValue('B' . ($rowIndex + 5), '_______________'. date('F d, Y', strtotime($date_now)) .'________________');
        $sheet->getStyle('B' . ($rowIndex + 5) . ':E' . ($rowIndex + 5))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . ($rowIndex + 5))->getFont()->setUnderline(true);

        // Date
        $sheet->mergeCells('B' . ($rowIndex + 6) . ':E' . ($rowIndex + 6));
        $sheet->setCellValue('B' . ($rowIndex + 6), 'Date');
        $sheet->getStyle('B' . ($rowIndex + 6) . ':E' . ($rowIndex + 6))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('B' . ($rowIndex + 7) . ':E' . ($rowIndex + 7));
        
        // Apply border around the content
        $borderRange = 'B' . ($rowIndex + 1) . ':E' . ($rowIndex + 7);
        $sheet->getStyle($borderRange)->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);
    

        // Printed by:
        $sheet->setCellValue('F' . ($rowIndex + 1), 'Noted by:');
        $sheet->getStyle('F' . ($rowIndex + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F' . ($rowIndex + 1))->getFont()->setBold(true);
    
        // Printed by name
        $sheet->mergeCells('F' . ($rowIndex + 2) . ':J' . ($rowIndex + 2));
        $sheet->setCellValue('F' . ($rowIndex + 2), '_______________________________________');
        $sheet->getStyle('F' . ($rowIndex + 2) . ':J' . ($rowIndex + 2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F' . ($rowIndex + 2))->getFont()->setUnderline(true);

        // Signature over printed name
        $sheet->mergeCells('F' . ($rowIndex + 3) . ':J' . ($rowIndex + 3));
        $sheet->setCellValue('F' . ($rowIndex + 3), 'Signatue over Printed Name');
        $sheet->getStyle('F' . ($rowIndex + 3) . ':J' . ($rowIndex + 3))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        $sheet->mergeCells('F' . ($rowIndex + 4) . ':J' . ($rowIndex + 4));

        // Date printed
        $sheet->mergeCells('F' . ($rowIndex + 5) . ':J' . ($rowIndex + 5));
        $sheet->setCellValue('F' . ($rowIndex + 5), '_______________________________________');
        $sheet->getStyle('F' . ($rowIndex + 5) . ':J' . ($rowIndex + 5))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F' . ($rowIndex + 5))->getFont()->setUnderline(true);

        // Date
        $sheet->mergeCells('F' . ($rowIndex + 6) . ':J' . ($rowIndex + 6));
        $sheet->setCellValue('F' . ($rowIndex + 6), 'Date');
        $sheet->getStyle('F' . ($rowIndex + 6) . ':J' . ($rowIndex + 6))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('F' . ($rowIndex + 7) . ':J' . ($rowIndex + 7));
        
        // Apply border around the content
        $borderRange = 'F' . ($rowIndex + 1) . ':J' . ($rowIndex + 7);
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
    $sheet->getColumnDimension('B')->setWidth($widthMd); // Property Number
    $sheet->getColumnDimension('C')->setWidth($widthLg); // Description
    $sheet->getColumnDimension('D')->setWidth($widthMd); // Quantity
    $sheet->getColumnDimension('E')->setWidth($widthMd); // Unit
    $sheet->getColumnDimension('F')->setWidth($widthMd); // Unit Value
    $sheet->getColumnDimension('G')->setWidth($widthMd); // Total Amount
    $sheet->getColumnDimension('H')->setWidth($widthMd); // Acquisition Date
    $sheet->getColumnDimension('I')->setWidth($widthMd); // Property Assigned to End User
    $sheet->getColumnDimension('J')->setWidth($widthMd); // Property Assigned to End User



    $sheet->getStyle('B')->getAlignment()->setWrapText(true); // Property Number
    $sheet->getStyle('C')->getAlignment()->setWrapText(true); // Description
    $sheet->getStyle('D')->getAlignment()->setWrapText(true); // Quantity
    $sheet->getStyle('E')->getAlignment()->setWrapText(true); // Unit
    $sheet->getStyle('F')->getAlignment()->setWrapText(true); // Unit Value
    $sheet->getStyle('G')->getAlignment()->setWrapText(true); // Total Amount
    $sheet->getStyle('H')->getAlignment()->setWrapText(true); // Acquisition Date
    $sheet->getStyle('I')->getAlignment()->setWrapText(true); // Property Assigned to End User
    $sheet->getStyle('J')->getAlignment()->setWrapText(true); // Property Assigned to End User

    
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
    $filename = 'Report-Property-Acknowledgement-Receipt-Overall-Between-' . $fromDate . '-' . $toDate . '.xls'; // Specify the file name
    $filePath = __DIR__ . '/downloads/' . $filename; // Update file path
    $writer->save($filePath);

    // Force download the Excel file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    readfile($filePath);// Output the file for download
    exit;

}
?>