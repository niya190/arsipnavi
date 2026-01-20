<?php

/**
 * Helpers - Arsip Navigation System
 * 
 * Kumpulan helper functions untuk sistem manajemen arsip navigasi
 */

// =====================================================
// STATUS FORMATTING
// =====================================================

/**
 * Format status dengan color badge
 * 
 * @param string $status Status value
 * @param string $type Tipe dokumen (arsip, nota, perlengkapan)
 * 
 * @return string HTML badge
 */
if (!function_exists('status_badge')) {
    function status_badge(string $status, string $type = 'arsip'): string
    {
        $badges = [
            'arsip' => [
                'aktif' => '<span class="badge bg-success">Aktif</span>',
                'arsip' => '<span class="badge bg-info">Arsip</span>',
                'revisi' => '<span class="badge bg-warning">Revisi</span>',
            ],
            'nota' => [
                'draft' => '<span class="badge bg-secondary">Draft</span>',
                'terkirim' => '<span class="badge bg-info">Terkirim</span>',
                'diterima' => '<span class="badge bg-primary">Diterima</span>',
                'diproses' => '<span class="badge bg-warning">Diproses</span>',
                'selesai' => '<span class="badge bg-success">Selesai</span>',
            ],
            'perlengkapan' => [
                'aktif' => '<span class="badge bg-success">Aktif</span>',
                'tidak_aktif' => '<span class="badge bg-secondary">Tidak Aktif</span>',
                'perbaikan' => '<span class="badge bg-warning">Perbaikan</span>',
            ]
        ];

        return $badges[$type][$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
    }
}

// =====================================================
// URGENCY FORMATTING
// =====================================================

/**
 * Format urgensi dengan color badge
 * 
 * @param string $urgency Tingkat urgensi
 * 
 * @return string HTML badge
 */
if (!function_exists('urgency_badge')) {
    function urgency_badge(string $urgency): string
    {
        $badges = [
            'rendah' => '<span class="badge bg-success">Rendah</span>',
            'sedang' => '<span class="badge bg-info">Sedang</span>',
            'tinggi' => '<span class="badge bg-warning">Tinggi</span>',
            'sangat_tinggi' => '<span class="badge bg-danger">Sangat Tinggi</span>',
        ];

        return $badges[$urgency] ?? '<span class="badge bg-secondary">' . ucfirst($urgency) . '</span>';
    }
}

// =====================================================
// ACCESS LEVEL FORMATTING
// =====================================================

/**
 * Format access level dengan color badge
 * 
 * @param string $level Level akses
 * 
     * @return string HTML badge
 */
if (!function_exists('access_level_badge')) {
    function access_level_badge(string $level): string
    {
        $badges = [
            'publik' => '<span class="badge bg-success">Publik</span>',
            'internal' => '<span class="badge bg-info">Internal</span>',
            'rahasia' => '<span class="badge bg-danger">Rahasia</span>',
        ];

        return $badges[$level] ?? '<span class="badge bg-secondary">' . ucfirst($level) . '</span>';
    }
}

// =====================================================
// FILE UTILITIES
// =====================================================

/**
 * Format file size ke format human-readable
 * 
 * @param int $bytes Ukuran file dalam bytes
 * 
 * @return string Ukuran file yang diformat
 */
if (!function_exists('format_file_size')) {
    function format_file_size(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}

/**
 * Get file icon berdasarkan extension
 * 
 * @param string $extension File extension
 * 
 * @return string Icon class
 */
if (!function_exists('get_file_icon')) {
    function get_file_icon(string $extension): string
    {
        $icons = [
            'pdf' => 'fa-file-pdf text-danger',
            'doc' => 'fa-file-word text-primary',
            'docx' => 'fa-file-word text-primary',
            'xls' => 'fa-file-excel text-success',
            'xlsx' => 'fa-file-excel text-success',
            'txt' => 'fa-file-text text-secondary',
            'jpg' => 'fa-file-image text-warning',
            'jpeg' => 'fa-file-image text-warning',
            'png' => 'fa-file-image text-warning',
            'zip' => 'fa-file-archive text-secondary',
            'rar' => 'fa-file-archive text-secondary',
        ];

        return $icons[strtolower($extension)] ?? 'fa-file text-secondary';
    }
}

/**
 * Check apakah file adalah image
 * 
 * @param string $extension File extension
 * 
     * @return bool
 */
if (!function_exists('is_image')) {
    function is_image(string $extension): bool
    {
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'];
        return in_array(strtolower($extension), $imageExtensions);
    }
}

// =====================================================
// DATE UTILITIES
// =====================================================

/**
 * Format tanggal ke format Indonesia
 * 
 * @param string $date Tanggal (format Y-m-d atau datetime)
 * @param string $format Format output (short/long)
 * 
 * @return string Tanggal yang diformat
 */
if (!function_exists('format_date_id')) {
    function format_date_id(string $date, string $format = 'long'): string
    {
        $months = [
            'January' => 'Januari',
            'February' => 'Februari',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'August' => 'Agustus',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember',
        ];

        $timestamp = strtotime($date);

        if ($format === 'short') {
            return date('d/m/Y', $timestamp);
        }

        $month = $months[date('F', $timestamp)];
        return date('d', $timestamp) . ' ' . $month . ' ' . date('Y', $timestamp);
    }
}

/**
 * Get relative time dari timestamp
 * 
 * @param string $date Tanggal
 * 
 * @return string Relative time (e.g., "2 jam yang lalu")
 */
if (!function_exists('relative_time')) {
    function relative_time(string $date): string
    {
        $timestamp = strtotime($date);
        $now = time();
        $diff = $now - $timestamp;

        if ($diff < 60) {
            return 'Baru saja';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' menit yang lalu';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam yang lalu';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' hari yang lalu';
        } else {
            return format_date_id($date, 'short');
        }
    }
}

// =====================================================
// TEXT UTILITIES
// =====================================================

/**
 * Truncate text dengan ellipsis
 * 
 * @param string $text Text yang akan di-truncate
 * @param int $length Panjang maksimal
 * @param string $suffix Suffix (default: "...")
 * 
 * @return string
 */
if (!function_exists('truncate_text')) {
    function truncate_text(string $text, int $length = 100, string $suffix = '...'): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }

        return substr($text, 0, $length) . $suffix;
    }
}

/**
 * Highlight keyword dalam text
 * 
 * @param string $text Text
 * @param string $keyword Keyword yang akan di-highlight
 * @param string $class CSS class untuk highlight
 * 
 * @return string HTML text dengan highlight
 */
if (!function_exists('highlight_keyword')) {
    function highlight_keyword(string $text, string $keyword, string $class = 'bg-warning'): string
    {
        return preg_replace(
            '/(' . preg_quote($keyword, '/') . ')/i',
            '<mark class="' . $class . '">$1</mark>',
            $text
        );
    }
}

// =====================================================
// ROLE & PERMISSION UTILITIES
// =====================================================

/**
 * Format role ke tampilan user-friendly
 * 
 * @param string $role Role
 * 
 * @return string Role yang diformat
 */
if (!function_exists('format_role')) {
    function format_role(string $role): string
    {
        $roles = [
            'admin' => 'Administrator',
            'pegawai' => 'Pegawai',
        ];

        return $roles[strtolower($role)] ?? ucfirst($role);
    }
}

/**
 * Get role badge
 * 
 * @param string $role Role
 * 
 * @return string HTML badge
 */
if (!function_exists('role_badge')) {
    function role_badge(string $role): string
    {
        $badges = [
            'admin' => '<span class="badge bg-danger">Administrator</span>',
            'pegawai' => '<span class="badge bg-info">Pegawai</span>',
        ];

        return $badges[strtolower($role)] ?? '<span class="badge bg-secondary">' . ucfirst($role) . '</span>';
    }
}

// =====================================================
// NAVIGATION UTILITIES
// =====================================================

/**
 * Check apakah current route is active
 * 
 * @param string $route Route name
 * @param string $class CSS class jika active
 * 
 * @return string CSS class jika active, empty string jika tidak
 */
if (!function_exists('is_active')) {
    function is_active(string $route, string $class = 'active'): string
    {
        $currentRoute = current_url();
        $baseUrl = base_url($route);

        if (strpos($currentRoute, $baseUrl) === 0) {
            return $class;
        }

        return '';
    }
}

/**
 * Check apakah current route matches pattern
 * 
 * @param string $pattern Route pattern
 * 
 * @return bool
 */
if (!function_exists('route_matches')) {
    function route_matches(string $pattern): bool
    {
        $uri = service('uri')->getSegments();
        $segments = explode('/', trim($pattern, '/'));

        if (count($uri) !== count($segments)) {
            return false;
        }

        foreach ($segments as $key => $segment) {
            if ($segment !== '*' && $segment !== ($uri[$key] ?? '')) {
                return false;
            }
        }

        return true;
    }
}
