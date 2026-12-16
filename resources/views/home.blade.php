@extends('layouts.app')

@section('content')
	<main class="content">
		<br>
		<section class="content_main_page">
			@if($featured)
				<figure class="content_main_page_center_photo">
					<a href="{{ route('articles.show', $featured->slug) }}">
						<img src="{{ asset($featured->image) }}" alt="{{ $featured->title }}">
					</a>
				</figure>
			@endif

			<section class="content_main_page_last_photos">
				@foreach($articles->take(4) as $item)
					<article class="photo_item">
						<a href="{{ route('articles.show', $item->slug) }}">
							<img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
							<div class="content_main_page_last_photos_desc">
								<p class="content_main_page_last_photos_tag"> — {{ $item->category }}</p>
								<a href="{{ route('articles.show', $item->slug) }}" class="photo-caption">{{ $item->title }}</a>
							</div>
						</a>
					</article>
				@endforeach
			</section>
		</section>
	</main>

	<aside class="optional_page_shop">
		<div class="optional_page_shop_cont_items">
			@foreach($products as $product)
				<a href="{{ route('products.show', $product->slug) }}">
					<div class="optional_page_shop_item">
						<img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
					</div>
				</a>
			@endforeach
		</div>
	</aside>

	<main class="content">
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
