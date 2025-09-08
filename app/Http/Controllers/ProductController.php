<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Support\Facades\DB;



class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    
    
    public function index(Request $request)
    {
        $allowedSorts = ['id', 'name', 'price', 'stock', 'created_at'];
        $sort = $request->get('sort', 'created_at');
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        $dir = strtolower($request->get('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = Product::query();

        if ($term = trim((string) $request->get('q', ''))) {
            $termWildcard = '%' . $term . '%';
            $query->where(function ($q) use ($termWildcard) {
                $q->whereRaw('name ILIKE ?', [$termWildcard])
                ->orWhereRaw('description ILIKE ?', [$termWildcard]);
            });
        }

        $min = $request->filled('min_price') ? filter_var($request->get('min_price'), FILTER_VALIDATE_FLOAT) : null;
        $max = $request->filled('max_price') ? filter_var($request->get('max_price'), FILTER_VALIDATE_FLOAT) : null;

        if (is_numeric($min)) {
            $query->where('price', '>=', $min);
        }
        if (is_numeric($max)) {
            $query->where('price', '<=', $max);
        }
        if (is_numeric($min) && is_numeric($max) && $min > $max) {
            $query->whereBetween('price', [$max, $min]);
        }

        if ($request->has('active') && $request->get('active') !== '') {
            $activeVal = $request->get('active');
            if ($activeVal === '1' || $activeVal === '0') {
                $query->where('is_active', $activeVal === '1' ? 1 : 0);
            }
        }

        $products = $query->orderBy($sort, $dir)
                        ->paginate(10)
                        ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'q' => $request->get('q', ''),
            'min_price' => $request->get('min_price', ''),
            'max_price' => $request->get('max_price', ''),
            'active' => $request->get('active', ''),
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }


    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created product in storage.
     */
    
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if (class_exists(Image::class)) {
                $img = Image::make($file->getRealPath())
                    ->fit(1200, 1200, function ($constraint) {
                        $constraint->upsize();
                    });

                $filename = 'products/' . uniqid() . '.' . $file->getClientOriginalExtension();
                Storage::disk('public')->put($filename, (string) $img->encode());
                $data['image'] = $filename;
            } else {
                $data['image'] = $file->store('products', 'public');
            }
        }

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . Str::random(6);
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified product in storage.
     */
    
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            if (class_exists(Image::class)) {
                $img = Image::make($file->getRealPath())
                    ->fit(1200, 1200, function ($constraint) {
                        $constraint->upsize();
                    });

                $filename = 'products/' . uniqid() . '.' . $file->getClientOriginalExtension();
                Storage::disk('public')->put($filename, (string) $img->encode());
                $data['image'] = $filename;
            } else {
                $data['image'] = $file->store('products', 'public');
            }

            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
        }

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . Str::random(6);
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }


    /**
     * Remove the specified product from storage.
     */
    
    public function destroy(Product $product)
    {
       

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
    public function trashed(Request $request)
    {
        $query = Product::onlyTrashed()->orderBy('deleted_at', 'desc');

        if ($term = trim((string) $request->get('q', ''))) {
            $termWildcard = '%' . $term . '%';
            $query->where(function ($q) use ($termWildcard) {
                $q->whereRaw('name ILIKE ?', [$termWildcard])
                ->orWhereRaw('description ILIKE ?', [$termWildcard]);
            });
        }

        $products = $query->paginate(10)->withQueryString();

        return view('products.trashed', [
            'products' => $products,
            'q' => $request->get('q', ''),
        ]);
    }

    public function restore($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->route('products.trashed')
            ->with('success', 'Product restored successfully.');
    }

    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->forceDelete();

        return redirect()->route('products.trashed')
            ->with('success', 'Product permanently deleted.');
    }

    
    public function bulkAction(Request $request)
    {
        $action = $request->input('action');
        $ids = $request->input('ids', []);

        if (!is_array($ids) || empty($ids)) {
            return back()->with('error', 'No items selected for bulk action.');
        }

        DB::beginTransaction();
        try {
            if ($action === 'delete') {
                Product::whereIn('id', $ids)->delete();
                DB::commit();
                return back()->with('success', count($ids) . ' product(s) moved to trash.');
            }

            if ($action === 'restore') {
                Product::onlyTrashed()->whereIn('id', $ids)->restore();
                DB::commit();
                return back()->with('success', count($ids) . ' product(s) restored.');
            }

            if ($action === 'force-delete') {
                $items = Product::onlyTrashed()->whereIn('id', $ids)->get();

                foreach ($items as $item) {
                    if ($item->image && Storage::disk('public')->exists($item->image)) {
                        Storage::disk('public')->delete($item->image);
                    }
                    $item->forceDelete();
                }

                DB::commit();
                return back()->with('success', count($ids) . ' product(s) permanently deleted.');
            }

            DB::rollBack();
            return back()->with('error', 'Invalid bulk action selected.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Bulk action failed: ' . $e->getMessage());
        }
    }
}
