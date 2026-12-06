<?php

/*
|--------------------------------------------------------------------------
| Menu Sidebar Admin
|--------------------------------------------------------------------------
| Untuk menambah modul baru cukup tambahkan satu entri di bawah ini.
| Tampilan menu dirender oleh partial: admin/partials/menu-item.blade.php
|
|   label  : teks menu
|   route  : nama route tujuan menu
|   active : pola nama route agar menu ditandai aktif (mis. 'user.*')
|   icon   : daftar atribut "d" dari <path> (Heroicons outline 24x24)
*/

return [
    [
        'label'  => 'Dashboard',
        'route'  => 'dashboard.index',
        'active' => 'dashboard.*',
        'icon'   => [
            'M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z',
            'M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z',
        ],
    ],
    [
        'label'  => 'Pelanggan',
        'route'  => 'pelanggan.index',
        'active' => 'pelanggan.*',
        'icon'   => [
            'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z',
        ],
    ],
    [
        'label'  => 'User',
        'route'  => 'user.index',
        'active' => 'user.*',
        'icon'   => [
            'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
        ],
    ],
];
