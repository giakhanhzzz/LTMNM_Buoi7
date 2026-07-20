@extends('layouts.app')
@section('title','Danh sách bài viết')

@section('content')
    {{-- Bài tập 09: breadcrumb tự nhận diện route hiện tại --}}
    @include('partials.breadcrumb')

    <h2>Danh sách bài viết</h2>

    <table>
        <thead>
            <tr><th>ID</th><th>Tiêu đề</th><th>Hành động</th></tr>
        </thead>
        <tbody>
            @forelse($articles as $a)
                <tr>
                    <td>{{ $a['id'] }}</td>
                    <td>{{ $a['title'] }}</td>
                    <td>
                        {{-- Bài tập 09: dùng named route thay vì hardcode URL --}}
                        <a href="{{ route('articles.show', $a['id']) }}">Xem</a> |
                        <a href="{{ route('articles.edit', $a['id']) }}">Sửa</a> |

                        {{--
                            Bài tập 07: Form xoá an toàn bằng Confirm & Method Spoofing
                            ------------------------------------------------------------
                            - HTML <form> gốc chỉ hỗ trợ GET/POST, nên để "xoá" (DELETE)
                              phải giả lập bằng @method('DELETE') (method spoofing):
                              Laravel chèn 1 input ẩn _method=DELETE, middleware
                              MethodField sẽ đọc và coi request này như DELETE thật.
                            - @csrf bắt buộc phải có, nếu thiếu sẽ bị lỗi 419 (Page Expired).
                            - onclick="return confirm(...)" : nếu người dùng bấm "Huỷ"
                              trên hộp thoại xác nhận, confirm() trả về false -> form
                              KHÔNG được submit -> bài viết không bị xoá nhầm.
                        --}}
                        <form action="{{ route('articles.destroy', $a['id']) }}"
                              method="post" style="display:inline">
                            @csrf
                            @method('DELETE')
                            {{-- Bài tập 08: dùng <x-button variant="danger"> thay vì <button> thô --}}
                            <x-button type="submit" variant="danger"
                                      onclick="return confirm('Xoá bài viết #{{ $a['id'] }}?')">
                                Xoá
                            </x-button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Chưa có bài viết.</td></tr>
            @endforelse
        </tbody>
    </table>

    @push('scripts')
    <script>
        // demo stack scripts
        console.log('Articles index loaded');
    </script>
    @endpush
@endsection