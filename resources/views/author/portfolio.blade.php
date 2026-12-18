@extends('layouts.author')

@section('title', 'Портфолио — Author Studio')

@section('content')

<div class="page-header">
    <h1 class="page-title">Портфолио</h1>
    <p class="page-subtitle">Управляйте своими работами.</p>
</div>

<div class="upload-zone mb-4" id="uploadZone">
    <i class="bi bi-cloud-upload"></i>
    <div class="fw-bold mt-2">Перетащите фото и видео сюда</div>
    <div class="text-muted-cine small mt-1">JPG, PNG, MP4 · до 2 ГБ · автосжатие</div>
    <button class="btn btn-dark mt-3" onclick="document.getElementById('fileInput').click()">
        Выбрать материалы
    </button>
    <input type="file" id="fileInput" multiple accept="image/*,video/*" style="display:none;">
</div>

<div class="portfolio-admin-grid">
    @forelse($portfolios as $item)
        <div class="portfolio-admin-item">
            @if($item->media_type === 'photo')
                <img src="{{ Storage::url($item->file_path) }}"
                     alt="{{ $item->title }}"
                     style="width:100%; height:100%; object-fit:cover;">
            @elseif($item->media_type === 'video')
                <video src="{{ Storage::url($item->file_path) }}"
                       controls
                       style="width:100%; height:100%; object-fit:cover;"></video>
            @else
                <div class="text-muted-cine p-3">Неизвестный тип</div>
            @endif

            {{-- Название --}}
            <div class="position-absolute bottom-0 start-0 p-2 w-100">
                <small class="text-white bg-dark bg-opacity-75 px-2 py-1 rounded d-block text-truncate">
                    {{ $item->title }}
                </small>
            </div>

            {{-- Кнопка удаления --}}
            <div class="portfolio-admin-actions">
                <form action="{{ route('author.portfolio.delete', $item) }}" method="POST"
                      onsubmit="return confirm('Удалить эту работу?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 text-muted-cine">
            <i class="bi bi-image fs-1 d-block mb-2"></i>
            Пока нет работ — загрузите первое фото
        </div>
    @endforelse
</div>

@endsection