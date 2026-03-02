<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['category', 'variants', 'images'])->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $product = new Product();
        return view('admin.products.form', compact('product', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'status' => 'nullable', // Bỏ boolean rule vì checkbox gửi giá trị 'on'
            'variants' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240', // Tăng lên 10MB cho chắc
        ];

        $messages = [
            'name.required' => 'Tên sản phẩm không được để trống.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'price.required' => 'Giá sản phẩm không được để trống.',
            'stock.required' => 'Số lượng tồn kho không được để trống.',
            'images.*.max' => 'Ảnh không được vượt quá 10MB.',
            'images.*.image' => 'File tải lên phải là hình ảnh.',
        ];

        $request->validate($rules, $messages);

        try {
            DB::beginTransaction();

            $product = Product::create([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'category_id' => $validated['category_id'],
                'price' => $validated['price'],
                'sale_price' => $validated['sale_price'],
                'description' => $validated['description'],
                'stock' => $validated['stock'],
                'status' => $request->has('status'),
            ]);

            // Handle variants
            if ($request->has('variants')) {
                foreach ($request->variants as $index => $v) {
                    $imagePath = null;
                    if ($request->hasFile("variants.$index.image")) {
                        $imagePath = $request->file("variants.$index.image")->store('products/variants', 'public');
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $v['sku'] ?? null,
                        'price' => $v['price'] ?? $product->price,
                        'sale_price' => $v['sale_price'] ?? null,
                        'stock' => $v['stock'] ?? 0,
                        'attributes' => !empty($v['attributes']) ? $v['attributes'] : null,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            // Handle general images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Lỗi hệ thống: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $product->load(['variants', 'images']);
        $categories = Category::all();
        return view('admin.products.form', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'status' => 'nullable',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480', // Để 20MB cho update
        ];

        $messages = [
            'name.required' => 'Tên sản phẩm không được để trống.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'price.required' => 'Giá sản phẩm không được để trống.',
            'stock.required' => 'Số lượng tồn kho không được để trống.',
            'images.*.max' => 'Ảnh không được vượt quá 20MB.',
        ];

        $request->validate($rules, $messages);

        try {
            DB::beginTransaction();

            $product->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'category_id' => $request->category_id,
                'price' => $request->price,
                'sale_price' => $request->sale_price,
                'description' => $request->description,
                'stock' => $request->stock,
                'status' => $request->has('status'),
            ]);

            // Handle variants
            if ($request->has('variants')) {
                // Delete old images for variants that are being removed or updated
                // For simplicity in this demo, we'll delete all and recreate, but keep track of image paths
                foreach ($product->variants as $oldVariant) {
                    if ($oldVariant->image_path && !collect($request->variants)->pluck('old_image')->contains($oldVariant->image_path)) {
                        Storage::disk('public')->delete($oldVariant->image_path);
                    }
                }
                
                $product->variants()->delete();
                foreach ($request->variants as $index => $v) {
                    $imagePath = $v['old_image'] ?? null;
                    if ($request->hasFile("variants.$index.image")) {
                        // Delete old one if exists
                        if ($imagePath) Storage::disk('public')->delete($imagePath);
                        $imagePath = $request->file("variants.$index.image")->store('products/variants', 'public');
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $v['sku'] ?? null,
                        'price' => $v['price'] ?? $product->price,
                        'sale_price' => $v['sale_price'] ?? null,
                        'stock' => $v['stock'] ?? 0,
                        'attributes' => !empty($v['attributes']) ? $v['attributes'] : null,
                        'image_path' => $imagePath,
                    ]);
                }
            } else {
                // If no variants in request, clear them all
                foreach ($product->variants as $oldVariant) {
                    if ($oldVariant->image_path) Storage::disk('public')->delete($oldVariant->image_path);
                }
                $product->variants()->delete();
            }

            // Handle removal of specific general images
            if ($request->has('remove_images') && is_array($request->remove_images)) {
                $imagesToDelete = ProductImage::whereIn('id', $request->remove_images)
                                             ->where('product_id', $product->id)
                                             ->get();
                foreach ($imagesToDelete as $img) {
                    if ($img->image_path) {
                        Storage::disk('public')->delete($img->image_path);
                    }
                    $img->delete();
                }
            }

            // Handle new general images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    if ($image->isValid()) {
                        $path = $image->store('products', 'public');
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_path' => $path,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Lỗi hệ thống: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        try {
            DB::beginTransaction();
            // Delete variant images
            foreach ($product->variants as $variant) {
                if ($variant->image_path) {
                    Storage::disk('public')->delete($variant->image_path);
                }
            }
            // Delete general images
            foreach ($product->images as $img) {
                Storage::disk('public')->delete($img->image_path);
            }
            $product->delete();
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Xóa sản phẩm thành công!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
