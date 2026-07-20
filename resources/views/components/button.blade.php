{{--
    Component <x-button> (anonymous component - không có class PHP riêng,
    chỉ cần đặt đúng tên file trong resources/views/components/)
    ---------------------------------------------------------------------
    Bài tập 08 - Nâng cấp UI: tạo nút bấm dùng chung, có 2 biến thể:
        - primary (mặc định, màu xanh)  -> dùng cho hành động chính: Lưu, Cập nhật
        - danger  (màu đỏ)              -> dùng cho hành động nguy hiểm: Xoá

    @props(['variant' => 'primary']) : khai báo prop "variant", mặc định 'primary'.

    $attributes->merge([...]) : GIỮ LẠI toàn bộ thuộc tính HTML mà nơi gọi
    component truyền vào (type="submit", onclick="...", v.v.) và CHỈ bổ
    sung thêm 'type' và 'style' mặc định nếu nơi gọi CHƯA truyền.
    => Nhờ vậy <x-button type="submit" onclick="return confirm(...)">
       vẫn hoạt động bình thường như thẻ <button> gốc.
--}}
@props(['variant' => 'primary'])

@php
    $baseStyle = 'padding:6px 14px;border:none;border-radius:6px;cursor:pointer;color:#fff;font-size:14px;';
    $colorStyle = $variant === 'danger' ? 'background:#DC2626;' : 'background:#2563EB;';
@endphp

<button {{ $attributes->merge(['type' => 'button', 'style' => $baseStyle . $colorStyle]) }}>
    {{ $slot }}
</button>