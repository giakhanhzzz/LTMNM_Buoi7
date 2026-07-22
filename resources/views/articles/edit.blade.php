@extends('layouts.app')
@section('title', 'Sửa bài viết')

@push('styles')
<style>
    form label { font-weight: 600; }
    form textarea:focus, form input:focus { outline: 2px solid #93C5FD; }
</style>
@endpush

@section('content')
    {{-- Bài tập 09: Breadcrumb điều hướng --}}
    @include('partials.breadcrumb')

    <h2>Sửa bài viết #{{ $article['id'] }}</h2>

    {{-- Bài tập 05 & 07: Form update với Method Spoofing (PUT) --}}
    <form action="{{ route('articles.update', $article['id']) }}" method="post">
        @csrf
        @method('PUT')

        {{-- Dùng Blade Component Input --}}
        <x-input name="title" label="Tiêu đề" :value="$article['title']" />

        <label style="display:block;margin:8px 0 4px">Nội dung</label>
        <textarea name="body" rows="6"
                  style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">{{ old('body', $article['body']) }}</textarea>
        @error('body')
            <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
        @enderror

        {{-- Bài tập 08: Dùng Blade Component Button --}}
        <div style="margin-top:10px">
            <x-button type="submit" variant="primary">Cập nhật</x-button>
        </div>
    </form>
@endsection