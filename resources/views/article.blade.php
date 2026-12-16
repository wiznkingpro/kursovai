@extends('layouts.app')

@section('title', $article->title . ' — .backstage')

@push('styles')
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/article.css') }}">
@endpush

@section('content')
	<main class="content">
		<article class="article_container">
			<header class="article_container_title">
				<h1>{{ $article->title }}</h1>
				<p> — {{ $article->category }}</p>
			</header>
			<section class="article_container_main_info">
				<figure class="article_container_main_info_photos">
					<img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
				</figure>
				<div class="article_container_main_info_text">
					@if($article->published_at)
						<p class="article_container_main_info_text_data">{{ $article->published_at->translatedFormat('d F Y') }}</p>
					@endif
					<p align="justify" class="article_container_main_info_text_description">
						{{ $article->excerpt }}
					</p>
					<br>
					@if($article->authors)
						<div class="article_container_main_info_authors">
							@foreach($article->authors as $role => $person)
								<p>{{ $role }} <a href="#">{{ $person }}</a></p>
							@endforeach
						</div>
					@endif
				</div>
			</section>

			<section class="article_container_optional_news">
				<div class="interview-dialog">
					<div class="dialog-entry">
						<p>{!! nl2br(e($article->content)) !!}</p>
					</div>
				</div>
			</section>
		</article>
		<br>
		@include('partials.footer')
	</main>
@endsection
