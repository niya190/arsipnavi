<?php

/**
 * Helper untuk Role & Permission
 */

if (!function_exists('getUserRole')) {
    /**
     * Get current user role from session
     */
    function getUserRole()
    {
        return session()->get('user_role') ?? 'pegawai';
    }
}

if (!function_exists('isAdmin')) {
    /**
     * Check if user is admin
     */
    function isAdmin()
    {
        return getUserRole() === 'admin';
    }
}

if (!function_exists('isPegawai')) {
    /**
     * Check if user is pegawai
     */
    function isPegawai()
    {
        return getUserRole() === 'pegawai';
    }
}

if (!function_exists('hasRole')) {
    /**
     * Check if user has specific role
     */
    function hasRole($role)
    {
        return getUserRole() === $role;
    }
}

if (!function_exists('canAccess')) {
    /**
     * Check if user can access resource
     * Admin can access everything, pegawai can only access certain features
     */
    function canAccess($resource)
    {
        $role = getUserRole();

        if ($role === 'admin') {
            return true;
        }

        $pegawaiAccess = [
            'nota-dinas',
            'arsip',
            'perlengkapan-navigasi',
            'view-statistics',
        ];

        return in_array($resource, $pegawaiAccess);
    }
}

if (!function_exists('getRoleBadge')) {
    /**
     * Get HTML badge for role
     */
    function getRoleBadge($role)
    {
        $badges = [
            'admin' => '<span class="badge badge-danger"><i class="fas fa-crown"></i> Admin</span>',
            'pegawai' => '<span class="badge badge-primary"><i class="fas fa-user"></i> Pegawai</span>',
        ];

        return $badges[$role] ?? '<span class="badge badge-secondary">Unknown</span>';
    }
}

if (!function_exists('getRoleColor')) {
    /**
     * Get color class for role
     */
    function getRoleColor($role)
    {
        $colors = [
            'admin' => 'danger',
            'pegawai' => 'primary',
        ];

        return $colors[$role] ?? 'secondary';
    }
}
