<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;


class ProjectController extends Controller
{
    public function show(Project $project)
    {
        if (
            $project->status !== 'published' &&
            $project->user_id !== auth()->id()
        ) {
            abort(404);
        }

        $project->load([
            'user',
            'category',
            'technologies',

            'comments' => function ($query) {
                $query->whereNull('parent_id')
                    ->latest();
            },

            'comments.user',
            'comments.replies.user',

            'updates' => function ($query) {
                $query->latest();
            },

            'updates.user',
        ]);

        $project->loadCount('reactions');

        // Obtener la reacción del usuario actual.
        $myReaction = $project->reactions()
            ->where('user_id', auth()->id())
            ->where('type', 'like')
            ->first();

        // Solicitud del usuario actual.
        $myCollaborationRequest = $project->collaborationRequests()
            ->where('user_id', auth()->id())
            ->first();

        // Solicitudes recibidas: solo para el propietario.
        $collaborationRequests = collect();

        if ($project->user_id === auth()->id()) {
            $collaborationRequests = $project->collaborationRequests()
                ->with('user')
                ->latest()
                ->get();
        }

        return view('projects.show', compact(
            'project',
            'myReaction',
            'myCollaborationRequest',
            'collaborationRequests'
        ));
    }

    public function create(?string $slug = null)
    {

        $project = null;

        if ($slug !== null) {
            $project = Project::where('slug', $slug)
                ->where('user_id', auth()->id())
                ->firstOrFail();
        }

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $technologies = Technology::where('slug', '!=', '')
            ->orderBy('name')
            ->get(['id', 'name']);

        

        return view('projects.create', compact(
            'categories',
            'technologies',
            'project'
        ));
    }



    
    public function store(Request $request, MediaService $mediaService)
    {
        $validated = $request->validate([
            'project_id' => ['nullable', 'integer'],

            'title' => ['required', 'string', 'max:180'],
            'summary' => ['required', 'string', 'max:500'],

            'category' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_active', true),
            ],

            'description' => ['required', 'string'],
            'problem_statement' => ['nullable', 'string'],
            'proposed_solution' => ['nullable', 'string'],

            'repository_url' => ['nullable', 'url', 'max:2048'],
            'demo_url' => ['nullable', 'url', 'max:2048'],

            'technologies' => ['nullable', 'array'],
            'technologies.*' => [
                'integer',
                'distinct',
                'exists:technologies,id',
            ],

            // Portada
            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            // Galería: máximo 5 imágenes
            'gallery' => ['nullable', 'array', 'max:5'],
            'gallery.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            // Un video MP4 de máximo 20 MB
            'video' => [
                'nullable',
                'file',
                'mimes:mp4',
                'max:20480',
            ],

            'action' => [
                'required',
                Rule::in(['draft', 'published']),
            ],
        ]);

        $project = null;

        /*
        |--------------------------------------------------------------------------
        | Validar límites acumulativos al editar un proyecto
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['project_id'])) {

            $existingProject = Project::where('id', $validated['project_id'])
                ->where('user_id', $request->user()->id)
                ->firstOrFail();

            $existingMedia = $existingProject->gallery_media;

            $existingImages = $existingMedia->filter(function ($media) {
                return $media->type === 'project_image';
            })->count();

            $existingVideos = $existingMedia->filter(function ($media) {
                return $media->type === 'project_video';
            })->count();

            $newImages = count($request->file('gallery', []));
            $newVideos = $request->hasFile('video') ? 1 : 0;

            if (($existingImages + $newImages) > 5) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'gallery' => 'El proyecto no puede tener más de 5 imágenes en total.',
                ]);
            }

            if (($existingVideos + $newVideos) > 1) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'video' => 'El proyecto solamente puede tener un video.',
                ]);
            }
        }

        $coverMedia = null;
        $galleryMedia = [];

        $isNewProject = empty($validated['project_id']);

        try {

            /*
            |--------------------------------------------------------------------------
            | 1. Buscar proyecto existente o crear uno nuevo
            |--------------------------------------------------------------------------
            */

            if (!$isNewProject) {
                $project = Project::where('id', $validated['project_id'])
                    ->where('user_id', $request->user()->id)
                    ->firstOrFail();
            }

            /*
            |--------------------------------------------------------------------------
            | 2. Guardar los datos del proyecto
            |--------------------------------------------------------------------------
            */

            $project = DB::transaction(function () use (
                $request,
                $validated,
                $project,
                $isNewProject
            ) {

                $data = [
                    'category_id' => $validated['category'],
                    'title' => $validated['title'],
                    'summary' => $validated['summary'],
                    'description' => $validated['description'],

                    'problem_statement' =>
                        $validated['problem_statement'] ?? null,

                    'proposed_solution' =>
                        $validated['proposed_solution'] ?? null,

                    'repository_url' =>
                        $validated['repository_url'] ?? null,

                    'demo_url' =>
                        $validated['demo_url'] ?? null,

                    'status' => $validated['action'],
                ];

                if ($isNewProject) {

                    $data['user_id'] = $request->user()->id;

                    $data['slug'] = Str::slug($validated['title'])
                        . '-' . Str::lower(Str::ulid());

                    $project = Project::create($data);

                } else {

                    $project->update($data);
                }

                // Sincronizar tecnologías
                $project->technologies()->sync(
                    $validated['technologies'] ?? []
                );

                return $project;
            });

            /*
            |--------------------------------------------------------------------------
            | 3. Procesar portada
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('cover')) {

                $coverMedia = $mediaService->uploadProjectCover(
                    $request->file('cover'),
                    $request->user(),
                    $project
                );

                $project->update([
                    'cover_media_id' => (string) $coverMedia->getKey(),
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 4. Procesar galería de imágenes y video
            |--------------------------------------------------------------------------
            */

            $galleryFiles = [];

            if ($request->hasFile('gallery')) {
                $galleryFiles = array_merge(
                    $galleryFiles,
                    $request->file('gallery')
                );
            }

            if ($request->hasFile('video')) {
                $galleryFiles[] = $request->file('video');
            }

            if (!empty($galleryFiles)) {

                $galleryMedia = $mediaService->uploadProjectGallery(
                    $galleryFiles,
                    $request->user(),
                    $project
                );
            }

        } catch (Throwable $exception) {

            /*
            |--------------------------------------------------------------------------
            | 5. Limpiar archivos creados durante esta operación
            |--------------------------------------------------------------------------
            */

            if ($coverMedia) {
                try {
                    $mediaService->delete($coverMedia);
                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            foreach ($galleryMedia as $media) {
                try {
                    $mediaService->delete($media);
                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6. Eliminar proyecto nuevo si hubo error
            |--------------------------------------------------------------------------
            */

            if ($project && $isNewProject) {
                try {
                    $project->delete();
                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            throw $exception;
        }

        /*
        |--------------------------------------------------------------------------
        | 7. Mensaje de confirmación
        |--------------------------------------------------------------------------
        */

        if ($isNewProject) {

            $message = $project->status === 'published'
                ? '¡Tu proyecto se publicó correctamente!'
                : 'Tu proyecto se guardó como borrador.';

        } else {

            $message = $project->status === 'published'
                ? '¡Tu proyecto se actualizó y publicó correctamente!'
                : 'Tu proyecto se actualizó y guardó como borrador.';
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', $message);
    }

    public function delete(Project $project, MediaService $mediaService)
    {
        // Verificar que el usuario sea el propietario del proyecto.
        if (auth()->id() !== $project->user_id) {
            abort(403, 'No tienes permiso para eliminar este proyecto.');
        }

        // Obtener la portada de MongoDB antes de eliminar el proyecto.
        $media = null;

        if ($project->cover_media_id) {
            $media = \App\Models\Media::find($project->cover_media_id);
        }

        // Guardar información de la portada antigua de SQL, si existiera.
        $oldCoverPath = $project->cover_image_path;

        // Eliminar el proyecto de SQL.
        $project->delete();

        // Eliminar la portada de MongoDB y el archivo físico.
        if ($media) {
            try {
                $mediaService->delete($media);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        // Compatibilidad con proyectos que usaban la portada antigua.
        if ($oldCoverPath) {
            try {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($oldCoverPath);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('home')
            ->with('success', 'Tu proyecto se eliminó correctamente.');
    }

    public function myProjects(Request $request)
    {
        $user = $request->user();
        $projects = Project::where('user_id', $user->id)
            ->with('category')
            ->orderByDesc('created_at')
            ->get();

        return view('projects.myProjects', compact('projects'));
    }

}