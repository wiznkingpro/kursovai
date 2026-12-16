@extends('layouts.app')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/shop.css') }}">
@endpush

@section('content')
	<main class="content">
		<header class="content_fashion_title">
			<h2>— Магазин</h2>
		</header>

		@if(session('success'))
			<p class="shop_flash_message">{{ session('success') }}</p>
		@endif

		<aside class="optional_page_shop">
			<header class="content_fashion_title">
				<h2>Глянцевые журналы</h2>
			</header>
			<section class="optional_page_shop_cont_items">
				@foreach($magazines as $item)
					<article class="optional_page_shop_item">
						<img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="shop_product_clickable" onclick="window.location.href='{{ route('products.show', $item->slug) }}'">
						<p>{{ $item->price }}$</p>
						<form action="{{ route('cart.add', $item->id) }}" method="POST" class="shop_cart_form">
							@csrf
							<button type="submit">В корзину</button>
						</form>
					</article>
				@endforeach
			</section>

			<header class="content_fashion_title">
				<h2>Clothes</h2>
			</header>
			<section class="optional_page_shop_cont_items">
				@foreach($clothes as $item)
					<article class="optional_page_shop_item">
						<img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="shop_product_clickable" onclick="window.location.href='{{ route('products.show', $item->slug) }}'">
						<div class="shop_item_info">
							<p class="shop_item_title">{{ $item->name }}</p>
							<p>{{ $item->price }}$</p>
						</div>
						<form action="{{ route('cart.add', $item->id) }}" method="POST" class="shop_cart_form">
							@csrf
							<button type="submit">В корзину</button>
						</form>
					</article>
				@endforeach
			</section>
		</aside>
		<br>
		@include('partials.footer')
	</main>
@endsection
