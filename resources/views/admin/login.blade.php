@extends('layouts.app')

@section('title', 'Вход в систему — .backstage')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
@endpush

@section('content')
	<main class="content">
		<header class="content_fashion_title">
			<h2>— Авторизация редакции</h2>
		</header>

		<section class="admin_login_box">
			@error('email')
				<p class="admin_error">{{ $message }}</p>
			@enderror

			<form action="{{ route('admin.login.post') }}" method="POST" class="admin_form">
				@csrf
				<input type="email" name="email" value="{{ old('email') }}" placeholder="Email администратора" class="admin_input" required>
				<input type="password" name="password" placeholder="Пароль" class="admin_input" required>
				<button type="submit" class="admin_btn">Войти в панель</button>
			</form>
		</section>
	</main>
@endsection
