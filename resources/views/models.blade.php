@extends('layouts.app')

@section('slogan', '.models')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/models.css') }}">
@endpush

@section('content')
	<main class="content">
		<header class="content_fashion_title">
			<h2>— Models</h2>
		</header>
		<section class="models_main_cont">
			@foreach($models as $model)
				<article class="model_block" onclick="window.location.href='{{ route('models.show', $model->id) }}'" style="cursor: pointer;">
					<figure class="model_block_img">
						<img src="{{ asset($model->main_image) }}" alt="{{ $model->name }}">
					</figure>
					<div class="model_block_desc">
						<p>{{ $model->height }}</p>
						<p>{{ $model->weight }}</p>
						<p>{{ $model->name }}</p>
					</div>
				</article>
			@endforeach
		</section>
		@include('partials.footer')
	</main>
@endsection
