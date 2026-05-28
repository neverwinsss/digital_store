@extends('layouts.app')

@section('title', 'Редактировать товар')

@section('content')
    <h1>Редактировать товар</h1>
    <form class="card form" method="post" action="{{ route('admin.products.update', $product) }}">
        @csrf
        @method('patch')
        @include('admin.products._form', ['product' => $product])
    </form>
@endsection
