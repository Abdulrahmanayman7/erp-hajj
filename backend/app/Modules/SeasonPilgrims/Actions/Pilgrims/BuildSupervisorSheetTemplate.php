<?php

namespace App\Modules\SeasonPilgrims\Actions\Pilgrims;

use App\Modules\SeasonPilgrims\Support\SupervisorSheetHeaders;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class BuildSupervisorSheetTemplate
{
    public function execute(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('data');

        foreach (SupervisorSheetHeaders::ordered() as $index => $header) {
            $sheet->setCellValue([$index + 1, 1], $header);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer): void {
            $writer->save('php://output');
        }, 'توزيع-الحجاج-على-المشرفين-قالب.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
