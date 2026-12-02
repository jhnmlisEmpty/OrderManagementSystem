<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithFileUploads;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class UpdateProduct extends Component
{

    use WithFileUploads;
    use LivewireAlert;

    public $productId;
    public $name;
    public $code;
    public $image;
    public $newImage;
    public $stocks;
    public $category;
    public $product_type;
    public $isAddingProductType = false;
    public $newProductType = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'code' => 'required|string|max:255|unique:products,code,{id}', // Placeholder for dynamic validation
        'newImage' => 'nullable|image|max:1024',
        'stocks' => 'required|integer|min:0',
        'category' => 'required',
        'product_type' => 'required|string|max:255',
    ];

    protected $listeners = [
        'confirmUpdate',
        'cancelUpdate'
    ];

    public function mount($id)
    {
        $product = Product::findOrFail($id);

        $this->productId = $product->id;
        $this->name = $product->name;
        $this->code = $product->code;
        $this->image = $product->image;
        $this->stocks = $product->stocks;
        $this->category = $product->category;
        $this->product_type = $product->product_type;
    }

    public function updateProduct()
    {
        $this->alert('question', 'Are you sure you want to update this product?', [
            'showConfirmButton' => true,
            'confirmButtonText' => 'YES',
            'onConfirmed' => 'confirmUpdate',
            'showDenyButton' => true,
            'denyButtonText' => 'NO',
            'onDenied' => 'cancelUpdate',
            'timer' => 5000,
        ]);
       
    }

    public function confirmUpdate()
    {
        $rules = [
            'code' => 'required|string|max:255|unique:products,code,' . $this->productId,
        ];

        if ($this->isAddingProductType) {
            $rules['newProductType'] = 'required|string|max:255';
        } else {
            $rules['product_type'] = 'required|string|max:255';
        }

        $this->validate($rules);

        $productType = $this->isAddingProductType
            ? trim($this->newProductType)
            : $this->product_type;

        $product = Product::find($this->productId);

        if ($this->newImage) {
            $imagePath = $this->newImage->store('products', 'public');
            $product->image = $imagePath;
        }

        $product->update([
            'name' => $this->name,
            'code' => $this->code,
            'stocks' => $this->stocks,
            'image' => $product->image,
            'category' => $this->category,
            'product_type' => $productType,
        ]);

        $this->alert('success', 'New Product Added Successfully', [
            'position' => 'top-right',
            'timer' => 5000,
        ]);

        return redirect()->route('table.product');
    }

    public function cancelUpdate()
    {
        $this->alert('info', 'Product update canceled.');
    }

    public function render()
    {
        return view('livewire.products.update-product', [
            'productTypes' => Product::query()
                ->whereNotNull('product_type')
                ->distinct()
                ->orderBy('product_type')
                ->pluck('product_type'),
        ]);
    }
}
