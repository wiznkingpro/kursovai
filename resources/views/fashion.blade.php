@extends('layouts.app')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
@endpush

@section('content')
	<main class="content">
		<header class="content_fashion_title">
			<h2>— Мода</h2>
		</header>
		<section class="content_main_page">
			<figure class="content_main_page_fashion">
				<img src="{{ asset('assets/img/033._craig_green_ss26_-_photo_credit_amy_gwatkin.jpg') }}" alt="Мода">
			</figure>
		</section>

		<section class="content_two_page">
			@foreach($articles as $article)
				<article class="content_two_page_block" onclick="window.location.href='{{ route('articles.show', $article->slug) }}'" style="cursor: pointer;">
					<img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
					<p>— {{ $article->category }}</p>
					<strong>{{ $article->title }}</strong>
					<p>{{ $article->excerpt }}</p>
				</article>
			@endforeach
		</section>
		@include('partials.footer')
	</main>
@endsection
