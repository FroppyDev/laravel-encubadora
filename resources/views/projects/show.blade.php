@extends('layouts.navbar')

@section('styles')
    @parent

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f5f7fb;
            color: #243553;
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
        }

        .project-page {
            max-width: 1150px;
            margin: auto;
            padding: 35px 24px 70px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #246BCE;
            font-weight: 600;
        }

        .project-hero {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
        }

        .cover {
            width: 100%;
            max-height: 450px;
            background: #eaf0f8;
            overflow: hidden;
        }

        .cover img {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            display: block;
        }

        .hero-content {
            padding: 32px;
        }

        .category-tag {
            display: inline-block;
            background: #eff6ff;
            color: #246BCE;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-tag {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-published {
            background: #dcfce7;
            color: #15803d;
        }

        .status-draft {
            background: #fef3c7;
            color: #92400e;
        }

        .status-archived {
            background: #e2e8f0;
            color: #475569;
        }

        .project-title {
            font-size: clamp(27px, 4vw, 40px);
            line-height: 1.2;
            margin: 16px 0;
            color: #142D4E;
        }

        .project-summary {
            font-size: 17px;
            color: #64748b;
        }

        .project-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            color: #64748b;
            font-size: 13px;
            margin-top: 20px;
        }

        .project-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 9px;
            border: 1px solid #dce3ec;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            background: white;
            color: #243553;
        }

        .btn-primary {
            background: #246BCE;
            border-color: #246BCE;
            color: white;
        }

        .btn-primary:hover {
            background: #1d56a7;
        }

        .btn-danger {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #be123c;
        }

        .btn-success {
            background: #dcfce7;
            border-color: #bbf7d0;
            color: #15803d;
        }

        .btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .project-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 24px;
            margin-top: 24px;
            align-items: start;
        }

        .main-column,
        .side-column {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 25px;
        }

        .card h2 {
            font-size: 20px;
            margin: 0 0 20px;
            color: #142D4E;
        }

        .card h3 {
            font-size: 16px;
            color: #142D4E;
        }

        .description {
            white-space: pre-line;
            overflow-wrap: anywhere;
            margin: 0;
        }

        .technology-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .technology-tag {
            background: #eff6ff;
            color: #246BCE;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .reaction-form {
            display: inline;
        }

        .reaction-button {
            min-width: 100px;
            border-radius: 25px;
            font-size: 15px;
        }

        .reaction-button.active {
            background: #246BCE;
            color: white;
            border-color: #246BCE;
        }

        .section-divider {
            border: 0;
            border-top: 1px solid #e2e8f0;
            margin: 22px 0;
        }

        .comment-form textarea,
        .collaboration-form textarea,
        .update-form textarea,
        .update-form input,
        .comment-reply textarea {
            width: 100%;
            border: 1px solid #dce3ec;
            border-radius: 9px;
            padding: 12px;
            font: inherit;
            font-size: 14px;
            resize: vertical;
        }

        .comment-form textarea,
        .collaboration-form textarea,
        .update-form textarea,
        .comment-reply textarea {
            min-height: 100px;
        }

        .comment-form,
        .collaboration-form,
        .update-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .comment {
            padding: 16px 0;
            border-bottom: 1px solid #e9edf3;
        }

        .comment:last-child {
            border-bottom: 0;
        }

        .comment-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .comment-author {
            font-weight: 700;
            color: #142D4E;
        }

        .comment-date {
            font-size: 12px;
            color: #94a3b8;
        }

        .comment-body {
            white-space: pre-line;
            overflow-wrap: anywhere;
            margin: 10px 0;
        }

        .reply {
            margin: 15px 0 0 20px;
            padding: 14px;
            background: #f8fafc;
            border-radius: 10px;
        }

        .reply-toggle {
            color: #246BCE;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .reply-form {
            margin-top: 12px;
        }

        .update-item {
            padding: 18px 0;
            border-bottom: 1px solid #e9edf3;
        }

        .update-item:last-child {
            border-bottom: 0;
        }

        .update-date {
            font-size: 12px;
            color: #94a3b8;
        }

        .update-body {
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .request-item {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 12px;
        }

        .request-status {
            display: inline-block;
            border-radius: 20px;
            padding: 4px 9px;
            font-size: 11px;
            font-weight: 700;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .accepted {
            background: #dcfce7;
            color: #15803d;
        }

        .rejected {
            background: #fee2e2;
            color: #b91c1c;
        }

        .cancelled {
            background: #e2e8f0;
            color: #475569;
        }

        .muted {
            color: #64748b;
            font-size: 13px;
        }

        .empty-state {
            color: #94a3b8;
            text-align: center;
            padding: 20px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .owner-label {
            color: #246BCE;
            font-size: 12px;
            font-weight: 700;
        }

        @media(max-width: 850px) {
            .project-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .project-page {
                padding: 20px 14px 40px;
            }

            .hero-content,
            .card {
                padding: 20px;
            }

            .project-actions .btn {
                flex: 1;
            }

            .reply {
                margin-left: 8px;
            }
        }

        /* ==========================================
        GALERÍA MULTIMEDIA DEL PROYECTO
        ========================================== */

        .project-gallery-card {
            margin-top: 24px;
        }

        .project-gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .project-gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            aspect-ratio: 16 / 10;
        }

        .project-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            cursor: pointer;
            transition: transform .25s ease;
        }

        .project-gallery-item img:hover {
            transform: scale(1.04);
        }

        .project-gallery-video {
            grid-column: 1 / -1;
            width: 100%;
            border-radius: 12px;
            background: #000;
            overflow: hidden;
        }

        .project-gallery-video video {
            display: block;
            width: 100%;
            max-height: 500px;
            background: #000;
        }

        .gallery-empty {
            color: #94a3b8;
            font-size: 14px;
        }

        /* Modal para visualizar imágenes */

        .gallery-lightbox {
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0, 0, 0, .92);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .gallery-lightbox.active {
            display: flex;
        }

        .gallery-lightbox img {
            max-width: 95%;
            max-height: 90vh;
            object-fit: contain;
            border-radius: 8px;
        }

        .gallery-lightbox-close {
            position: absolute;
            top: 20px;
            right: 25px;
            border: none;
            background: transparent;
            color: white;
            font-size: 38px;
            cursor: pointer;
            line-height: 1;
        }

        @media(max-width: 600px) {
            .project-gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .gallery-lightbox {
                padding: 10px;
            }

            .gallery-lightbox img {
                max-width: 100%;
            }
        }

        .update-media-upload {
            margin-top: 15px;
        }

        .update-media-upload label {
            display: block;
            margin-bottom: 8px;
            color: #243553;
        }

        .update-media-upload label small {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-top: 3px;
        }

        .update-media-upload input[type="file"] {
            width: 100%;
            margin-bottom: 12px;
        }

        .update-media-preview {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin: 10px 0;
        }

        .update-preview-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            aspect-ratio: 1 / 1;
        }

        .update-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .update-preview-item video {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #000;
        }

        .update-preview-remove {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 50%;
            background: #dc2626;
            color: white;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media(max-width:600px) {
            .update-media-preview {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        
    </style>
@endsection


@section('content-navbar')

<div class="project-page">

    <a href="{{ route('home') }}" class="back-link">
        ← Volver a explorar proyectos
    </a>

    
    @if(auth()->id() === $project->user_id)
        <a
            class="btn btn-primary"
            href= "{{ route('projects.create', ['slug' => $project->slug]) }}"
            style="margin-bottom:12px;">
            Editar proyecto
        </a>

    @endif

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Hay errores en el formulario:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- ================================================= --}}
    {{-- ENCABEZADO DEL PROYECTO --}}
    {{-- ================================================= --}}

    <section class="project-hero">

        @if($project->image_url)
            <div class="cover">
                <img
                    src="{{ $project->image_url }}"
                    alt="Portada de {{ $project->title }}"
                >
            </div>
        @endif

        <div class="hero-content">

            <div style="display:flex; gap:10px; flex-wrap:wrap;">

                @if($project->category)
                    <span class="category-tag">
                        {{ $project->category->name }}
                    </span>
                @endif

                <span class="status-tag status-{{ $project->status }}">
                    {{ ucfirst($project->status) }}
                </span>

            </div>

            <h1 class="project-title">
                {{ $project->title }}
            </h1>

            <p class="project-summary">
                {{ $project->summary }}
            </p>

            <div class="project-meta">

                <span>
                    👤 {{ $project->user?->name ?? 'Usuario' }}
                </span>

                <span>·</span>

                <span>
                    📅 {{ $project->created_at->format('d/m/Y') }}
                </span>

                <span>·</span>

                <span>
                    ❤️ {{ $project->reactions_count }} reacciones
                </span>

                <span>·</span>

                <span>
                    💬 {{ $project->comments->count() }} comentarios
                </span>

            </div>


            {{-- ACCIONES --}}
            <div class="project-actions">

                @if($project->repository_url)
                    <a
                        href="{{ $project->repository_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn">
                        💻 Repositorio
                    </a>
                @endif

                @if($project->demo_url)
                    <a
                        href="{{ $project->demo_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary">
                        🚀 Ver demostración
                    </a>
                @endif

                @if($project->status === 'published')

                    <form
                        action="{{ route('projects.reaction.toggle', $project->slug) }}"
                        method="POST"
                        class="reaction-form">
                        @csrf

                        <button
                            type="submit"
                            class="btn reaction-button {{ $myReaction ? 'active' : '' }}">

                            {{ $myReaction ? '❤️ Te gusta' : '🤍 Me gusta' }}

                            ({{ $project->reactions_count }})
                        </button>
                    </form>

                @endif

            </div>

        </div>
        </section>

        {{-- ========================================= --}}
        {{-- GALERÍA MULTIMEDIA DEL PROYECTO --}}
        {{-- ========================================= --}}

        @php
            $projectGallery = $project->gallery_media ?? collect();

            $projectGalleryImages = $projectGallery
                ->filter(fn($media) => $media->type === 'project_image')
                ->values();

            $projectGalleryVideos = $projectGallery
                ->filter(fn($media) => $media->type === 'project_video')
                ->values();
        @endphp

        @if($projectGallery->isNotEmpty())

            <section class="card project-gallery-card">

                <h2>Galería del proyecto</h2>

                <div class="project-gallery-grid">

                    {{-- IMÁGENES --}}
                    @foreach($projectGalleryImages as $image)

                        <div class="project-gallery-item">

                            <img
                                src="{{ $image->url }}"
                                alt="{{ $image->alt ?? 'Imagen de ' . $project->title }}"
                                class="gallery-clickable-image"
                                data-full-image="{{ $image->url }}"
                                loading="lazy"
                            >

                        </div>

                    @endforeach

                    {{-- VIDEOS --}}
                    @foreach($projectGalleryVideos as $video)

                        <div class="project-gallery-video">

                            <video
                                controls
                                preload="metadata"
                            >
                                <source
                                    src="{{ $video->url }}"
                                    type="{{ $video->mime_type ?? 'video/mp4' }}"
                                >

                                Tu navegador no soporta la reproducción de video.
                            </video>

                        </div>

                    @endforeach

                </div>

            </section>

        @endif

        {{-- VISOR DE IMÁGENES --}}
        <div class="gallery-lightbox" id="galleryLightbox">

            <button
                type="button"
                class="gallery-lightbox-close"
                id="galleryLightboxClose"
                aria-label="Cerrar imagen"
            >
                &times;
            </button>

            <img
                src=""
                alt="Imagen ampliada"
                id="galleryLightboxImage"
            >

        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {

            const lightbox = document.getElementById('galleryLightbox');
            const lightboxImage = document.getElementById('galleryLightboxImage');
            const closeButton = document.getElementById('galleryLightboxClose');

            const galleryImages = document.querySelectorAll(
                '.gallery-clickable-image'
            );

            function openLightbox(imageUrl) {
                lightboxImage.src = imageUrl;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.remove('active');
                lightboxImage.src = '';
                document.body.style.overflow = '';
            }

            galleryImages.forEach(function (image) {
                image.addEventListener('click', function () {
                    openLightbox(this.dataset.fullImage);
                });
            });

            closeButton.addEventListener('click', closeLightbox);

            // Cerrar al hacer clic en el fondo
            lightbox.addEventListener('click', function (event) {
                if (event.target === lightbox) {
                    closeLightbox();
                }
            });

            // Cerrar con Escape
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && lightbox.classList.contains('active')) {
                    closeLightbox();
                }
            });

        });
        </script>

        <div class="project-grid">

        {{-- COLUMNA PRINCIPAL --}}
        <div class="main-column">


            {{-- DESCRIPCIÓN --}}
            <section class="card">

                <h2>Acerca del proyecto</h2>

                <div class="description">
                    {{ $project->description }}
                </div>

            </section>


            {{-- PROBLEMA --}}
            @if($project->problem_statement)

                <section class="card">

                    <h2>Problema que busca resolver</h2>

                    <div class="description">
                        {{ $project->problem_statement }}
                    </div>

                </section>

            @endif


            {{-- SOLUCIÓN --}}
            @if($project->proposed_solution)

                <section class="card">

                    <h2>Solución propuesta</h2>

                    <div class="description">
                        {{ $project->proposed_solution }}
                    </div>

                </section>

            @endif


            {{-- ================================================= --}}
            {{-- ACTUALIZACIONES --}}
            {{-- ================================================= --}}

            <section class="card">

                <h2>Actualizaciones del proyecto</h2>

                @if($project->user_id === auth()->id())

                        <form
                            action="{{ route('projects.updates.store', $project->slug) }}"
                            method="POST"
                            enctype="multipart/form-data"
                            class="update-form">
                        @csrf

                        <input
                            type="text"
                            name="title"
                            maxlength="180"
                            placeholder="Título de la actualización"
                            value="{{ old('title') }}"
                            required
                        >

                        <textarea
                            name="body"
                            placeholder="¿Qué novedades hay en tu proyecto?"
                            required
                        >{{ old('body') }}</textarea>

                        {{-- MULTIMEDIA DE LA ACTUALIZACIÓN --}}
                        <div class="update-media-upload">

                            <label for="updateImages">
                                <strong>Imágenes de la actualización</strong>
                                <small>Máximo 5 imágenes, 5 MB cada una.</small>
                            </label>

                            <input
                                type="file"
                                id="updateImages"
                                name="images[]"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                            >

                            <div id="updateImagesPreview" class="update-media-preview"></div>


                            <label for="updateVideo" style="margin-top:15px;">
                                <strong>Video de la actualización</strong>
                                <small>MP4, máximo 20 MB.</small>
                            </label>

                            <input
                                type="file"
                                id="updateVideo"
                                name="video"
                                accept="video/mp4"
                            >

                            <div id="updateVideoPreview" class="update-media-preview"></div>

                        </div>

                        <button class="btn btn-primary" type="submit">
                            Publicar actualización
                        </button>

                    </form>

                    <hr class="section-divider">

                @endif


                @forelse($project->updates as $update)

                    <article class="update-item">

                        <h3>{{ $update->title }}</h3>

                        <div class="update-date">
                            {{ $update->created_at->format('d/m/Y H:i') }}
                            · {{ $update->user?->name }}
                        </div>

                        <div class="update-body">
                            {{ $update->body }}
                        </div>

                        {{-- MULTIMEDIA DE LA ACTUALIZACIÓN --}}
                        @php
                            $updateMedia = $update->gallery_media ?? collect();

                            $updateImages = $updateMedia
                                ->where('type', 'update_image')
                                ->values();

                            $updateVideos = $updateMedia
                                ->where('type', 'update_video')
                                ->values();
                        @endphp

                        @if($updateMedia->isNotEmpty())

                            <div class="project-gallery-grid" style="margin-top:15px;">

                                {{-- IMÁGENES --}}
                                @foreach($updateImages as $image)

                                    <div class="project-gallery-item">

                                        <img
                                            src="{{ $image->url }}"
                                            alt="Imagen de actualización"
                                            class="gallery-clickable-image"
                                            data-full-image="{{ $image->url }}"
                                            loading="lazy"
                                        >

                                    </div>

                                @endforeach


                                {{-- VIDEOS --}}
                                @foreach($updateVideos as $video)

                                    <div class="project-gallery-video">

                                        <video controls preload="metadata">

                                            <source
                                                src="{{ $video->url }}"
                                                type="{{ $video->mime_type ?? 'video/mp4' }}"
                                            >

                                            Tu navegador no soporta la reproducción de video.

                                        </video>

                                    </div>

                                @endforeach

                            </div>

                        @endif

                        @if($update->user_id === auth()->id())

                            <form
                                action="{{ route('projects.updates.delete', $update->id) }}"
                                method="POST"
                                style="margin-top:12px;"
                                onsubmit="return confirm('¿Eliminar esta actualización?')">

                                @csrf

                                @if($errors->any())

                                    <div class="validation-errors" style="margin-bottom:15px;">

                                        @foreach($errors->all() as $error)
                                            <p style="color:#dc2626; margin:5px 0;">
                                                {{ $error }}
                                            </p>
                                        @endforeach

                                    </div>

                                @endif

                                @method('DELETE')

                                <button class="btn btn-danger" type="submit">
                                    Eliminar actualización
                                </button>

                            </form>

                        @endif

                    </article>

                @empty

                    <div class="empty-state">
                        Todavía no hay actualizaciones.
                    </div>

                @endforelse

            </section>


            {{-- ================================================= --}}
            {{-- COMENTARIOS --}}
            {{-- ================================================= --}}

            @if($project->status === 'published')

                <section class="card" id="comments">

                    <h2>
                        Comentarios
                        ({{ $project->comments->count() }})
                    </h2>


                    {{-- NUEVO COMENTARIO --}}
                    <form
                        action="{{ route('projects.comments.store', $project->slug) }}"
                        method="POST"
                        class="comment-form">

                        @csrf

                        <textarea
                            name="body"
                            placeholder="Escribe tu comentario..."
                            required
                            maxlength="5000"
                        >{{ old('body') }}</textarea>

                        <button class="btn btn-primary" type="submit">
                            Publicar comentario
                        </button>

                    </form>


                    <hr class="section-divider">


                    {{-- LISTA --}}
                    @forelse($project->comments as $comment)

                        <article class="comment">

                            <div class="comment-header">

                                <span class="comment-author">
                                    {{ $comment->user?->name ?? 'Usuario' }}
                                </span>

                                <span class="comment-date">
                                    {{ $comment->created_at->format('d/m/Y H:i') }}
                                </span>

                            </div>

                            <div class="comment-body">
                                {{ $comment->body }}
                            </div>


                            {{-- ELIMINAR COMENTARIO --}}
                            @if($comment->user_id === auth()->id())

                                <form
                                    action="{{ route('projects.comments.delete', $comment->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar comentario?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger" type="submit">
                                        Eliminar
                                    </button>

                                </form>

                            @endif


                            {{-- RESPONDER --}}
                            <details class="reply-form">

                                <summary class="reply-toggle">
                                    Responder
                                </summary>

                                <form
                                    action="{{ route('projects.comments.store', $project->slug) }}"
                                    method="POST"
                                    class="comment-form"
                                    style="margin-top:12px;">

                                    @csrf

                                    <input
                                        type="hidden"
                                        name="parent_id"
                                        value="{{ $comment->id }}"
                                    >

                                    <textarea
                                        name="body"
                                        placeholder="Escribe una respuesta..."
                                        required
                                        maxlength="5000"
                                    ></textarea>

                                    <button class="btn btn-primary" type="submit">
                                        Enviar respuesta
                                    </button>

                                </form>

                            </details>


                            {{-- RESPUESTAS --}}
                            @foreach($comment->replies as $reply)

                                <div class="reply">

                                    <div class="comment-header">

                                        <span class="comment-author">
                                            {{ $reply->user?->name ?? 'Usuario' }}
                                        </span>

                                        <span class="comment-date">
                                            {{ $reply->created_at->format('d/m/Y H:i') }}
                                        </span>

                                    </div>

                                    <div class="comment-body">
                                        {{ $reply->body }}
                                    </div>

                                    @if($reply->user_id === auth()->id())

                                        <form
                                            action="{{ route('projects.comments.delete', $reply->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Eliminar respuesta?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger" type="submit">
                                                Eliminar
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            @endforeach

                        </article>

                    @empty

                        <div class="empty-state">
                            Sé la primera persona en comentar este proyecto.
                        </div>

                    @endforelse

                </section>

            @endif

        </div>


        {{-- ================================================= --}}
        {{-- COLUMNA LATERAL --}}
        {{-- ================================================= --}}


        @php
            $project = $project ?? null;

            $selectedTechnologyIds = old(
                'technologies',
                $project?->technologies?->pluck('id')->toArray() ?? []
            );
        @endphp

        <aside class="side-column">


            {{-- TECNOLOGÍAS --}}
            <section class="card">

                <h2>Tecnologías</h2>

                <script>
                    const dialog = document.getElementById('miDialogo');
                    const abrirBtn = document.getElementById('btnTec');

                    abrirBtn.addEventListener('click', () => {
                        dialog.showModal();
                    });

                    dialog.addEventListener('close', () => {
                        console.log('Resultado:', dialog.returnValue);
                    });
                </script>
                
                <div class="technology-list">

                    @forelse($project->technologies as $technology)

                        <span class="technology-tag">
                            {{ $technology->name }}
                        </span>

                    @empty

                        <span class="muted">
                            No se han especificado tecnologías.
                        </span>

                    @endforelse

                </div>

            </section>


            {{-- COLABORACIÓN --}}
            @if($project->status === 'published')

                <section class="card">

                    <h2>Colaborar</h2>

                    @if($project->user_id !== auth()->id())

                        @if(!$myCollaborationRequest)

                            <p class="muted">
                                ¿Te interesa participar en este proyecto?
                                Envía una solicitud al creador.
                            </p>

                            <form
                                action="{{ route('projects.collaboration.store', $project->slug) }}"
                                method="POST"
                                class="collaboration-form">

                                @csrf

                                <textarea
                                    name="message"
                                    maxlength="3000"
                                    placeholder="Cuéntale al creador cómo te gustaría colaborar..."
                                ></textarea>

                                <button class="btn btn-primary" type="submit">
                                    Solicitar colaboración
                                </button>

                            </form>

                        @else

                            <p>
                                Tu solicitud:
                            </p>

                            <span class="request-status {{ $myCollaborationRequest->status }}">
                                {{ ucfirst($myCollaborationRequest->status) }}
                            </span>

                            @if($myCollaborationRequest->status === 'pending')

                                <form
                                    action="{{ route('projects.collaboration.cancel', $myCollaborationRequest->id) }}"
                                    method="POST"
                                    style="margin-top:15px;">

                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-danger" type="submit">
                                        Cancelar solicitud
                                    </button>

                                </form>

                            @elseif(in_array($myCollaborationRequest->status, ['rejected', 'cancelled']))

                                <p class="muted">
                                    Puedes enviar una nueva solicitud.
                                </p>

                                <form
                                    action="{{ route('projects.collaboration.store', $project->slug) }}"
                                    method="POST"
                                    class="collaboration-form">

                                    @csrf

                                    <textarea
                                        name="message"
                                        maxlength="3000"
                                        placeholder="Escribe un nuevo mensaje..."
                                    ></textarea>

                                    <button class="btn btn-primary" type="submit">
                                        Enviar nueva solicitud
                                    </button>

                                </form>

                            @endif

                        @endif

                    @else

                        <p class="muted">
                            Este es tu proyecto.
                        </p>

                    @endif

                </section>

            @endif


            {{-- SOLICITUDES RECIBIDAS DEL PROPIETARIO --}}
            @if($project->user_id === auth()->id())

                <section class="card">

                    <h2>
                        Solicitudes recibidas
                        ({{ $collaborationRequests->count() }})
                    </h2>

                    @forelse($collaborationRequests as $request)

                        <div class="request-item">

                            <strong>
                                {{ $request->user?->name }}
                            </strong>

                            <p class="muted">
                                {{ $request->created_at->format('d/m/Y') }}
                            </p>

                            <span class="request-status {{ $request->status }}">
                                {{ ucfirst($request->status) }}
                            </span>

                            @if($request->message)

                                <p class="description">
                                    {{ $request->message }}
                                </p>

                            @endif

                            @if($request->status === 'pending')

                                <div style="display:flex; gap:8px; flex-wrap:wrap;">

                                    <form
                                        action="{{ route('projects.collaboration.update', $request->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="accepted">

                                        <button class="btn btn-success" type="submit">
                                            Aceptar
                                        </button>

                                    </form>


                                    <form
                                        action="{{ route('projects.collaboration.update', $request->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="rejected">

                                        <button class="btn btn-danger" type="submit">
                                            Rechazar
                                        </button>

                                    </form>

                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="empty-state">
                            No has recibido solicitudes.
                        </div>

                    @endforelse

                </section>

            @endif

        </aside>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const technologyCheckboxes = Array.from(
        technologyList.querySelectorAll('input[type="checkbox"]')
    );

    
    const technologySearch = document.getElementById('technologySearch');
    const technologyList = document.getElementById('technologyList');
    const selectedTechnologies = document.getElementById('selectedTechnologies');

    
        // ==========================================
        // BUSCADOR DE TECNOLOGÍAS
        // ==========================================

        technologySearch.addEventListener('input', () => {

            const searchTerm = technologySearch.value
                .trim()
                .toLowerCase();

            let visibleCount = 0;

            technologyCheckboxes.forEach(checkbox => {

                const option = checkbox.closest('.technology-option');
                const technologyName = checkbox.dataset.name.toLowerCase();

                const matches = technologyName.includes(searchTerm);

                option.style.display = matches ? 'flex' : 'none';

                if (matches) {
                    visibleCount++;
                }
            });

            technologyEmpty.style.display =
                visibleCount === 0 ? 'block' : 'none';
        });

        // ==========================================
        // ACTUALIZAR TECNOLOGÍAS SELECCIONADAS
        // ==========================================

        function updateSelectedTechnologies() {

            const selected = technologyCheckboxes.filter(
                checkbox => checkbox.checked
            );

            // Actualizar apariencia de las opciones.
            technologyCheckboxes.forEach(checkbox => {

                const option = checkbox.closest('.technology-option');

                option.classList.toggle('selected', checkbox.checked);
            });

            // Actualizar contador.
            technologyCount.textContent =
                `${selected.length} seleccionadas`;

            // Actualizar etiquetas seleccionadas.
            selectedTechnologies.innerHTML = '';

            if (selected.length === 0) {

                const empty = document.createElement('span');

                empty.className = 'selected-empty';
                empty.textContent =
                    'Todavía no has seleccionado tecnologías.';

                selectedTechnologies.appendChild(empty);

            } else {

                selected.forEach(checkbox => {

                    const tag = document.createElement('span');
                    tag.className = 'selected-tech';

                    const name = document.createElement('span');
                    name.textContent = checkbox.dataset.name;

                    const removeButton = document.createElement('button');

                    removeButton.type = 'button';
                    removeButton.className = 'remove-tech';
                    removeButton.textContent = '×';

                    removeButton.setAttribute(
                        'aria-label',
                        `Quitar ${checkbox.dataset.name}`
                    );

                    removeButton.addEventListener('click', () => {

                        checkbox.checked = false;

                        updateSelectedTechnologies();
                    });

                    tag.appendChild(name);
                    tag.appendChild(removeButton);

                    selectedTechnologies.appendChild(tag);
                });
            }

            // Actualizar vista previa.
            previewTechnologies.innerHTML = '';

            if (selected.length === 0) {

                const emptyTag = document.createElement('span');
                emptyTag.textContent = 'Sin tecnologías';

                previewTechnologies.appendChild(emptyTag);

            } else {

                selected.forEach(checkbox => {

                    const tag = document.createElement('span');

                    tag.textContent = checkbox.dataset.name;

                    previewTechnologies.appendChild(tag);
                });
            }
        }

        // ==========================================
        // EVENTOS DE SELECCIÓN
        // ==========================================

        technologyCheckboxes.forEach(checkbox => {

            checkbox.addEventListener('change', () => {
                updateSelectedTechnologies();
            });

        });

    const technologyCount = document.getElementById('technologyCount');
    const technologyEmpty = document.getElementById('technologyEmpty');

    const imagesInput = document.getElementById('updateImages');
    const imagesPreview = document.getElementById('updateImagesPreview');

    const videoInput = document.getElementById('updateVideo');
    const videoPreview = document.getElementById('updateVideoPreview');

    if (!imagesInput || !videoInput) return;

    let selectedImages = [];
    let videoObjectUrl = null;

    // =========================================
    // IMÁGENES
    // =========================================

    imagesInput.addEventListener('change', function () {

        const incomingFiles = Array.from(this.files || []);

        selectedImages = incomingFiles;

        if (selectedImages.length > 5) {
            alert('Solo puedes seleccionar un máximo de 5 imágenes.');
            selectedImages = selectedImages.slice(0, 5);
        }

        syncImagesInput();
        renderImagesPreview();
    });

    function syncImagesInput() {

        const dataTransfer = new DataTransfer();

        selectedImages.forEach(file => {
            dataTransfer.items.add(file);
        });

        imagesInput.files = dataTransfer.files;
    }

    function renderImagesPreview() {

        imagesPreview.innerHTML = '';

        selectedImages.forEach((file, index) => {

            const objectUrl = URL.createObjectURL(file);

            const item = document.createElement('div');
            item.className = 'update-preview-item';

            const image = document.createElement('img');
            image.src = objectUrl;
            image.alt = file.name;

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'update-preview-remove';
            removeButton.textContent = '×';
            removeButton.title = 'Eliminar imagen';

            removeButton.addEventListener('click', function () {

                selectedImages.splice(index, 1);

                syncImagesInput();
                renderImagesPreview();
            });

            item.appendChild(image);
            item.appendChild(removeButton);

            imagesPreview.appendChild(item);
        });
    }

    // =========================================
    // VIDEO
    // =========================================

    videoInput.addEventListener('change', function () {

        videoPreview.innerHTML = '';

        if (videoObjectUrl) {
            URL.revokeObjectURL(videoObjectUrl);
            videoObjectUrl = null;
        }

        const file = this.files[0];

        if (!file) return;

        if (file.size > 20 * 1024 * 1024) {

            alert('El video no puede superar los 20 MB.');

            videoInput.value = '';
            return;
        }

        videoObjectUrl = URL.createObjectURL(file);

        const item = document.createElement('div');
        item.className = 'update-preview-item';

        const video = document.createElement('video');
        video.src = videoObjectUrl;
        video.controls = true;

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'update-preview-remove';
        removeButton.textContent = '×';
        removeButton.title = 'Eliminar video';

        removeButton.addEventListener('click', function () {

            videoInput.value = '';
            videoPreview.innerHTML = '';

            if (videoObjectUrl) {
                URL.revokeObjectURL(videoObjectUrl);
                videoObjectUrl = null;
            }
        });

        item.appendChild(video);
        item.appendChild(removeButton);

        videoPreview.appendChild(item);
    });

});
</script>

@endsection