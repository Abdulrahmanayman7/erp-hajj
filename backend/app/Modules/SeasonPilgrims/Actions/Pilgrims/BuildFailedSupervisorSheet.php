<?php

namespace App\Modules\SeasonPilgrims\Actions\Pilgrims;

use App\Modules\SeasonPilgrims\Support\SupervisorSheetHeaders;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Builds a repair workbook: sheet «data» with only failed rows (+ error reason column).
 * The first 9 columns match the official template so the file can be fixed and re-imported.
 */
final class BuildFailedSupervisorSheet
{
    /**
     * @param  list<array{values: array<string, mixed>, message: string}>  $failedRows
     */
    public function toBinary(array $failedRows): string
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('data');

        $headers = [...SupervisorSheetHeaders::ordered(), SupervisorSheetHeaders::ERROR_REASON];
        foreach ($headers as $index => $header) {
            $sheet->setCellValue([$index + 1, 1], $header);
        }

        foreach ($failedRows as $r => $failed) {
            $rowIndex = $r + 2;
            foreach (SupervisorSheetHeaders::ordered() as $c => $header) {
                $value = $failed['values'][$header] ?? null;
                if ($value === null) {
                    continue;
                }
                $sheet->setCellValue([$c + 1, $rowIndex], is_scalar($value) ? (string) $value : '');
            }
            $sheet->setCellValue(
                [count(SupervisorSheetHeaders::ordered()) + 1, $rowIndex],
                $failed['message'],
            );
        }

        $writer = new Xlsx($spreadsheet);
        $tmp = fopen('php://temp', 'r+b');
        assert($tmp !== false);
        $writer->save($tmp);
        rewind($tmp);
        $binary = stream_get_contents($tmp);
        fclose($tmp);

        return is_string($binary) ? $binary : '';
    }

    /**
     * @param  list<array{values: array<string, mixed>, message: string}>  $failedRows
     */
    public function toBase64(array $failedRows): string
    {
        return base64_encode($this->toBinary($failedRows));
    }
}
