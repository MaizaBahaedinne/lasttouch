<?php

/*
 * Informations publiques de l'entreprise (source : licence commerciale DET).
 * Ne jamais y mettre de donnees personnelles (passeport, date de naissance...).
 */
return [
    'name' => 'Last Touch',
    'legal_name' => 'AL LAMSA AL AKHERA INSTALLATION AND MAINTENANCE L.L.C',
    'legal_name_ar' => 'اللمسة الاخيرة للتركيب و الصيانة ش.ذ.م.م',
    'license_number' => '1592586',
    'phone' => '+971561021116',
    'phone_display' => '+971 56 102 1116',
    'email' => env('COMPANY_EMAIL', 'contact@lasttouch.ae'),

    // Pages officielles (Google Maps, Instagram, Facebook...), separees par des virgules.
    'profiles' => array_values(preg_grep('~^https?://~', preg_split('~[\s,]+(?=https?://)~', trim((string) env('COMPANY_PROFILES'))))),

    // Taux applique seulement si le numero fiscal (TRN) est rempli dans /admin.
    'vat_rate' => 5,

    // Activites autorisees par la licence : ne rien ajouter sans modification de celle-ci.
    'services' => [
        'air_conditioning', 'electromechanical', 'plumbing', 'electrical',
        'tiling', 'carpentry', 'wallpaper', 'ceilings', 'plaster',
    ],

    // Classement des services dans le menu et sur l'accueil.
    'service_groups' => [
        'behind' => ['plumbing', 'electrical', 'air_conditioning', 'electromechanical'],
        'finish' => ['plaster', 'ceilings', 'tiling', 'carpentry', 'wallpaper'],
    ],

    // L'anglais est la langue de base ; cet ordre est celui du menu.
    'locales' => [
        'en' => 'English',
        'ar' => 'العربية',
        'fr' => 'Français',
        'de' => 'Deutsch',
    ],
    'rtl_locales' => ['ar'],
];
