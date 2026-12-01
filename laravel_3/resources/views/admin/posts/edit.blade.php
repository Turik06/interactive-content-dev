@extends('layouts.app')

@section('title', 'Редактирование поста')

@section('content')
    <div class="page-header">
        <h1>Редактировать: {{ $post->title }}</h1>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">К списку</a>
    </div>

    <form action="{{ route('admin.posts.update', $post) }}" method="POST" class="form-box">
        @csrf
        @method('PUT')
        @include('admin.posts._form')
        <button type="submit" class="btn">Сохранить</button>
    </form>
@endsection
