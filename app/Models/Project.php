<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Photo de chantier montree sur le site, avec un titre par langue. */
#[Fillable(['title', 'service', 'photo', 'in_progress', 'is_published', 'position'])]
class Project extends Model
{
    protected function casts(): array
    {
        return ['title' => 'array', 'in_progress' => 'boolean', 'is_published' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::updated(function (Project $project) {
            if ($project->wasChanged('photo')) {
                Storage::disk('public')->delete($project->getPrevious()['photo']);
            }
        });
        static::deleted(fn (Project $project) => Storage::disk('public')->delete($project->photo));
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('position')->orderByDesc('id');
    }

    public function localTitle(): string
    {
        return ($this->title[app()->getLocale()] ?? null) ?: $this->title['en'];
    }

    public function photoUrl(): string
    {
        return asset('storage/'.$this->photo);
    }
}
