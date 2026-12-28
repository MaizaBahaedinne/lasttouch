<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Support\SitePhoto;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('lasttouch:photos')]
#[Description('Cree les petites versions des photos du site qui n\'en ont pas encore')]
class PreparePhotos extends Command
{
    public function handle(): int
    {
        $done = 0;
        foreach (Project::whereNull('width')->get() as $project) {
            if ($size = SitePhoto::variants($project->photo)) {
                [$project->width, $project->height] = $size;
                $project->saveQuietly();
                $done++;
            }
        }
        $this->info("Photos preparees : $done");

        return self::SUCCESS;
    }
}
