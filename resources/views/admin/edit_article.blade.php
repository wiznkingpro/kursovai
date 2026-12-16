@extends('layouts.app')

@section('title', 'Редактирование статьи — .backstage')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ time() }}">
@endpush

@section('content')
	<main class="content">
		<header class="content_fashion_title admin_header">
			<h2>— Редактирование статьи</h2>
			<a href="{{ route('admin.dashboard') }}">
				<button type="button" class="admin_btn_outline">Назад в панель</button>
			</a>
		</header>

		@if($errors->any())
			<div class="admin_error">
				@foreach($errors->all() as $err)
					<p>{{ $err }}</p>
				@endforeach
			</div>
		@endif

		<section class="admin_card admin_edit_box">
			<form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="admin_form">
				@csrf
				@method('PUT')

				<label class="admin_label">Заголовок (максимум 80 символов)</label>
				<input type="text" name="title" value="{{ old('title', $article->title) }}" maxlength="80" class="admin_input" required>

				<label class="admin_label">Категория</label>
				<input type="text" name="category" value="{{ old('category', $article->category) }}" class="admin_input" required>

				<label class="admin_label">Краткий анонс</label>
				<input type="text" name="excerpt" value="{{ old('excerpt', $article->excerpt) }}" class="admin_input" required>

				<label class="admin_label">Полный текст статьи (сохраняется в {{ $article->getRawOriginal('content') }})</label>
				<textarea name="content" rows="12" class="admin_input" required>{{ old('content', $article->content) }}</textarea>

				<label class="admin_label">Текущая обложка</label>
				<img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="admin_preview_img">

				<label class="admin_label">Заменить обложку (необязательно)</label>
				<input type="file" name="image" accept="image/*" class="admin_input">

				<label class="admin_checkbox">
					<input type="checkbox" name="is_featured" {{ $article->is_featured ? 'checked' : '' }}>
					Главный баннер на главной
				</label>

				<button type="submit" class="admin_btn">Сохранить изменения</button>
			</form>
		</section>
	</main>
@endsection
