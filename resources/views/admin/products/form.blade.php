@extends('admin.layouts.admin')

@section('title', ($product->id ? 'Chỉnh sửa' : 'Thêm') . ' Sản phẩm')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-20">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.products.index') }}" class="p-2 bg-white rounded-full shadow-sm hover:bg-gray-50 text-gray-600 transition">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">{{ $product->id ? 'Chỉnh sửa Sản phẩm' : 'Thêm Sản phẩm mới' }}</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-red-800">Có lỗi xảy ra:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form 
        id="productForm"
        action="{{ $product->id ? route('admin.products.update', $product->id) : route('admin.products.store') }}" 
        method="POST" 
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @if($product->id) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column: Main Info -->
            <div class="md:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fa-solid fa-circle-info mr-2 text-blue-500"></i> Thông tin cơ bản
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-blue-400 focus:border-transparent outline-none transition"
                                placeholder="VD: Laptop Dell XPS 13">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả sản phẩm</label>
                            <div class="prose max-w-none">
                                <textarea name="description" id="editor" rows="4"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-blue-400 focus:border-transparent outline-none transition"
                                    placeholder="Nhập chi tiết về sản phẩm...">{{ old('description', $product->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Inventory -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fa-solid fa-tag mr-2 text-green-500"></i> Giá & Kho hàng (Mặc định)
                    </h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Giá bán lẻ (₫) <span class="text-red-500">*</span></label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0"
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Giá khuyến mãi (₫)</label>
                            <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" min="0"
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-blue-400 outline-none"
                                placeholder="Bỏ trống nêú không giảm giá">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng tồn kho (Tổng)</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required min="0"
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>
                    </div>
                </div>

                <!-- Variants Section -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                                <i class="fa-solid fa-layer-group mr-2 text-purple-500"></i> Biến thể sản phẩm
                            </h2>
                            <p class="text-xs text-gray-400 mt-1">Các phiên bản khác nhau của sản phẩm (màu sắc, kích thước...)</p>
                        </div>
                        <button type="button" onclick="addVariant()" class="inline-flex items-center px-3 py-1.5 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 transition text-sm font-bold">
                            <i class="fa-solid fa-plus mr-1.5"></i> Thêm biến thể
                        </button>
                    </div>
                    
                    <div id="variantsContainer" class="space-y-6">
                        @if($product->variants && $product->variants->count() > 0)
                            @foreach($product->variants as $index => $variant)
                                <div class="variant-item group bg-gray-50/50 rounded-2xl p-5 border border-gray-200 hover:border-purple-200 hover:bg-white transition-all duration-300 relative">
                                    <button type="button" onclick="removeVariant(this)" class="absolute -top-2 -right-2 bg-white text-red-500 w-8 h-8 rounded-full shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:bg-red-50 hover:scale-110 z-10">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                    
                                    <div class="flex flex-col md:flex-row gap-6">
                                        <!-- Variant Image -->
                                        <div class="w-full md:w-24 shrink-0">
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Ảnh</label>
                                            <div class="relative aspect-square rounded-xl overflow-hidden border-2 border-dashed border-gray-200 bg-white group/img hover:border-purple-300 transition-colors">
                                                <img src="{{ $variant->image_path ? asset('storage/'.$variant->image_path) : 'https://placehold.co/100x100?text=+' }}" class="variant-preview-img w-full h-full object-cover">
                                                <input type="file" name="variants[{{ $index }}][image]" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewVariantImage(this)">
                                                <input type="hidden" name="variants[{{ $index }}][old_image]" value="{{ $variant->image_path }}">
                                                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover/img:opacity-100 transition flex items-center justify-center pointer-events-none">
                                                    <i class="fa-solid fa-camera text-white"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Variant Details -->
                                        <div class="flex-1 grid grid-cols-2 md:grid-cols-4 gap-4">
                                            <div class="col-span-2 md:col-span-1">
                                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Tên biến thể</label>
                                                <input type="text" name="variants[{{ $index }}][attributes][name]" value="{{ $variant->attributes['name'] ?? '' }}" placeholder="VD: Đỏ, 128GB..." class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-400 outline-none transition">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">SKU</label>
                                                <input type="text" name="variants[{{ $index }}][sku]" value="{{ $variant->sku }}" placeholder="Mã SKU" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-400 outline-none transition">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Giá (₫)</label>
                                                <input type="number" name="variants[{{ $index }}][price]" value="{{ $variant->price }}" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-400 outline-none transition">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Kho</label>
                                                <input type="number" name="variants[{{ $index }}][stock]" value="{{ $variant->stock }}" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-400 outline-none transition">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div id="noVariantsMsg" class="flex flex-col items-center justify-center py-10 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                                <i class="fa-solid fa-layer-group text-3xl text-gray-300 mb-3"></i>
                                <p class="text-gray-400 italic text-sm">Chưa có biến thể cho sản phẩm này.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar info -->
            <div class="space-y-6">
                <!-- Status & Category -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Tùy chọn</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục <span class="text-red-500">*</span></label>
                            <select name="category_id" required class="w-full px-4 py-2 rounded-lg border border-gray-200 outline-none">
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Trạng thái bật</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="status" class="sr-only peer" {{ old('status', $product->status ?? true) ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Images Gallery -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fa-solid fa-images mr-2 text-yellow-500"></i> Hình ảnh
                    </h2>
                    <div class="space-y-4">
                        <div id="imagePreviewContainer" class="grid grid-cols-2 gap-3">
                            {{-- Existing Images --}}
                            @if($product->images && $product->images->count() > 0)
                                @foreach($product->images as $img)
                                    <div class="relative group aspect-square border rounded-lg overflow-hidden bg-gray-50" data-image-id="{{ $img->id }}">
                                        <img src="{{ asset('storage/'.$img->image_path) }}" class="w-full h-full object-cover">
                                        <button type="button" onclick="removeExistingImage({{ $img->id }}, this)" 
                                            class="absolute top-1 right-1 bg-red-500 text-white w-7 h-7 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:bg-red-600 shadow-md z-10">
                                            <i class="fa-solid fa-trash-can text-[10px]"></i>
                                        </button>
                                        <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="hidden">
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <div class="relative group">
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 hover:border-blue-400 transition-all">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 group-hover:text-blue-500 mb-2"></i>
                                    <p class="text-sm text-gray-500">Click để chọn ảnh</p>
                                    <p class="text-xs text-gray-400 mt-1">Nhiều file được phép</p>
                                </div>
                                <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden" onchange="previewImages(this)">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Submit bar -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-4 z-40 md:pl-64">
            <div class="max-w-4xl mx-auto flex justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">Hủy</a>
                <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg shadow-blue-200 transition font-bold">
                    {{ $product->id ? 'Cập nhật Sản phẩm' : 'Lưu sản phẩm' }}
                </button>
            </div>
        </div>
    </form>
</div>

@push('styles')
<style>
    .ck-editor__editable {
        min-height: 250px;
        max-height: 500px;
    }
    .ck.ck-editor {
        width: 100% !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    // Initialize CKEditor
    let mainEditor;
    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo'],
        })
        .then(editor => {
            mainEditor = editor;
        })
        .catch(error => {
            console.error(error);
        });

    // Ensure editor data is synced on form submit
    document.getElementById('productForm').addEventListener('submit', function() {
        if (mainEditor) {
            document.querySelector('#editor').value = mainEditor.getData();
        }
    });

    let variantIndex = {{ $product->variants ? $product->variants->count() : 0 }};

    function addVariant() {
        const container = document.getElementById('variantsContainer');
        const noMsg = document.getElementById('noVariantsMsg');
        if (noMsg) noMsg.remove();

        const html = `
            <div class="variant-item group bg-gray-50/50 rounded-2xl p-5 border border-gray-200 hover:border-purple-200 hover:bg-white transition-all duration-300 relative">
                <button type="button" onclick="removeVariant(this)" class="absolute -top-2 -right-2 bg-white text-red-500 w-8 h-8 rounded-full shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:bg-red-50 hover:scale-110 z-10">
                    <i class="fa-solid fa-trash-can text-sm"></i>
                </button>
                
                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Variant Image -->
                    <div class="w-full md:w-24 shrink-0">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Ảnh</label>
                        <div class="relative aspect-square rounded-xl overflow-hidden border-2 border-dashed border-gray-200 bg-white group/img hover:border-purple-300 transition-colors">
                            <img src="https://placehold.co/100x100?text=+" class="variant-preview-img w-full h-full object-cover">
                            <input type="file" name="variants[${variantIndex}][image]" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewVariantImage(this)">
                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover/img:opacity-100 transition flex items-center justify-center pointer-events-none">
                                <i class="fa-solid fa-camera text-white"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Variant Details -->
                    <div class="flex-1 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Tên biến thể</label>
                            <input type="text" name="variants[${variantIndex}][attributes][name]" placeholder="VD: Đỏ, 128GB..." class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-400 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">SKU</label>
                            <input type="text" name="variants[${variantIndex}][sku]" placeholder="Mã SKU" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-400 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Giá (₫)</label>
                            <input type="number" name="variants[${variantIndex}][price]" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-400 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Kho</label>
                            <input type="number" name="variants[${variantIndex}][stock]" value="0" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-400 outline-none transition">
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        variantIndex++;
    }

    function removeVariant(btn) {
        btn.closest('.variant-item').remove();
        if (document.querySelectorAll('.variant-item').length === 0) {
            const container = document.getElementById('variantsContainer');
            container.innerHTML = `
                <div id="noVariantsMsg" class="flex flex-col items-center justify-center py-10 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                    <i class="fa-solid fa-layer-group text-3xl text-gray-300 mb-3"></i>
                    <p class="text-gray-400 italic text-sm">Chưa có biến thể cho sản phẩm này.</p>
                </div>
            `;
        }
    }

    function previewVariantImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            const previewImg = input.closest('.relative').querySelector('.variant-preview-img');
            reader.onload = function(e) {
                previewImg.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Image Preview & Management
    function previewImages(input) {
        const container = document.getElementById('imagePreviewContainer');
        if (input.files) {
            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative group aspect-square border rounded-lg overflow-hidden bg-gray-50 new-preview';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-full object-cover">
                        <button type="button" onclick="removeNewPreview(this)" 
                            class="absolute top-1 right-1 bg-red-500 text-white w-7 h-7 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:bg-red-600 shadow-md z-10">
                            <i class="fa-solid fa-trash-can text-[10px]"></i>
                        </button>
                    `;
                    container.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }
    }

    function removeNewPreview(btn) {
        btn.closest('.new-preview').remove();
    }

    function removeExistingImage(id, btn) {
        const item = btn.closest('[data-image-id]');
        const checkbox = item.querySelector('input[type="checkbox"]');
        checkbox.checked = true;
        item.style.display = 'none';
    }
</script>
@endpush
@endsection
