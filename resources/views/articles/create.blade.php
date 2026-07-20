@extends('layouts.app')
@section('title','Sửa bài viết')

@push('styles')
<style>
    form label { font-weight: 600; }
    form textarea:focus, form input:focus { outline: 2px solid #93C5FD; }
</style>
@endpush

@section('content')
    @include('partials.breadcrumb')

    <h2>Sửa bài viết #{{ $article['id'] }}</h2>

    {{--
        method="post" + @method('PUT'): form HTML chỉ gửi POST thật sự,
        nhưng @method('PUT') chèn input ẩn _method=PUT để Laravel "giả lập"
        thành PUT -> khớp đúng route PUT /articles/{article} -> action update().
    --}}
    <form action="{{ route('articles.update', $article['id']) }}" method="post">
        @csrf
        @method('PUT')

        <x-input name="title" label="Tiêu đề" :value="$article['title']" />

        <label style="display:block;margin:8px 0 4px">Nội dung</label>
        <textarea name="body" rows="6"
                  style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">{{ old('body', $article['body']) }}</textarea>
        @error('body')
            <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
        @enderror

        <div style="margin-top:10px">
            <x-button type="submit" variant="primary">Cập nhật</x-button>
        </div>
    </form>
@endsection