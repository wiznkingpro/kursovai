<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>@yield('title', '.backstage')</title>
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/nav.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/config.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
	@stack('styles')
	<link rel="preconnect" href="https://googleapis.com">
	<link rel="preconnect" href="https://gstatic.com" crossorigin>
	<link href="https://googleapis.com" rel="stylesheet">
</head>
<body>
	<div class="background_nav"></div>
	<nav class="main_menu" id="main_menu">
		<div class="main_menu_content">
			<a href="{{ route('home') }}"><button class="menu-item">.Новости</button></a>
			<a href="{{ route('fashion') }}"><button class="menu-item">.Мода</button></a>
			<a href="{{ route('models.index') }}"><button class="menu-item">.Модели</button></a>
			<a href="{{ route('shop.index') }}"><button class="menu-item">.Магазин</button></a>
			<a href="{{ route('mailing.index') }}"><button class="menu-item">.Рассылка</button></a>
		</div>
	</nav>

	<section class="search_menu" id="search_menu">
		<div class="search_content">
			<h1 class="logo search-logo">.backstage <span class="logo-slogan">@yield('slogan', 'magazine')</span></h1>
			<form class="search-form" action="{{ route('search') }}" method="GET">
				<input type="search" name="q" value="{{ request('q') }}" placeholder="Поиск в .backstage-magazine" required minlength="2" maxlength="100">
			</form>
		</div>
	</section>

	<nav id="nav">
		<div class="nav_left">
			<button onclick="openMainMenu()">Меню</button>
			<button onclick="openSearchMenu()">Поиск</button>
		</div>
		<div class="nav_center">
			<h1 class="logo" onclick="window.location.href='{{ route('home') }}'" style="cursor: pointer;">.backstage <p class="logo-slogan">@yield('slogan', 'magazine')</p></h1>
		</div>
		<div class="nav_right">
			<a href="{{ route('cart.index') }}">
				<button>Корзина ({{ count(session('cart', [])) }})</button>
			</a>
		</div>
	</nav>

	@yield('content')

	<button id="scrollToTop" class="scroll-to-top" aria-label="Наверх">↑</button>

	<script src="{{ asset('assets/js/liquid-glass-nav.js') }}?v={{ time() }}"></script> 
	<script src="{{ asset('assets/js/index.js') }}"></script>

	@stack('scripts')
</body>
</html>
