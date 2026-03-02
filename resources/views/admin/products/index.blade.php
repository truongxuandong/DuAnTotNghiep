@extends('admin.layouts.admin')

@section('title', 'Quản lý Sản phẩm')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Danh sách Sản phẩm</h1>
        <a 
            href="{{ route('admin.products.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"
        >
            <i class="fa-solid fa-plus mr-2"></i>
            Thêm sản phẩm mới
        </a>
    </div>

    @php
        $columns = [
            ['label' => '#', 'key' => '__index', 'class' => 'w-12'],
            ['label' => 'Hình ảnh', 'key' => 'primary_image', 'render' => function($val) {
                return '<img src="'.$val.'" class="w-12 h-12 object-cover rounded shadow-sm" onerror="this.src=\'https://placehold.co/150\'">';
            }],
            ['label' => 'Tên sản phẩm', 'key' => 'name', 'td_class' => 'font-medium text-gray-900'],
            ['label' => 'Danh mục', 'key' => 'category', 'render' => function($cat) {
                return $cat ? '<span class="px-2 py-1 bg-gray-100 rounded text-xs">'.$cat->name.'</span>' : 'N/A';
            }],
            ['label' => 'Giá gốc', 'key' => 'price', 'render' => function($val) {
                return number_format($val, 0, ',', '.') . ' ₫';
            }],
            ['label' => 'Khuyến mãi', 'key' => 'sale_price', 'render' => function($val) {
                return $val ? '<span class="text-red-600 font-bold">'.number_format($val, 0, ',', '.') . ' ₫</span>' : '<span class="text-gray-400">-</span>';
            }],
            ['label' => 'Kho', 'key' => 'stock', 'render' => function($val) {
                $class = $val <= 5 ? 'text-red-600 font-bold' : '';
                return '<span class="'.$class.'">'.$val.'</span>';
            }],
            ['label' => 'Trạng thái', 'key' => 'status', 'type' => 'status-boolean'],
        ];

        $actions = [
            [
                'label' => 'Edit',
                'icon' => 'fa-pen-to-square',
                'url' => 'admin.products.edit',
                'class' => 'text-blue-600 hover:text-blue-800',
            ],
            [
                'label' => 'Delete',
                'icon' => 'fa-trash-can',
                'onclick' => 'confirmDelete({id})',
                'class' => 'text-red-600 hover:text-red-800',
            ],
        ];
    @endphp

    <x-common-table 
        :columns="$columns" 
        :rows="$products" 
        :showPagination="true" 
        :actions="$actions" 
        searchPlaceholder="Tìm kiếm sản phẩm..."
    />
</div>

{{-- Delete Confirmation Modal --}}
<div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-[#2e2e2e73] bg-opacity-75 transition-opacity"></div>
        <div class="relative bg-white rounded-lg max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Xác nhận xóa</h3>
            <p class="text-gray-500 mb-6">Bạn có chắc chắn muốn xóa sản phẩm này? Hành động này không thể hoàn tác.</p>
            <div class="flex justify-end gap-3">
                <button onclick="closeDeleteModal()" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Hủy</button>
                <button id="confirmDeleteBtn" class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700">Xóa sản phẩm</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let productToDelete = null;

    function confirmDelete(id) {
        productToDelete = id;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        productToDelete = null;
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        if (!productToDelete) return;

        const btn = this;
        btn.disabled = true;
        btn.textContent = 'Đang xóa...';

        try {
            const response = await HttpService.delete(`{{ url('admin/products') }}/${productToDelete}`, { reload: true });
        } catch (error) {
            btn.disabled = false;
            btn.textContent = 'Xóa sản phẩm';
        }
    });
</script>
@endpush
@endsection
