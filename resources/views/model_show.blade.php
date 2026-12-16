@extends('layouts.app')

@section('slogan', '.models')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/article.css') }}">
@endpush

@section('content')
	<main class="content">
		<article class="article_container">
			<header class="article_container_title">
				<h1>{{ $model->name }}</h1>
				<p> — {{ $model->height }} / {{ $model->weight }}</p>
			</header>
			<section class="article_container_optional_news">
				<figure class="article-image">
					<img src="{{ asset($model->main_image) }}" alt="{{ $model->name }}">
				</figure>
				@if($model->gallery)
					@foreach($model->gallery as $photo)
						<figure class="article-image">
							<img src="{{ asset($photo) }}" alt="{{ $model->name }}">
						</figure>
					@endforeach
				@endif
			</section>
		</article>
		@include('partials.footer')
	</main>
@endsection
