<?php

/*
 * Informations publiques de l'entreprise (source : licence commerciale DET).
 * Ne jamais y mettre de donnees personnelles (passeport, date de naissance...).
 */
return [
    'name' => 'Al Lamsa Al Akhera',
    'legal_name' => 'AL LAMSA AL AKHERA INSTALLATION AND MAINTENANCE L.L.C',
    'legal_name_ar' => 'اللمسة الاخيرة للتركيب و الصيانة ش.ذ.م.م',
    'license_number' => '1592586',
    'phone' => '+971561021116',
    'phone_display' => '+971 56 102 1116',
    'email' => env('COMPANY_EMAIL', 'info@allamsaalakhera.com'),

    // Activites autorisees par la licence : ne rien ajouter sans modification de celle-ci.
    'services' => [
        'air_conditioning', 'electromechanical', 'plumbing', 'electrical',
        'tiling', 'carpentry', 'wallpaper', 'ceilings', 'plaster',
    ],

    'locales' => [
        'en' => 'English',
        'ar' => 'العربية',
        'fr' => 'Français',
        'de' => 'Deutsch',
    ],
    'rtl_locales' => ['ar'],
];
