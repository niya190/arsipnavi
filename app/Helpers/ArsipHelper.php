<?php

/**
 * Arsip Navigation System Helpers
 * Fungsi-fungsi helper untuk aplikasi sistem manajemen arsip
 */

/**
 * Format status dengan color badge
 */
if (!function_exists('format_status')) {
    function format_status($status, $type = 'nota')
    {
        $colors = [
            'nota' => [
                'draft' => 'secondary',
                'terkirim' => 'info',
                'diterima' => 'primary',
                'diproses' => 'warning',
                'selesai' => 'success'
            ],
            'perlengkapan' => [
                'aktif' => 'success',
                'tidak_aktif' => 'secondary',
                'perbaikan' => 'warning'
            ],
            'arsip' => [
                'aktif' => 'success',
                'arsip' => 'info',
                'revisi' => 'warning'
            ]
        ];

        $color = $colors[$type][$status] ?? 'secondary';
        return '<span class="badge bg-' . $color . '">' . ucfirst(str_replace('_', ' ', $status)) . '</span>';
    }
}

/**
 * Format urgensi dengan color badge
 */
if (!function_exists('format_urgensi')) {
    function format_urgensi($urgensi)
    {
        $colors = [
            'rendah' => 'success',
            'sedang' => 'info',
            'tinggi' => 'warning',
            'sangat_tinggi' => 'danger'
        ];

        $color = $colors[$urgensi] ?? 'secondary';
        return '<span class="badge bg-' . $color . '">' . ucfirst(str_replace('_', ' ', $urgensi)) . '</span>';
    }
}

/**
 * Format kondisi dengan color badge
 */
if (!function_exists('format_kondisi')) {
    function format_kondisi($kondisi)
    {
        $colors = [
            'baik' => 'success',
            'cukup' => 'info',
            'rusak_ringan' => 'warning',
            'rusak_berat' => 'danger'
        ];

        $color = $colors[$kondisi] ?? 'secondary';
        return '<span class="badge bg-' . $color . '">' . ucfirst(str_replace('_', ' ', $kondisi)) . '</span>';
    }
}

/**
 * Format size file ke format readable
 */
if (!function_exists('format_file_size')) {
    function format_file_size($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}

/**
 * Format tanggal ke format Indonesia
 */
if (!function_exists('format_date_id')) {
    function format_date_id($date, $format = 'long')
    {
        if (!$date) {
            return '-';
        }

        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $timestamp = strtotime($date);
        if ($format == 'short') {
            return date('d/m/Y', $timestamp);
        } else {
            $day = date('d', $timestamp);
            $month = $months[date('n', $timestamp) - 1];
            $year = date('Y', $timestamp);
            return $day . ' ' . $month . ' ' . $year;
        }
    }
}

/**
 * Generate nomor urut untuk nota dinas
 * Format: ND/YYYYMMdd/001
 */
if (!function_exists('generate_nota_number')) {
    function generate_nota_number()
    {
        $date = date('YYYYmmdd');
        $prefix = 'ND/' . $date;

        // Cari nota dengan prefix ini
        $model = new \App\Models\NotaDinas();
        $lastNota = $model->like('nomor_nota', $prefix . '/%', 'after')
                          ->orderBy('nomor_nota', 'DESC')
                          ->first();

        if ($lastNota) {
            // Extract nomor urut dari nota terakhir
            $parts = explode('/', $lastNota['nomor_nota']);
            $lastNumber = (int)$parts[2];
            $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '001';
        }

        return $prefix . '/' . $nextNumber;
    }
}

/**
 * Generate nomor kode barang untuk perlengkapan
 * Format: PNAV/TIP/YYMMDD/001
 */
if (!function_exists('generate_barang_code')) {
    function generate_barang_code($tipe)
    {
        $tipeCodes = [
            'gps' => 'GPS',
            'kompas' => 'KMP',
            'peta' => 'PTA',
            'alat_ukur' => 'AUK',
            'radar' => 'RDR',
            'sonar' => 'SNR'
        ];

        $tipeCode = $tipeCodes[$tipe] ?? 'UNK';
        $date = date('ymd');
        $prefix = 'PNAV/' . $tipeCode . '/' . $date;

        // Cari barang dengan prefix ini
        $model = new \App\Models\PerlengkapanNavigasi();
        $lastBarang = $model->like('kode_barang', $prefix . '/%', 'after')
                           ->orderBy('kode_barang', 'DESC')
                           ->first();

        if ($lastBarang) {
            $parts = explode('/', $lastBarang['kode_barang']);
            $lastNumber = (int)$parts[3];
            $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '001';
        }

        return $prefix . '/' . $nextNumber;
    }
}

/**
 * Check if equipment needs calibration
 */
if (!function_exists('needs_calibration')) {
    function needs_calibration($lastCalibrationDate)
    {
        if (!$lastCalibrationDate) {
            return true; // Never calibrated
        }

        $lastDate = strtotime($lastCalibrationDate);
        $oneYearAgo = strtotime('-1 year');

        return $lastDate <= $oneYearAgo;
    }
}

/**
 * Get days until calibration needed
 */
if (!function_exists('days_until_calibration')) {
    function days_until_calibration($lastCalibrationDate)
    {
        if (!$lastCalibrationDate) {
            return 'Belum dikalibrasi';
        }

        $lastDate = strtotime($lastCalibrationDate);
        $nextCalibration = strtotime('+1 year', $lastDate);
        $today = strtotime('today');

        $daysLeft = ($nextCalibration - $today) / (60 * 60 * 24);

        if ($daysLeft < 0) {
            return 'Sudah melewati jadwal (' . abs(floor($daysLeft)) . ' hari)';
        }

        return floor($daysLeft) . ' hari';
    }
}

/**
 * Get display status for template
 */
if (!function_exists('get_status_class')) {
    function get_status_class($status, $type = 'nota')
    {
        $classes = [
            'nota' => [
                'draft' => 'warning',
                'terkirim' => 'info',
                'diterima' => 'primary',
                'diproses' => 'secondary',
                'selesai' => 'success'
            ],
            'perlengkapan' => [
                'aktif' => 'success',
                'tidak_aktif' => 'dark',
                'perbaikan' => 'warning'
            ]
        ];

        return $classes[$type][$status] ?? 'secondary';
    }
}

/**
 * Get icon for document type
 */
if (!function_exists('get_document_icon')) {
    function get_document_icon($type)
    {
        $icons = [
            'pdf' => 'fa-file-pdf',
            'doc' => 'fa-file-word',
            'docx' => 'fa-file-word',
            'xls' => 'fa-file-excel',
            'xlsx' => 'fa-file-excel',
            'txt' => 'fa-file-text',
            'jpg' => 'fa-file-image',
            'png' => 'fa-file-image',
            'zip' => 'fa-file-archive',
            'rar' => 'fa-file-archive'
        ];

        return $icons[$type] ?? 'fa-file';
    }
}

/**
 * Get icon for equipment type
 */
if (!function_exists('get_equipment_icon')) {
    function get_equipment_icon($type)
    {
        $icons = [
            'gps' => 'fa-location-dot',
            'kompas' => 'fa-compass',
            'peta' => 'fa-map',
            'alat_ukur' => 'fa-ruler',
            'radar' => 'fa-satellite',
            'sonar' => 'fa-water'
        ];

        return $icons[$type] ?? 'fa-tools';
    }
}

/**
 * Check if user can access document based on access level
 */
if (!function_exists('can_access_document')) {
    function can_access_document($akses_level, $userId = null)
    {
        if ($akses_level == 'publik') {
            return true;
        }

        if ($userId === null) {
            return false;
        }

        if ($akses_level == 'internal') {
            return true;
        }

        if ($akses_level == 'rahasia') {
            // Only admin or specific users
            // TODO: Implement permission checking
            return true;
        }

        return false;
    }
}

/**
 * Get access level label
 */
if (!function_exists('get_access_level_badge')) {
    function get_access_level_badge($level)
    {
        $colors = [
            'publik' => 'success',
            'internal' => 'info',
            'rahasia' => 'danger'
        ];

        $color = $colors[$level] ?? 'secondary';
        $icons = [
            'publik' => 'globe',
            'internal' => 'lock',
            'rahasia' => 'shield'
        ];
        $icon = $icons[$level] ?? 'lock';

        return '<span class="badge bg-' . $color . '"><i class="fas fa-' . $icon . '"></i> ' . ucfirst($level) . '</span>';
    }
}
