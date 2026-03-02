@extends('admin.layouts.admin')

@section('title', 'Chi tiết Đơn hàng #' . str_pad($order->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-12">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.orders.index') }}" class="p-2 bg-white rounded-full shadow-sm hover:bg-gray-50 text-gray-600 transition">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Chi tiết đơn hàng <span class="text-gray-400">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span></h1>
                <p class="text-sm text-gray-500 mt-1">Đặt lúc {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        <x-status-badge :label="$order->status_label" :color="$order->status_color" size="lg" />
    </div>

    <!-- Status Change & Actions Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-50 bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 flex items-center">
                        <i class="fa-solid fa-box mr-2 text-blue-500"></i> Sản phẩm trong đơn hàng
                    </h3>
                </div>
                <div class="p-0">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-200/30 text-gray-500 uppercase text-[10px] font-bold">
                            <tr>
                                <th class="px-6 py-3 text-left">Sản phẩm</th>
                                <th class="px-6 py-3 text-center">Số lượng</th>
                                <th class="px-6 py-3 text-right">Đơn giá</th>
                                <th class="px-6 py-3 text-right">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden border border-gray-200">
                                            @php
                                                $imgPath = $item->variant && $item->variant->image_path 
                                                    ? asset('storage/'.$item->variant->image_path) 
                                                    : ($item->product->primary_image);
                                            @endphp
                                            <img src="{{ $imgPath }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900 line-clamp-1">{{ $item->product->name }}</div>
                                            @if($item->variant && !empty($item->variant->attributes))
                                                <div class="text-[10px] text-gray-400 mt-0.5">
                                                    @foreach($item->variant->attributes as $key => $val)
                                                        <span class="bg-blue-50 text-blue-600 px-1 rounded">{{ $val }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center font-medium">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-right text-gray-500">{{ number_format($item->price, 0, ',', '.') }} ₫</td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} ₫</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50/80">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right font-medium text-gray-600">Tổng tiền hàng:</td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900">{{ number_format($order->total_amount + ($order->discount_amount ?? 0), 0, ',', '.') }} ₫</td>
                            </tr>
                            @if($order->discount_amount > 0)
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right font-medium text-gray-600">Giảm giá:</td>
                                <td class="px-6 py-4 text-right font-bold text-red-600 text-lg">-{{ number_format($order->discount_amount, 0, ',', '.') }} ₫</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-base font-bold text-gray-900 italic">Tổng thanh toán:</td>
                                <td class="px-6 py-4 text-right text-xl font-black text-blue-600 underline underline-offset-4">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Notes -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center italic">
                    <i class="fa-solid fa-comment-dots mr-2 text-yellow-500"></i> Ghi chú từ khách hàng
                </h3>
                <div class="p-4 bg-yellow-50/50 border-l-2 border-yellow-200 rounded text-gray-600 text-sm leading-relaxed">
                    {{ $order->note ? $order->note : 'Không có ghi chú nào.' }}
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <!-- Update Status Section -->
            <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-6 shadow-xl shadow-blue-100 text-white">
                <h3 class="font-black text-lg mb-6 flex items-center uppercase tracking-wider">
                    <i class="fa-solid fa-rotate mr-2"></i> Trạng thái đơn hàng
                </h3>
                
                <form id="statusUpdateForm" onsubmit="updateStatus(event)">
                    @csrf
                    @method('PATCH')
                    <div class="space-y-4">
                        <div class="group">
                            <label class="block text-[10px] font-bold text-blue-200 uppercase mb-2 ml-1">Cập nhật trạng thái mới</label>
                            <select name="status" id="orderStatusSelector" class="w-full bg-white/10 border-2 border-white/20 rounded-2xl px-4 py-3.5 text-white focus:bg-white/20 focus:outline-none transition-all cursor-pointer font-bold">
                                @php
                                    $statuses = [
                                        'pending' => 'Chờ xử lý',
                                        'confirmed' => 'Đã xác nhận',
                                        'shipping' => 'Đang giao hàng',
                                        'completed' => 'Hoàn thành',
                                        'cancelled' => 'Đã hủy',
                                        'returned' => 'Trả hàng',
                                    ];
                                @endphp
                                @foreach($statuses as $val => $label)
                                    <option value="{{ $val }}" {{ $order->order_status == $val ? 'selected' : '' }} class="bg-white text-gray-800">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <button type="submit" id="submitStatusBtn" 
                            class="w-full bg-white text-blue-700 py-4 rounded-2xl font-black hover:bg-blue-50 transition-all duration-300 shadow-lg active:scale-95 flex items-center justify-center gap-2 group">
                            <span>ÁP DỤNG TRẠNG THÁI</span>
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </form>

                <div class="mt-8 pt-8 border-t border-white/10 space-y-4">
                    <div class="flex items-center justify-between text-xs text-blue-200 uppercase font-bold tracking-widest">
                        <span>Lịch sử thanh toán</span>
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="flex justify-between items-center bg-white/5 p-4 rounded-2xl border border-white/10">
                        <span class="text-sm font-medium">Phương thức:</span>
                        <span class="font-bold uppercase">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-white/5 p-4 rounded-2xl border border-white/10">
                        <span class="text-sm font-medium">Thanh toán:</span>
                        @if($order->payment_status == 'paid')
                            <span class="px-2 py-0.5 bg-green-500 rounded text-xs font-bold uppercase">Đã trả</span>
                        @else
                            <span class="px-2 py-0.5 bg-red-500 rounded text-xs font-bold uppercase">Chưa trả</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-6 flex items-center italic">
                    <i class="fa-solid fa-user-tag mr-2 text-indigo-500"></i> Thông tin giao hàng
                </h3>
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user text-indigo-600"></i>
                        </div>
                        <div>
                            <div class="text-[10px] uppercase font-bold text-gray-400">Người nhận</div>
                            <div class="font-bold text-gray-800">{{ $order->address->receiver_name ?? ($order->user->name ?? 'N/A') }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-phone text-indigo-600"></i>
                        </div>
                        <div>
                            <div class="text-[10px] uppercase font-bold text-gray-400">Điện thoại</div>
                            <div class="font-bold text-gray-800">{{ $order->address->phone ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-location-dot text-indigo-600"></i>
                        </div>
                        <div>
                            <div class="text-[10px] uppercase font-bold text-gray-400">Địa chỉ</div>
                            <div class="text-sm font-medium text-gray-800 leading-relaxed">
                                @if($order->address)
                                    {{ $order->address->address }}, {{ $order->address->ward }}, {{ $order->address->district }}, {{ $order->address->city }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    async function updateStatus(e) {
        e.preventDefault();
        const btn = document.getElementById('submitStatusBtn');
        const status = document.getElementById('orderStatusSelector').value;
        const form = e.target;

        btn.disabled = true;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Đang xử lý...';

        try {
            const response = await HttpService.patch(`{{ route('admin.orders.updateStatus', $order->id) }}`, {
                status: status
            }, { 
                showToast: true 
            });
            
            // Re-render status badge on header if success and we were using a dynamic badge component
            // For now let's just use top-level script for speed.
            if (response.success) {
                // Success is handled by HttpService toast, but we can do extra logic here if needed.
                // Optionally reload or dynamic update
                setTimeout(() => window.location.reload(), 800);
            }
        } catch (error) {
            console.error(error);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    }
</script>
@endpush
@endsection
