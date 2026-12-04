<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

/**
 * Reporte "humanizado" en Excel: título, foto del producto por fila,
 * solo las columnas necesarias, montos con formato y fila de totales.
 *
 * $columns: [['label' => 'Producto', 'type' => 'text|qty|money|date', 'width' => 30, 'total' => false], ...]
 * $rows:    [['image' => 'archivo.jpg'|null, 'values' => [...]], ...]  (values en el mismo orden que $columns)
 */
class ProductPhotoReportExport implements FromArray, WithEvents, WithTitle
{
    const HEADER_ROW = 4;
    const ROW_HEIGHT = 48; // puntos (~64px)
    const THUMB_PX = 120;

    protected $title;
    protected $subtitle;
    protected $columns;
    protected $rows;
    protected $currency;

    public function __construct(string $title, string $subtitle, array $columns, array $rows, string $currency = '')
    {
        $this->title = $title;
        $this->subtitle = $subtitle;

        //Solo columnas con datos: si nadie tiene, p. ej., marca, la columna no sale.
        //En cuanto algún producto la tenga llena, vuelve a aparecer sola.
        $keep = empty($rows) ? array_keys($columns) : [];
        foreach (empty($rows) ? [] : $columns as $i => $col) {
            foreach ($rows as $row) {
                $v = $row['values'][$i] ?? null;
                if ($v !== null && trim((string) $v) !== '') {
                    $keep[] = $i;
                    break;
                }
            }
        }
        $this->columns = array_values(array_intersect_key($columns, array_flip($keep)));
        $this->rows = array_map(function ($row) use ($keep) {
            $row['values'] = array_values(array_intersect_key($row['values'], array_flip($keep)));
            return $row;
        }, $rows);
        $this->currency = trim($currency);
    }

    /**
     * Construye y descarga el reporte con los datos de la sesión (negocio, moneda, rango de fechas).
     */
    public static function download(string $title, array $columns, array $rows)
    {
        $parts = [session('business.name')];
        $start = request()->input('start_date');
        $end = request()->input('end_date');
        if (!empty($start) && !empty($end)) {
            $parts[] = 'Del ' . \Carbon\Carbon::parse($start)->format('d/m/Y') . ' al ' . \Carbon\Carbon::parse($end)->format('d/m/Y');
        }
        $parts[] = 'Generado el ' . \Carbon\Carbon::now()->format('d/m/Y h:i A');
        $parts[] = count($rows) . ' registro(s)';

        $export = new self($title, implode('  ·  ', array_filter($parts)), $columns, $rows, session('currency.symbol', ''));
        $file = \Illuminate\Support\Str::slug($title) . '-' . date('Y-m-d');

        if (request()->input('export_photos') === 'pdf') {
            return $export->pdf($file . '.pdf');
        }

        return \Maatwebsite\Excel\Facades\Excel::download($export, $file . '.xlsx');
    }

    /**
     * Mismo reporte (mismas columnas y filas) en PDF con la foto del producto.
     */
    public function pdf(string $filename)
    {
        @ini_set('memory_limit', '512M');
        @set_time_limit(300);

        $dec = session('currency.decimal_separator', '.');
        $thou = session('currency.thousand_separator', ',');
        $symbol = $this->currency;
        $fmt = function ($v, $type) use ($dec, $thou, $symbol) {
            if ($v === '' || $v === null) {
                return '';
            }
            if ($type == 'money') {
                return trim($symbol . ' ' . number_format((float) $v, 2, $dec, $thou));
            }
            if ($type == 'qty') {
                $n = (float) $v;
                return number_format($n, floor($n) == $n ? 0 : 2, $dec, $thou);
            }
            return $v;
        };

        $rows = [];
        $totals = [];
        foreach ($this->rows as $row) {
            $cells = [];
            foreach ($this->columns as $i => $col) {
                $type = $col['type'] ?? 'text';
                $v = $row['values'][$i] ?? '';
                if (!empty($col['total']) && $v !== '' && $v !== null) {
                    $totals[$i] = ($totals[$i] ?? 0) + (float) $v;
                }
                $cells[] = $fmt($v, $type);
            }
            $rows[] = ['image' => $this->thumbnail($row['image'] ?? null), 'cells' => $cells];
        }
        $total_cells = [];
        foreach ($this->columns as $i => $col) {
            $total_cells[] = isset($totals[$i]) ? $fmt($totals[$i], $col['type'] ?? 'qty') : '';
        }

        $html = view('report.partials.photo_report_pdf', [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'columns' => $this->columns,
            'rows' => $rows,
            'total_cells' => $totals ? $total_cells : null,
        ])->render();

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => public_path('uploads/temp'),
            'mode' => 'utf-8',
            'format' => count($this->columns) > 6 ? 'A4-L' : 'A4',
            'margin_left' => 10, 'margin_right' => 10, 'margin_top' => 12, 'margin_bottom' => 14,
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);
        $mpdf->SetTitle($this->title);
        $mpdf->setFooter($this->title . '||Página {PAGENO} de {nbpg}');
        $mpdf->shrink_tables_to_fit = 1;
        $mpdf->WriteHTML($html);

        return response($mpdf->Output($filename, 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function title(): string
    {
        return mb_substr(preg_replace('/[\\\\\/\?\*\[\]:]/', '', $this->title), 0, 31);
    }

    public function array(): array
    {
        $data = [
            [$this->title],
            [$this->subtitle],
            [],
            array_merge(['Foto'], array_column($this->columns, 'label')),
        ];

        foreach ($this->rows as $row) {
            $values = [''];
            foreach ($this->columns as $i => $col) {
                $v = $row['values'][$i] ?? '';
                $type = $col['type'] ?? 'text';
                if (in_array($type, ['qty', 'money'])) {
                    $values[] = ($v === '' || $v === null) ? '' : (float) $v;
                } else {
                    $values[] = (string) $v;
                }
            }
            $data[] = $values;
        }

        return $data;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $total_cols = count($this->columns) + 1;
                $last_col = Coordinate::stringFromColumnIndex($total_cols);
                $first_data = self::HEADER_ROW + 1;
                $last_data = self::HEADER_ROW + count($this->rows);

                // Título y subtítulo
                $sheet->mergeCells("A1:{$last_col}1");
                $sheet->mergeCells("A2:{$last_col}2");
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('1F3864');
                $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('595959');
                $sheet->getRowDimension(1)->setRowHeight(26);

                // Encabezados
                $header = "A" . self::HEADER_ROW . ":{$last_col}" . self::HEADER_ROW;
                $sheet->getStyle($header)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
                $sheet->getRowDimension(self::HEADER_ROW)->setRowHeight(22);
                $sheet->freezePane('A' . $first_data);

                // Anchos y formatos por columna
                $sheet->getColumnDimension('A')->setWidth(12);
                $money_format = ($this->currency !== '' ? '"' . str_replace('"', '', $this->currency) . '" ' : '') . '#,##0.00';
                foreach ($this->columns as $i => $col) {
                    $letter = Coordinate::stringFromColumnIndex($i + 2);
                    $sheet->getColumnDimension($letter)->setWidth($col['width'] ?? 16);
                    if ($last_data < $first_data) {
                        continue;
                    }
                    $range = "{$letter}{$first_data}:{$letter}{$last_data}";
                    $type = $col['type'] ?? 'text';
                    if ($type == 'money') {
                        $sheet->getStyle($range)->getNumberFormat()->setFormatCode($money_format);
                    } elseif ($type == 'qty') {
                        $sheet->getStyle($range)->getNumberFormat()->setFormatCode('#,##0.##');
                    }
                    if (in_array($type, ['money', 'qty'])) {
                        $sheet->getStyle($range)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    } else {
                        $sheet->getStyle($range)->getAlignment()->setWrapText(true);
                    }
                }

                if ($last_data >= $first_data) {
                    $body = "A{$first_data}:{$last_col}{$last_data}";
                    $sheet->getStyle($body)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                    $sheet->getStyle($body)->getBorders()->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('D9D9D9');
                }

                // Filas: altura, cebra y fotos
                foreach ($this->rows as $n => $row) {
                    $r = $first_data + $n;
                    $sheet->getRowDimension($r)->setRowHeight(self::ROW_HEIGHT);
                    if ($n % 2 == 1) {
                        $sheet->getStyle("A{$r}:{$last_col}{$r}")->getFill()
                            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F2F6FC');
                    }

                    $path = $this->thumbnail($row['image'] ?? null);
                    if ($path) {
                        $drawing = new Drawing();
                        $drawing->setPath($path);
                        $drawing->setHeight(56);
                        $drawing->setCoordinates("A{$r}");
                        $drawing->setOffsetX(8);
                        $drawing->setOffsetY(4);
                        $drawing->setWorksheet($sheet);
                    } else {
                        $sheet->setCellValue("A{$r}", 'Sin foto');
                        $sheet->getStyle("A{$r}")->getFont()->setItalic(true)->setSize(8)->getColor()->setRGB('A6A6A6');
                        $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }
                }

                // Totales
                $has_totals = collect($this->columns)->contains(function ($c) {
                    return !empty($c['total']);
                });
                if ($has_totals && $last_data >= $first_data) {
                    $t = $last_data + 1;
                    $sheet->setCellValue("B{$t}", 'TOTAL');
                    foreach ($this->columns as $i => $col) {
                        if (empty($col['total'])) {
                            continue;
                        }
                        $letter = Coordinate::stringFromColumnIndex($i + 2);
                        $sheet->setCellValue("{$letter}{$t}", "=SUM({$letter}{$first_data}:{$letter}{$last_data})");
                        $sheet->getStyle("{$letter}{$t}")->getNumberFormat()
                            ->setFormatCode(($col['type'] ?? '') == 'money' ? $money_format : '#,##0.##');
                    }
                    $sheet->getStyle("A{$t}:{$last_col}{$t}")->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DDE5F2']],
                        'borders' => ['top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '1F3864']]],
                    ]);
                    $sheet->getRowDimension($t)->setRowHeight(22);
                }

                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setFitToWidth(1)->setFitToHeight(0);
            },
        ];
    }

    /**
     * Devuelve la ruta de una miniatura (para que el Excel no pese demasiado).
     */
    protected function thumbnail($image)
    {
        if (empty($image)) {
            return null;
        }
        $src = public_path('uploads/' . config('constants.product_img_path') . '/' . $image);
        if (!is_file($src)) {
            return null;
        }

        $dir = storage_path('app/excel_thumbs');
        $dest = $dir . '/' . md5($src . filemtime($src)) . '.jpg';
        if (is_file($dest)) {
            return $dest;
        }

        $info = @getimagesize($src);
        if (!$info || !function_exists('imagecreatetruecolor')) {
            return in_array($info[2] ?? null, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF]) ? $src : null;
        }

        switch ($info[2]) {
            case IMAGETYPE_JPEG: $img = @imagecreatefromjpeg($src); break;
            case IMAGETYPE_PNG:  $img = @imagecreatefrompng($src); break;
            case IMAGETYPE_GIF:  $img = @imagecreatefromgif($src); break;
            case IMAGETYPE_WEBP: $img = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false; break;
            default: $img = false;
        }
        if (!$img) {
            return null;
        }

        [$w, $h] = [$info[0], $info[1]];
        $scale = min(1, self::THUMB_PX / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));
        $thumb = imagecreatetruecolor($nw, $nh);
        imagefill($thumb, 0, 0, imagecolorallocate($thumb, 255, 255, 255));
        imagecopyresampled($thumb, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $ok = @imagejpeg($thumb, $dest, 85);
        imagedestroy($img);
        imagedestroy($thumb);

        return $ok ? $dest : null;
    }
}
