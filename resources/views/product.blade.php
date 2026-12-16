@extends('layouts.app')

@section('title', $product->name . ' — .backstage')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/product_page.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/article.css') }}">
@endpush

@section('content')
	<main class="content">
		<article class="article_container">
			<header class="article_container_title">
				<h1>{{ $product->name }}</h1>
				<form action="{{ route('cart.add', $product->id) }}" method="POST">
					@csrf
					<button type="submit">В корзину — ${{ $product->price }}</button>
				</form>
			</header>

			@if(session('success'))
				<p class="shop_flash_message">{{ session('success') }}</p>
			@endif

			<section class="article_container_main_info">
				<figure class="article_container_main_info_photos">
					<img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
				</figure>
				<div class="article_container_main_info_text">
					<p class="article_container_main_info_text_data">
						{{ $product->category === 'magazines' ? 'Печатное издание · Коллекционный выпуск' : 'Описание' }}
					</p>
					<p align="justify" class="article_container_main_info_text_description">{{ $product->description }}</p>
					<br>
					@if($product->specs)
						@foreach($product->specs as $key => $val)
							<p class="article_container_main_info_text_description"><strong>{{ $key }}:</strong> {{ $val }}</p>
						@endforeach
					@endif
					<p class="article_container_main_info_text_description"><strong>Цена:</strong> ${{ $product->price }}</p>
				</div>
			</section>

			@if($product->story)
				<section class="article_container_optional_news">
					<div class="interview-dialog">
						<div class="dialog-entry">
							<p><strong>{{ $product->category === 'magazines' ? 'Содержание номера и концепция' : 'История создания' }}</strong></p><hr><br>
							<p>{!! nl2br(e($product->story)) !!}</p>
						</div>
					</div>
				</section>
			@endif
			<br>
			@include('partials.footer')
		</article>
	</main>
@endsection
