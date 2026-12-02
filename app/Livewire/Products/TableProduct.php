<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Component;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;

class TableProduct extends Component
{
    use LivewireAlert;
    use WithPagination;
    
    public $search = '';  
    public $productTypeFilter = '';
    public $product;
    public $assignedProductIds;
    public $user;

    protected $listeners = [
        'confirmDelete',
        'cancelDelete',
    ];

    public function mount()
    {
        $this->user = auth()->user();
    }
    
    public function deleteProduct($id)
    {
        $this->alert('question', 'Are you sure you want to delete this product?', [
            'showConfirmButton' => true,
            'confirmButtonText' => 'YES',
            'onConfirmed' => 'confirmDelete',
            'showDenyButton' => true,
            'denyButtonText' => 'NO',
            'onDenied' => 'cancelDelete',
            'data' => [
                    'id' => $id
                ]
        ]);
    }

    public function confirmDelete($data)
    { 
        $id = $data['id'];

        $product = Product::findOrFail($id);

        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        $this->alert('success', 'Product deleted successfully!');

        $this->resetPage();
    }

    public function cancelDelete()
    {
        $this->alert('info', 'Product deletion canceled.');
    }

    public function render()
    {
        $query = Product::query();

        if ($this->user->role === 'affiliate') {
            $assignedProductIds = $this->user->products->pluck('id')->toArray();
            $query->whereIn('id', $assignedProductIds);
        }

        $productTypes = (clone $query)
            ->whereNotNull('product_type')
            ->distinct()
            ->orderBy('product_type')
            ->pluck('product_type');

        $productsQuery = clone $query;

        if ($this->productTypeFilter !== '') {
            $productsQuery->where('product_type', $this->productTypeFilter);
        }

        $products = $productsQuery
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('code', 'like', '%' . $this->search . '%');
            })
            ->orderBy('product_type')
            ->orderBy('stocks', 'asc')
            ->get();

        return view('livewire.products.table-product', [
            'products' => $products,
            'productTypes' => $productTypes,
        ]);
    }
}