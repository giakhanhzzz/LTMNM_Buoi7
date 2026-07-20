{{--
    Partial - Breadcrumb tự động theo route hiện tại (Bài tập 09)
    ---------------------------------------------------------------------
    Route::currentRouteName(): lấy TÊN (named route) của route đang được
    xử lý ở request hiện tại, ví dụ 'articles.index', 'articles.create'...
    (đây chính là những cái tên đã ->name('...') khai báo trong web.php
    hoặc do Route::resource() tự sinh ra).

    $map: bảng "dịch" từ route name -> tên hiển thị tiếng Việt cho người dùng.

    Luồng hoạt động:
      1. Include file này ở đầu mỗi view (index/create/edit...) bằng
         @include('partials.breadcrumb')
      2. File tự đọc route hiện tại, không cần truyền biến gì từ controller.
      3. Nếu đang ở trang danh sách (articles.index) thì chỉ hiện "Articles",
         các trang khác sẽ hiện thêm " » Tên trang".
--}}
@php
    $routeName = Route::currentRouteName();

    $map = [
        'articles.index'  => 'Danh sách bài viết',
        'articles.create' => 'Tạo bài viết',
        'articles.edit'   => 'Sửa bài viết',
        'articles.show'   => 'Chi tiết bài viết',
    ];

    $current = $map[$routeName] ?? $routeName;
@endphp

<nav style="font-size:13px;color:#6b7280;margin-bottom:12px">
    <a href="{{ route('articles.index') }}" style="color:#2563EB;text-decoration:none">Articles</a>
    @if($routeName !== 'articles.index')
        &nbsp;&raquo;&nbsp;<span>{{ $current }}</span>
    @endif
</nav>