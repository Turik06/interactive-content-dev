@extends('layouts.app')

@section('title', 'Новый пост')

@section('content')
    <div class="page-header">
        <h1>Новый пост</h1>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">К списку</a>
    </div>

    <form action="{{ route('admin.posts.store') }}" method="POST" class="form-box">
        @csrf
        @include('admin.posts._form')
        <button type="submit" class="btn">Создать</button>
    </form>
@endsection
