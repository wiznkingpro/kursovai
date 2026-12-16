@extends('layouts.app')

@section('title', 'Админ-панель — .backstage')

@push('styles')
	<link rel="stylesheet" href="{{ asset('assets/css/fashion.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
@endpush

@section('content')
	<main class="content">
		<header class="content_fashion_title admin_header">
			<h2>— Панель управления (.backstage)</h2>
			<form action="{{ route('admin.logout') }}" method="POST">
				@csrf
				<button type="submit" class="admin_btn_outline">Выйти</button>
			</form>
		</header>

		@if(session('success'))
			<p class="admin_success">{{ session('success') }}</p>
		@endif

		@if($errors->any())
			<div class="admin_error">
				@foreach($errors->all() as $err)
					<p>{{ $err }}</p>
				@endforeach
			</div>
		@endif

		<section class="admin_section" style="margin-bottom: 24px;">
			<form action="{{ route('admin.dashboard') }}" method="GET" style="display: flex; gap: 10px; align-items: center;">
				<input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Поиск по статьям, моделям, товарам, заказам, email..." class="admin_input" style="margin-bottom: 0; flex: 1;">
				<button type="submit" class="admin_btn">Найти</button>
				@if(!empty($search))
					<a href="{{ route('admin.dashboard') }}">
						<button type="button" class="admin_btn_outline">Сбросить</button>
					</a>
				@endif
			</form>
		</section>

		<div class="admin_grid">
			<section class="admin_card">
				<h3>Добавить статью</h3>
				<form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="admin_form">
					@csrf
					<input type="text" name="title" placeholder="Заголовок статьи (до 80 символов)" maxlength="80" class="admin_input" required>
					<input type="text" name="category" value="Мода" placeholder="Категория" class="admin_input" required>
					<input type="text" name="excerpt" placeholder="Краткий анонс" class="admin_input" required>
					<textarea name="content" placeholder="Полный текст статьи" rows="4" class="admin_input" required></textarea>
					<input type="file" name="image" accept="image/*" class="admin_input" required>
					<label class="admin_checkbox"><input type="checkbox" name="is_featured"> Главный баннер на главной</label>
					<button type="submit" class="admin_btn">Опубликовать</button>
				</form>
			</section>

			<section class="admin_card">
				<h3>Добавить товар в магазин</h3>
				<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="admin_form">
					@csrf
					<input type="text" name="name" placeholder="Название товара" class="admin_input" required>
					<select name="category" class="admin_input" required>
						<option value="clothes">Clothes (Одежда)</option>
						<option value="magazines">Magazines (Журналы)</option>
					</select>
					<input type="number" name="price" placeholder="Цена ($)" min="1" step="1" class="admin_input" required>
					<textarea name="description" placeholder="Описание товара" rows="4" class="admin_input" required></textarea>
					<input type="file" name="image" accept="image/*" class="admin_input" required>
					<button type="submit" class="admin_btn">Добавить товар</button>
				</form>
			</section>

			<section class="admin_card">
				<h3>Добавить модель</h3>
				<form action="{{ route('admin.models.store') }}" method="POST" enctype="multipart/form-data" class="admin_form">
					@csrf
					<input type="text" name="name" placeholder="Имя модели" class="admin_input" required>
					<input type="text" name="height" placeholder="Рост (например 6'1&quot;)" class="admin_input" required>
					<input type="text" name="weight" placeholder="Вес (например 60kg)" class="admin_input" required>
					<input type="file" name="main_image" accept="image/*" class="admin_input" required>
					<button type="submit" class="admin_btn">Добавить модель</button>
				</form>
			</section>

			<section class="admin_card">
				<h3>Добавить администратора</h3>
				<form action="{{ route('admin.users.store') }}" method="POST" class="admin_form">
					@csrf
					<input type="text" name="name" placeholder="Имя редактора" class="admin_input" required>
					<input type="email" name="email" placeholder="Email для входа" class="admin_input" required>
					<input type="password" name="password" placeholder="Пароль (минимум 8 символов)" minlength="8" class="admin_input" required>
					<button type="submit" class="admin_btn">Создать доступ</button>
				</form>
			</section>
		</div>

		<section class="admin_section">
			<h3>Заказы покупателей ({{ $orders->total() }})</h3>
			<div class="admin_table_wrap">
				<table class="admin_table">
					<thead>
						<tr>
							<th>ID</th>
							<th>Клиент</th>
							<th>Контакты</th>
							<th>Адрес</th>
							<th>Товары</th>
							<th>Сумма</th>
						</tr>
					</thead>
					<tbody>
						@forelse($orders as $order)
							<tr>
								<td>#{{ $order->id }}</td>
								<td>{{ $order->customer_name }}</td>
								<td>{{ $order->customer_email }} / {{ $order->customer_phone }}</td>
								<td>{{ $order->address }}</td>
								<td>
									@foreach($order->items as $item)
										<div>{{ $item['name'] }} (x{{ $item['quantity'] }})</div>
									@endforeach
								</td>
								<td><strong>{{ $order->total_price }}$</strong></td>
							</tr>
						@empty
							<tr><td colspan="6">{{ !empty($search) ? 'Ничего не найдено.' : 'Заказов пока нет.' }}</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
			{{ $orders->links() }}
		</section>

		<section class="admin_section">
			<h3>Подписчики рассылки ({{ $subscribers->total() }})</h3>
			<div class="admin_tags">
				@forelse($subscribers as $sub)
					<span class="admin_tag">{{ $sub->email }}</span>
				@empty
					<p>{{ !empty($search) ? 'Ничего не найдено.' : 'Подписчиков пока нет.' }}</p>
				@endforelse
			</div>
			{{ $subscribers->links() }}
		</section>

		<section class="admin_section">
			<h3>Управление статьями ({{ $articles->total() }})</h3>
			<div class="admin_table_wrap">
				<table class="admin_table">
					<tbody>
						@forelse($articles as $article)
							<tr>
								<td>{{ $article->title }}</td>
								<td class="admin_col_cat">{{ $article->category }}</td>
								<td class="admin_actions" style="display: flex; gap: 8px; justify-content: flex-end;">
									<a href="{{ route('admin.articles.edit', $article->id) }}">
										<button type="button" class="admin_btn_outline">Редактировать</button>
									</a>
									<form action="{{ route('admin.articles.delete', $article->id) }}" method="POST">
										@csrf
										@method('DELETE')
										<button type="submit" class="admin_btn_danger">Удалить</button>
									</form>
								</td>
							</tr>
						@empty
							<tr><td colspan="3">{{ !empty($search) ? 'Ничего не найдено.' : 'Статей пока нет.' }}</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
			{{ $articles->links() }}
		</section>

		<section class="admin_section">
			<h3>Управление товарами ({{ $products->total() }})</h3>
			<div class="admin_table_wrap">
				<table class="admin_table">
					<tbody>
						@forelse($products as $product)
							<tr>
								<td>{{ $product->name }}</td>
								<td class="admin_col_cat">{{ $product->price }}$</td>
								<td class="admin_actions">
									<form action="{{ route('admin.products.delete', $product->id) }}" method="POST">
										@csrf
										@method('DELETE')
										<button type="submit" class="admin_btn_danger">Удалить</button>
									</form>
								</td>
							</tr>
						@empty
							<tr><td colspan="3">{{ !empty($search) ? 'Ничего не найдено.' : 'Товаров пока нет.' }}</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
			{{ $products->links() }}
		</section>

		<section class="admin_section">
			<h3>Управление моделями ({{ $models->total() }})</h3>
			<div class="admin_table_wrap">
				<table class="admin_table">
					<tbody>
						@forelse($models as $model)
							<tr>
								<td>{{ $model->name }}</td>
								<td class="admin_col_cat">{{ $model->height }} / {{ $model->weight }}</td>
								<td class="admin_actions">
									<form action="{{ route('admin.models.delete', $model->id) }}" method="POST">
										@csrf
										@method('DELETE')
										<button type="submit" class="admin_btn_danger">Удалить</button>
									</form>
								</td>
							</tr>
						@empty
							<tr><td colspan="3">{{ !empty($search) ? 'Ничего не найдено.' : 'Моделей пока нет.' }}</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
			{{ $models->links() }}
		</section>
	</main>
@endsection
