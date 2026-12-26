<?php

    $wa = 'https://wa.me/'.ltrim(config('company.phone'), '+');
    $tel = 'tel:'.config('company.phone');
    $desc = [
        'air_conditioning' => "Pose, entretien et réparation des systèmes de climatisation et de ventilation.",
        'electromechanical' => "Installation et maintenance des pompes, moteurs et équipements techniques.",
        'plumbing' => "Tuyauterie, robinetterie, sanitaires et recherche de fuites.",
        'electrical' => "Câblage, tableaux, prises et éclairage.",
        'tiling' => "Pose de carrelage au sol et au mur, dans les pièces sèches et humides.",
        'carpentry' => "Portes, placards, éléments en bois et parquet.",
        'wallpaper' => "Préparation des murs et pose, raccords compris.",
        'ceilings' => "Faux plafonds et cloisons légères pour redessiner une pièce.",
        'plaster' => "Enduits, reprises et surfaces prêtes à finir.",
    ];
    $steps = [
        ['Vous décrivez le besoin', 'Par formulaire, WhatsApp ou téléphone, avec des photos si possible.'],
        ['Nous venons voir', 'Une visite sur place pour mesurer et comprendre.'],
        ['Vous recevez un devis', 'Le détail des travaux et du prix, par écrit.'],
        ['Nous réalisons', 'Les travaux, les finitions, puis la vérification avec vous.'],
    ];

return compact('wa', 'tel', 'desc', 'steps');
