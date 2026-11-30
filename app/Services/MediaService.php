<?php

namespace App\Services;

use App\Models\Media;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class MediaService
{

    public function uploadProjectCover(
        UploadedFile $file,
        User $user,
        Project $project
    ): Media {
        return $this->uploadSingleMedia(
            $file,
            $user,
            'media/projects/' . $project->id . '/cover',
            'project_cover',
            [$project->id],
            'Portada de ' . $project->title
        );
    }

    public function uploadProjectGallery(
        array $files,
        User $user,
        Project $project
    ): array {
        $uploadedMedia = [];

        try {
            foreach ($files as $file) {
                $type = $file->getMimeType() === 'video/mp4'
                    ? 'project_video'
                    : 'project_image';

                $uploadedMedia[] = $this->uploadSingleMedia(
                    $file,
                    $user,
                    'media/projects/' . $project->id . '/gallery',
                    $type,
                    [$project->id],
                    'Multimedia de ' . $project->title
                );
            }

            DB::transaction(function () use ($project, $uploadedMedia) {

                $position = DB::table('project_media')
                    ->where('project_id', $project->id)
                    ->max('position') ?? 0;

                foreach ($uploadedMedia as $media) {
                    DB::table('project_media')->insert([
                        'project_id' => $project->id,
                        'media_id' => (string) $media->getKey(),
                        'position' => ++$position,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });

            return $uploadedMedia;

        } catch (Throwable $exception) {

            foreach ($uploadedMedia as $media) {
                $this->deletePhysicalAndDocument($media);
            }

            throw $exception;
        }
    }

    public function uploadUpdateMedia(
        array $files,
        User $user,
        ProjectUpdate $update
    ): array {
        $uploadedMedia = [];

        try {
            foreach ($files as $file) {
                $type = $file->getMimeType() === 'video/mp4'
                    ? 'update_video'
                    : 'update_image';

                $uploadedMedia[] = $this->uploadSingleMedia(
                    $file,
                    $user,
                    'media/projects/' . $update->project_id
                        . '/updates/' . $update->id,
                    $type,
                    [$update->project_id],
                    'Multimedia de actualización: ' . $update->title
                );
            }

            DB::transaction(function () use ($update, $uploadedMedia) {

                $position = DB::table('project_update_media')
                    ->where('project_update_id', $update->id)
                    ->max('position') ?? 0;

                foreach ($uploadedMedia as $media) {
                    DB::table('project_update_media')->insert([
                        'project_update_id' => $update->id,
                        'media_id' => (string) $media->getKey(),
                        'position' => ++$position,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });

            return $uploadedMedia;

        } catch (Throwable $exception) {

            foreach ($uploadedMedia as $media) {
                $this->deletePhysicalAndDocument($media);
            }

            throw $exception;
        }
    }

    private function uploadSingleMedia(
        UploadedFile $file,
        User $user,
        string $directory,
        string $type,
        array $projectIds = [],
        ?string $alt = null
    ): Media {
        $disk = 'public';

        $filename = Str::uuid() . '.' . $file->extension();

        $path = $file->storeAs(
            $directory,
            $filename,
            $disk
        );

        if (!$path) {
            throw new \RuntimeException(
                'No se pudo guardar el archivo multimedia.'
            );
        }

        try {
            return Media::create([
                'uploaded_by' => $user->id,
                'user_id' => $user->id,
                'project_ids' => $projectIds,
                'type' => $type,
                'disk' => $disk,
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'alt' => $alt,
            ]);

        } catch (Throwable $exception) {

            Storage::disk($disk)->delete($path);

            throw $exception;
        }
    }


    public function delete(Media $media): void
    {
        $this->deletePhysicalAndDocument($media);
    }

    private function deletePhysicalAndDocument(Media $media): void
    {
        Storage::disk($media->disk)->delete($media->path);

        $media->delete();
    }

    public function getUrl(Media $media): string
    {
        return Storage::disk($media->disk)->url($media->path);
    }
}