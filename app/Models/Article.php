<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Override phương thức tìm kiếm của Laravel
    public function resolveRouteBinding($value, $field = null)
    {
        // Giả lập dữ liệu tìm được dựa trên ID ($value)
        return (object) [
            'id' => $value,
            'title' => 'Bài viết giả lập số ' . $value,
            'body' => 'Nội dung bài viết số ' . $value . ' được mock.'
        ];
    }
}