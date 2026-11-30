<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProjectUpdate extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'title',
        'body',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Multimedia asociada a la actualización.
     */
    public function getGalleryMediaAttribute()
    {
        if (!$this->id) {
            return collect();
        }

        $mediaIds = DB::table('project_update_media')
            ->where('project_update_id', $this->id)
            ->orderBy('position')
            ->pluck('media_id');

        return $mediaIds
            ->map(fn ($mediaId) => Media::find($mediaId))
            ->filter()
            ->values();
    }
}