@extends('admin.layouts.admin')

@section('title', 'Quản lý Đơn hàng')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Danh sách Đơn hàng</h1>
    </div>

    @php
        $columns = [
            ['label' => '#', 'key' => '__index', 'class' => 'w-12'],
            ['label' => 'Mã đơn', 'key' => 'id', 'render' => function($val) {
                return '<span class="font-mono font-bold text-gray-600">#' . str_pad($val, 6, '0', STR_PAD_LEFT) . '</span>';
            }],
            ['label' => 'Khách hàng', 'key' => 'user', 'render' => function($user) {
                return $user ? '<div class="text-sm">
                    <div class="font-medium text-gray-900">'.$user->name.'</div>
                    <div class="text-gray-500">'.$user->email.'</div>
                </div>' : '<span class="text-gray-400">Khách vãng lai</span>';
            }],
            ['label' => 'Tổng tiền', 'key' => 'total_amount', 'render' => function($val) {
                return '<span class="font-bold text-gray-900">' . number_format($val, 0, ',', '.') . ' ₫</span>';
            }],
            ['label' => 'Ngày đặt', 'key' => 'created_at', 'render' => function($val) {
                return $val->format('d/m/Y H:i');
            }],
            ['label' => 'Trạng thái', 'key' => 'order_status', 'render' => function($val, $row) {
                // Chúng ta có thể lấy label và color từ model dự trên data-row-data nếu cần, 
                // nhưng ở đây render Closure nhận $row là model object nếú dùng Collection.
                // Tuy nhiên common-table truyền $value (là $row->{$key}).
                // Để lấy cả $row, ta cần chỉnh common-table hoặc dùng mẹo.
                // Ở đây tôi sẽ load tạm label từ App\Models\Order
                $statusLabel = match($val) {
                    'pending' => 'Chờ xử lý',
                    'confirmed' => 'Đã xác nhận',
                    'shipping' => 'Đang giao hàng',
                    'completed' => 'Hoàn thành',
                    'cancelled' => 'Đã hủy',
                    'returned' => 'Trả hàng',
                    default => $val
                };
                $statusColor = match($val) {
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'confirmed' => 'bg-blue-100 text-blue-800',
                    'shipping' => 'bg-purple-100 text-purple-800',
                    'completed' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                    'returned' => 'bg-gray-100 text-gray-800',
                    default => 'bg-gray-100 text-gray-800'
                };
                return '<span class="px-2.5 py-0.5 rounded-full text-xs font-medium '.$statusColor.'">'.$statusLabel.'</span>';
            }],
        ];

        $actions = [
            [
                'label' => 'Chi tiết',
                'icon' => 'fa-eye',
                'url' => 'admin.orders.show',
                'class' => 'text-blue-600 hover:text-blue-800',
            ],
        ];
    @endphp

    <x-common-table 
        :columns="$columns" 
        :rows="$orders" 
        :showPagination="true" 
        :actions="$actions" 
        searchPlaceholder="Tìm kiếm đơn hàng..."
    />
</div>
@endsection
