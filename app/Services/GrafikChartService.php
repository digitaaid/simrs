<?php

namespace App\Services;

use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GrafikChartService
{
    public const SLOTS = [6, 12, 18, 24];

    /**
     * Build 7-day sheets for the episode.
     *
     * @return array<int, array{page: int, days: array<int, string>, slotMap: array<string, mixed>, dayRows: array<string, Collection>}>
     */
    public static function buildSheets(Collection $items, ?Kunjungan $kunjungan = null, ?Kunjungan $kunjunganAsal = null, ?Kunjungan $kunjunganRanap = null): array
    {
        $candidateStarts = collect([
            $kunjunganAsal?->tgl_masuk ? Carbon::parse($kunjunganAsal->tgl_masuk)->startOfDay() : null,
            $kunjunganRanap?->tgl_masuk ? Carbon::parse($kunjunganRanap->tgl_masuk)->startOfDay() : null,
            $kunjungan?->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->startOfDay() : null,
            $items->min('tanggal') ? Carbon::parse($items->min('tanggal'))->startOfDay() : null,
        ])->filter();

        $startDate = $candidateStarts->isNotEmpty()
            ? $candidateStarts->sortBy(fn (Carbon $d) => $d->timestamp)->first()->copy()
            : now()->startOfDay();

        $maxItemDate = $items->max('tanggal')
            ? Carbon::parse($items->max('tanggal'))->startOfDay()
            : $startDate->copy();

        if ($maxItemDate->lt($startDate)) {
            $maxItemDate = $startDate->copy();
        }

        $totalDays = max(7, $startDate->diffInDays($maxItemDate) + 1);
        $totalPages = (int) ceil($totalDays / 7);

        $slotMap = [];
        $dayRows = [];
        foreach ($items as $item) {
            $tglKey = $item->tanggal ? Carbon::parse($item->tanggal)->format('Y-m-d') : null;
            if (!$tglKey) {
                continue;
            }
            $slotKey = $tglKey . '|' . (int) $item->jam_slot;
            $slotMap[$slotKey] = $item;
            if (!isset($dayRows[$tglKey])) {
                $dayRows[$tglKey] = collect();
            }
            $dayRows[$tglKey]->push($item);
        }

        $sheets = [];
        for ($page = 1; $page <= $totalPages; $page++) {
            $days = [];
            $offset = ($page - 1) * 7;
            for ($i = 0; $i < 7; $i++) {
                $days[] = $startDate->copy()->addDays($offset + $i)->format('Y-m-d');
            }
            $sheets[] = [
                'page' => $page,
                'days' => $days,
                'slotMap' => $slotMap,
                'dayRows' => $dayRows,
            ];
        }

        return $sheets;
    }

    /**
     * Pick the blood pressure display for each of the 2 half-day cells (Pagi: 6/12, Sore: 18/24).
     *
     * @return array{0: array{s: ?int, d: ?int}, 1: array{s: ?int, d: ?int}}
     */
    public static function getDailyBpPairs(string $day, array $slotMap): array
    {
        $pagi = null;
        foreach ([6, 12] as $s) {
            $row = $slotMap[$day . '|' . $s] ?? null;
            if ($row && ($row->tekanan_darah_sistole || $row->tekanan_darah_diastole)) {
                $pagi = ['s' => $row->tekanan_darah_sistole, 'd' => $row->tekanan_darah_diastole];
            }
        }

        $sore = null;
        foreach ([18, 24] as $s) {
            $row = $slotMap[$day . '|' . $s] ?? null;
            if ($row && ($row->tekanan_darah_sistole || $row->tekanan_darah_diastole)) {
                $sore = ['s' => $row->tekanan_darah_sistole, 'd' => $row->tekanan_darah_diastole];
            }
        }

        return [
            $pagi ?? ['s' => null, 'd' => null],
            $sore ?? ['s' => null, 'd' => null],
        ];
    }

    /**
     * Render the Nadi & Suhu grid + plotted lines to a PNG data URI for DomPDF.
     */
    public static function renderChartPngBase64(array $days, array $slotMap): string
    {
        if (!function_exists('imagecreatetruecolor')) {
            return '';
        }

        // High-res canvas matching 28 columns x 35 sub-rows (7 major intervals x 5 subdivisions)
        $cols = 28;
        $rows = 35;
        $colW = 36;
        $rowH = 14;
        $width = $cols * $colW + 1;
        $height = $rows * $rowH + 1;

        $img = imagecreatetruecolor($width, $height);
        imagesavealpha($img, true);

        $white = imagecolorallocate($img, 255, 255, 255);
        $gridLight = imagecolorallocate($img, 195, 195, 195);
        $gridMajor = imagecolorallocate($img, 80, 80, 80);
        $gridDay = imagecolorallocate($img, 40, 40, 40);
        $red = imagecolorallocate($img, 220, 38, 38);
        $blue = imagecolorallocate($img, 37, 99, 235);

        imagefill($img, 0, 0, $white);

        // Horizontal grid lines (35 sub-rows; every 5th is a major line)
        for ($r = 0; $r <= $rows; $r++) {
            $y = $r * $rowH;
            $isMajor = ($r % 5 === 0);
            $color = $isMajor ? $gridMajor : $gridLight;
            imageline($img, 0, $y, $width - 1, $y, $color);
            if ($isMajor && $r > 0 && $r < $rows) {
                imageline($img, 0, $y + 1, $width - 1, $y + 1, $color);
            }
        }

        // Vertical grid lines (28 slots; every 4th is a day boundary)
        for ($c = 0; $c <= $cols; $c++) {
            $x = $c * $colW;
            $isDay = ($c % 4 === 0);
            $color = $isDay ? $gridDay : $gridLight;
            imageline($img, $x, 0, $x, $height - 1, $color);
            if ($isDay && $c > 0 && $c < $cols) {
                imageline($img, $x + 1, 0, $x + 1, $height - 1, $color);
            }
        }

        $nadiPoints = [];
        $suhuPoints = [];

        foreach ($days as $dayIdx => $day) {
            foreach (self::SLOTS as $slotIdx => $slot) {
                $colIndex = $dayIdx * 4 + $slotIdx;
                $cx = (int) round(($colIndex + 0.5) * $colW);
                $row = $slotMap[$day . '|' . $slot] ?? null;
                if (!$row) {
                    continue;
                }

                if ($row->nadi !== null && $row->nadi >= 30 && $row->nadi <= 200) {
                    $clamped = max(40, min(180, (float) $row->nadi));
                    $ratio = ($clamped - 40.0) / 140.0;
                    $cy = (int) round(($height - 1) - $ratio * ($height - 1));
                    $nadiPoints[] = [$cx, $cy, $row->nadi];
                }

                if ($row->suhu !== null && $row->suhu >= 34 && $row->suhu <= 43) {
                    $clamped = max(35.0, min(42.0, (float) $row->suhu));
                    $ratio = ($clamped - 35.0) / 7.0;
                    $cy = (int) round(($height - 1) - $ratio * ($height - 1));
                    $suhuPoints[] = [$cx, $cy, $row->suhu];
                }
            }
        }

        // Draw Nadi polyline (Red, 3px)
        imagesetthickness($img, 3);
        for ($i = 1; $i < count($nadiPoints); $i++) {
            imageline($img, $nadiPoints[$i - 1][0], $nadiPoints[$i - 1][1], $nadiPoints[$i][0], $nadiPoints[$i][1], $red);
        }

        // Draw Suhu polyline (Blue, 3px)
        for ($i = 1; $i < count($suhuPoints); $i++) {
            imageline($img, $suhuPoints[$i - 1][0], $suhuPoints[$i - 1][1], $suhuPoints[$i][0], $suhuPoints[$i][1], $blue);
        }
        imagesetthickness($img, 1);

        // Draw Nadi markers (Red circles)
        foreach ($nadiPoints as $pt) {
            imagefilledellipse($img, $pt[0], $pt[1], 11, 11, $red);
        }

        // Draw Suhu markers (Blue triangles/diamonds)
        foreach ($suhuPoints as $pt) {
            $cx = $pt[0];
            $cy = $pt[1];
            imagefilledpolygon($img, [
                $cx, $cy - 6,
                $cx + 6, $cy,
                $cx, $cy + 6,
                $cx - 6, $cy,
            ], $blue);
        }

        ob_start();
        imagepng($img);
        $pngData = ob_get_clean();
        imagedestroy($img);

        return 'data:image/png;base64,' . base64_encode($pngData);
    }
}
