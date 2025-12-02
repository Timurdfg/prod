<?php

namespace App\Livewire\Product;


use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;


class ListProduct extends Component
{
    use WithPagination;


    public int $limit = 10;

    public array $list_paginate = [10,15,25,50];

    public string $search = '';

    public string $orderByField = 'ID';

    public string $orderByDirection = 'desc';

    public array $fields = ['ID',
                            'Name',
                            'Description',
                            'Image',
                            'Category_id',
                            'Country_id',
                            'Price',
                            'Count'];

    public $file;

    public function changeField($field)
    {
        if($this->orderByField == $field)
        {
            $this->orderByDirection = $this->orderByDirection == 'desc' ? 'asc' : 'desc';
        }

        $this->orderByField = $field;
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
    }

    public function changeLimit()
    {
        $this->resetPage();
    }

    #[On('product-created')]
    #[On('product-import')]
    public function render()
    {
        $products = Product::
            whereLike('name','%' . strtolower($this->search) . '%')
            ->orderBy($this->orderByField, $this->orderByDirection)
            ->paginate($this->limit);

        return view('livewire.product.list-product', compact('products'));
    }
}
