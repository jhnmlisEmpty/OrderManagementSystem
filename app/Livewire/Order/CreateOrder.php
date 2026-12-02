<?php

namespace App\Livewire\Order;

use App\Models\User;
use App\Models\Product;
use Livewire\Component;
use App\Helpers\CartManagement;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class CreateOrder extends Component
{
    use LivewireAlert;

    public $search = '';
    public $productTypeFilter = '';
    
    public $cartCount;

    public function boot()
    {
        $this->cartCount = count(CartManagement::getCartItemsFromSession());
        
    }


    public function addToCart($id)
    {
        $total_count = CartManagement::addItemToCart($id);

        $this->alert('success', 'Added to Cart Successfully!', [
            'position' => 'top-right',
            'timer' => 1000,
            'toast' => true,
        ]);

        $this->cartCount = $total_count;
    }

    public function render()
    {
        $user = Auth::user();

        $query = $user->role === 'affiliate'
            ? $user->products()
            : Product::query();

        $productTypes = (clone $query)
            ->whereNotNull('product_type')
            ->distinct()
            ->orderBy('product_type')
            ->pluck('product_type');

        if ($this->productTypeFilter !== '') {
            $query->where('product_type', $this->productTypeFilter);
        }

        $products = $query
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('code', 'like', '%' . $this->search . '%');
            })
            ->orderBy('product_type')
            ->orderBy('stocks', 'desc')
            ->get();

        return view('livewire.order.create-order', [
            'products' => $products,
            'productTypes' => $productTypes,
        ]);
    }
}
