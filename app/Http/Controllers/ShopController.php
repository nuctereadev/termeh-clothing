<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Story;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        return view('home', [
            'stories' => Story::active()->get(),
            'categories' => Category::active()->get(),
            'amazing' => Product::active()->where('is_amazing', true)->take(4)->get(),
            'fresh' => Product::active()->where('is_new', true)->take(6)->get(),
            'women' => Product::active()->where('audience', 'women')->take(12)->get(),
            'kids' => Product::active()->where('audience', 'kids')->take(6)->get(),
            'banners' => Banner::active()->get()->groupBy('section'),
        ]);
    }

    public function category(Request $request, Category $category)
    {
        return view('pages.listing', [
            'title' => $category->name,
            'subtitle' => $category->items_count.' مدل',
            'products' => $this->sorted(Product::active()->where('category_id', $category->id), $request)->get(),
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'دسته‌بندی‌ها', 'url' => route('home').'#categories'], ['label' => $category->name]],
        ]);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q'));

        $products = Product::active()
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', '%'.$query.'%')
                        ->orWhere('group_label', 'like', '%'.$query.'%')
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', '%'.$query.'%'));
                });
            });

        $products = $this->sorted($products, $request)->get();

        return view('pages.listing', [
            'title' => $query === '' ? 'همه‌ی محصولات' : 'جست‌وجو برای «'.$query.'»',
            'subtitle' => fa_num($products->count()).' مدل',
            'products' => $products,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'جست‌وجو']],
        ]);
    }

    private function sorted($query, Request $request)
    {
        return match ((string) $request->query('sort')) {
            'cheap' => $query->orderBy('price'),
            'expensive' => $query->orderByDesc('price'),
            'new' => $query->orderByDesc('id'),
            'popular' => $query->orderByDesc('votes'),
            default => $query,
        };
    }

    public function product(Product $product)
    {
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where('audience', $product->audience)
            ->take(4)
            ->get();

        return view('pages.product', [
            'product' => $product,
            'related' => $related,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => $product->category?->name ?? 'محصولات', 'url' => $product->category ? route('category', $product->category) : route('home')], ['label' => $product->name]],
        ]);
    }
}
