@extends('layouts.app')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/mailing.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/article.css') }}">
@endpush

@section('content')
	<main class="content">
		<br>
		<header class="content_fashion_title">
			<h2>— Рассылка</h2>
		</header>
		
		<section class="mailing_main_cont">
			<p>Подпишитесь чтобы быть в тренде</p>
			<br>

			@if(session('success'))
				<p style="margin-bottom: 15px; font-weight: bold;">{{ session('success') }}</p>
			@endif

			@if(session('info'))
				<p style="margin-bottom: 15px; font-weight: bold;">{{ session('info') }}</p>
			@endif

			@if($errors->any())
				<div style="margin-bottom: 15px; color: #d00;">
					@foreach($errors->all() as $error)
						<p>{{ $error }}</p>
					@endforeach
				</div>
			@endif

			@if(session()->has('mailing_otp'))
				<p style="margin-bottom: 10px;">Код отправлен на <strong>{{ session('mailing_otp.email') }}</strong></p>
				<form action="{{ route('mailing.verify') }}" method="POST">
					@csrf
					<input type="text" name="code" placeholder="6-значный код" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" required autofocus>
					<br>
					<button type="submit">Подтвердить код</button>
				</form>
				<br>
				<form action="{{ route('mailing.reset') }}" method="POST">
					@csrf
					<button type="submit">Указать другой Email</button>
				</form>
			@else
				<form action="{{ route('mailing.send') }}" method="POST">
					@csrf
					<input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
					<br>
					<button type="submit">Получить код подтверждения</button>
				</form>
			@endif
		</section>
		<br>
	</main>
@endsection
