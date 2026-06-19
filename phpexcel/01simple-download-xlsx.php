<?php
/**
 * PHPExcel
 *
 * Copyright (C) 2006 - 2014 PHPExcel
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 * @category   PHPExcel
 * @package    PHPExcel
 * @copyright  Copyright (c) 2006 - 2014 PHPExcel (http://www.codeplex.com/PHPExcel)
 * @license    http://www.gnu.org/licenses/old-licenses/lgpl-2.1.txt	LGPL
 * @version    1.8.0, 2014-03-02
 */

/** Error reporting */
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
date_default_timezone_set('Europe/London');

if (PHP_SAPI == 'cli')
	die('This example should only be run from a Web Browser');

/** Include PHPExcel */
require_once dirname(__FILE__) . '/Classes/PHPExcel.php';

$datum = date('Y');

// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Set document properties
$objPHPExcel->getProperties()->setCreator("HÜFNYI Online Rendszer - www.hufnyi.hu")
							 ->setLastModifiedBy("Szujó János")
							 ->setTitle("Krízisautó havi adatközlés ( ".($datum-1)." - ".$datum." )")
							 ->setSubject("Krízisautó havi adatközlés (automatikusan generált)")
							 ->setDescription("Krízisautó havi adatközlés (automatikusan generált)")
							 ->setKeywords("")
							 ->setCategory("Jelentés");

$objPHPExcel->getActiveSheet()->getStyle('B3:C4')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$objPHPExcel->getActiveSheet()->getStyle('B3:C3')->getFill()->getStartColor()->setARGB('dddddd');
$objPHPExcel->getActiveSheet()->getStyle('B4:C4')->getFill()->getStartColor()->setARGB('dddddd');
$objPHPExcel->getActiveSheet()->getStyle("B3:C4")->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle("B1:C1")->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('B3:C4')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
							 
// Add some data
$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('B1', 'HAVI ADATKÖZLÉS A MEGYEI HATÁSKÖRŰ KRÍZISAUTÓK MŰKÖDÉSÉHEZ, 2016-17 ')
			->mergeCells('B1:F1')
			->setCellValue('B2', 'Az adatközlést a megyei hatáskörű krízisautót működtető szervezeteknek kell havonta teljesíteni a Hajléktalanokért Közalapítvány felé. A táblázatban időrendben, egymás alatt kell feltüntetni a krízisautó egyes kivonulásait, és minden hónap 10-ig továbbítani a example@example.com címre! A táblázat további sorokkal bővíthető, így az összes hónap kivonulásai egy táblázatban vezethetők. 
Figyelem! Az utcai szociális szolgálat által szokásosan megtett látogatások, útvonalak, teajáratok stb. nem számítanak a krízisautó kivonulásai közé, így azokat nem kell regisztrálni a táblázatban!')
			->mergeCells('B2:F2')
			->setCellValue('B3', 'SZERVEZET NEVE:')
			->mergeCells('B3:C3')
			->setCellValue('D3', 'Utcai Szociális Segítők Egyesülete')
			->mergeCells('D3:F3')
			->setCellValue('B4', 'A KRÍZISAUTÓ ÁLTAL ELLÁTOTT MEGYE:')
			->mergeCells('B4:C4')
			->setCellValue('D4', 'Komárom-Esztergom Megye')
			->mergeCells('D4:F4');
			
$objPHPExcel->getActiveSheet()->getStyle('A6:K6')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$objPHPExcel->getActiveSheet()->getStyle('A6:K6')->getFill()->getStartColor()->setARGB('dddddd');
$objPHPExcel->getActiveSheet()->getStyle("A6:K6")->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A6:K6')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
	
$sheet->getColumnDimension('B')->setWidth(30);
$sheet->getColumnDimension('C')->setWidth(30);
$sheet->getColumnDimension('D')->setWidth(30);
$sheet->getColumnDimension('E')->setWidth(30);
$sheet->getColumnDimension('F')->setWidth(30);
$sheet->getColumnDimension('G')->setWidth(30);
$sheet->getColumnDimension('H')->setWidth(30);
$sheet->getColumnDimension('I')->setWidth(30);
$sheet->getColumnDimension('J')->setWidth(30);
$sheet->getColumnDimension('K')->setWidth(30);

// Rename worksheet
$objPHPExcel->getActiveSheet()->setTitle('Krízisautó havi adatközlés');


// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);


// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="01simple.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
