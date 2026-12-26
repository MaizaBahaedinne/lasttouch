<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Support\SitePhoto;
use Illuminate\Database\Seeder;

/** Premieres photos de chantier. Celles qui restent a confirmer ne sont pas publiees. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        if (Project::exists()) {
            return;
        }

        // fichier, service, en cours, publie, [en, ar, fr, de]
        $rows = [
            ['moroccan-majlis', 'plaster', false, true, ['Moroccan-style majlis', 'مجلس على الطراز المغربي', 'Majlis de style marocain', 'Majlis im marokkanischen Stil']],
            ['gilded-dome', 'plaster', true, true, ['Dome and gilded mouldings', 'قبة وزخارف مذهبة', 'Coupole et moulures dorées', 'Kuppel und vergoldeter Stuck']],
            ['relief-ceiling', 'plaster', false, true, ['Relief patterns on ceiling and wall', 'نقوش بارزة على السقف والجدار', 'Motifs en relief au plafond et au mur', 'Reliefmuster an Decke und Wand']],
            ['curved-ceiling', 'ceilings', true, true, ['Curved suspended ceiling', 'سقف معلق منحنٍ', 'Faux plafond en courbes', 'Geschwungene abgehängte Decke']],
            ['spotlight-ceiling', 'ceilings', false, true, ['Recessed ceiling with indirect light', 'سقف غائر بإضاءة مخفية', 'Plafond en retrait et lumière indirecte', 'Vertiefte Decke mit indirektem Licht']],
            ['arched-wall', 'ceilings', true, true, ['Arched TV wall', 'جدار تلفاز مقوس', 'Mur TV en arc', 'TV-Wand mit Bogen']],
            ['terrace', 'tiling', false, false, ['Terrace tiling', 'تبليط شرفة', "Carrelage d'une terrasse", 'Terrassenfliesen']],
            ['pool', 'tiling', false, false, ['Pool surround', 'محيط مسبح', 'Plage de piscine', 'Poolumrandung']],
            ['villa-3d', null, false, false, ['Villa, 3D view', 'فيلا، منظور ثلاثي الأبعاد', 'Villa, vue 3D', 'Villa, 3D-Ansicht']],
        ];

        foreach ($rows as $position => [$file, $service, $inProgress, $published, $titles]) {
            Project::create([
                'photo' => SitePhoto::store(file_get_contents(database_path("seeders/photos/$file.webp"))),
                'title' => array_combine(['en', 'ar', 'fr', 'de'], $titles),
                'service' => $service,
                'in_progress' => $inProgress,
                'is_published' => $published,
                'position' => $position + 1,
            ]);
        }
    }
}
