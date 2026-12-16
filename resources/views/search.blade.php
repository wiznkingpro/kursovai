@extends('layouts.app')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
@endpush

@section('content')
	<main class="content">
		<header class="content_fashion_title">
			<h2>— Поиск: «{{ $query }}»</h2>
		</header>

		<section class="content_two_page">
			@forelse($articles as $article)
				<a href="{{ route('articles.show', $article->slug) }}">
					<article class="content_two_page_block">
						<img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
						<p>— {{ $article->category }}</p>
						<strong>{{ $article->title }}</strong>
						<p>{{ $article->excerpt }}</p>
					</article>
				</a>
			@empty
				<p style="padding: 20px;">По вашему запросу ничего не найдено.</p>
			@endforelse
		</section>
		@include('partials.footer')
	</main>
@endsection
