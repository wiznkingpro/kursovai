@extends('layouts.app')

@section('title', 'Корзина — .backstage')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/shop.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/article.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/cart.css') }}">
@endpush

@section('content')
	<main class="content">
		<header class="content_fashion_title">
			<h2>— Корзина ({{ $total }}$)</h2>
		</header>

		@if(session('success'))
			<p class="shop_flash_message">{{ session('success') }}</p>
		@endif

		@if(empty($cart))
			<section class="article_container cart_empty_block">
				<p class="cart_empty_text">Ваша корзина пока пуста.</p>
				<a href="{{ route('shop.index') }}">
					<button type="button" class="cart_btn_primary">Перейти в магазин</button>
				</a>
			</section>
		@else
			<aside class="optional_page_shop">
				<section class="optional_page_shop_cont_items">
					@foreach($cart as $id => $item)
						<article class="optional_page_shop_item">
							<img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}">
							<div class="shop_item_info">
								<p class="shop_item_title">{{ $item['name'] }}</p>
								<p>{{ $item['quantity'] }} шт. · {{ $item['price'] * $item['quantity'] }}$</p>
							</div>
							<form action="{{ route('cart.remove', $id) }}" method="POST" class="shop_cart_form">
								@csrf
								<button type="submit">Удалить</button>
							</form>
						</article>
					@endforeach
				</section>
			</aside>

			<article class="article_container cart_checkout_section">
				<header class="article_container_title">
					<h1>Оформление заказа</h1>
					<p> — Итого: {{ $total }}$</p>
				</header>

				@if($errors->any())
					<div class="cart_errors">
						@foreach($errors->all() as $error)
							<p>{{ $error }}</p>
						@endforeach
					</div>
				@endif

				<form action="{{ route('checkout') }}" method="POST" class="cart_checkout_form">
					@csrf
					<input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Ваше имя" class="cart_input" required>
					<input type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="Email" class="cart_input" required>
					<input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="Телефон" class="cart_input" required>
					<input type="text" name="address" value="{{ old('address') }}" placeholder="Адрес доставки (город, улица, дом)" class="cart_input" required>
					<button type="submit" class="cart_btn_primary">Подтвердить заказ на {{ $total }}$</button>
				</form>
			</article>
		@endif

		<br>
		@include('partials.footer')
	</main>
@endsection
