<?php

// Thông báo kiểm tra dữ liệu bằng tiếng Việt (các quy tắc dùng trong dự án)
return [
    'after_or_equal' => ':Attribute phải là ngày sau hoặc bằng :date.',
    'array' => ':Attribute phải là một danh sách.',
    'before' => ':Attribute phải là ngày trước :date.',
    'date' => ':Attribute không phải là ngày hợp lệ.',
    'distinct' => ':Attribute bị trùng lặp.',
    'email' => ':Attribute phải là địa chỉ email hợp lệ.',
    'exists' => ':Attribute đã chọn không hợp lệ.',
    'integer' => ':Attribute phải là số nguyên.',
    'max' => [
        'numeric' => ':Attribute không được lớn hơn :max.',
        'string' => ':Attribute không được dài quá :max ký tự.',
        'array' => ':Attribute không được có quá :max phần tử.',
    ],
    'min' => [
        'numeric' => ':Attribute phải tối thiểu là :min.',
        'string' => ':Attribute phải có ít nhất :min ký tự.',
        'array' => ':Attribute phải có ít nhất :min phần tử.',
    ],
    'numeric' => ':Attribute phải là số.',
    'required' => 'Vui lòng nhập :attribute.',
    'string' => ':Attribute phải là chuỗi ký tự.',
    'unique' => ':Attribute đã tồn tại.',

    'attributes' => [
        'email' => 'email',
        'borrow_date' => 'ngày mượn',
        'today' => 'hôm nay',
    ],
];
