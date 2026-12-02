<?php

namespace App\Livewire\Products;

use Jantinnerezo\LivewireAlert\LivewireAlert;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddProduct extends Component
{

    use WithFileUploads;
    use LivewireAlert;

    public $name;
    public $code;
    public $image;
    public $stocks;
    public $category;
    public $product_type;
    public $isAddingProductType = false;
    public $newProductType = '';
    public $price = 0;

    protected $rules = [
        'name' => 'required|string|max:255',
        'code' => 'required|string|max:255|unique:products,code',
        'image' => 'required|image|max:1024',
        'stocks' => 'required|integer|min:0',
        'category' => 'required',
        'product_type' => 'required|string|max:255',
    ];

    public function addProduct()
    {
        $rules = $this->rules;

        if ($this->isAddingProductType) {
            unset($rules['product_type']);
            $rules['newProductType'] = 'required|string|max:255';
        }

        $this->validate($rules);

        $productType = $this->isAddingProductType
            ? trim($this->newProductType)
            : $this->product_type;

        $imagePath = $this->image->store('products', 'public');

        Product::create([
            'name' => $this->name,
            'code' => $this->code,
            'image' => $imagePath,
            'stocks' => $this->stocks,
            'price' => $this->price,
            'category' => $this->category,
            'product_type' => $productType,
        ]);

        $this->reset();

        $this->alert('success', 'New Product Added Successfully', [
            'position' => 'top-right',
            'timer' => 3000,
        ]);
        
        return redirect()->route('table.product');
    }

    public function render()
    {
        return view('livewire.products.add-product', [
            'productTypes' => Product::query()
                ->whereNotNull('product_type')
                ->distinct()
                ->orderBy('product_type')
                ->pluck('product_type'),
        ]);
    }
}
