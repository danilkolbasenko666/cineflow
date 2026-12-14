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
    @foreach($portfolios as $item)
        <div class="portfolio-admin-item">
            @if($item->media_type === 'video')
                <video src="{{ asset('storage/' . $item->file_path) }}" controls></video>
            @else
                <img src="{{ $item->url }}" alt="{{ $item->title }}">
            @endif
            <div class="portfolio-admin-actions">
                <form action="{{ route('author.portfolio.delete', $item) }}" method="POST" onsubmit="return confirm('Удалить работу?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    @endforeach
</div>

@endsection