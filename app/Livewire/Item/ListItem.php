<?php

namespace App\Livewire\Item;


use App\Models\Item;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;


class ListItem extends Component
{
    use WithPagination;


    public int $limit = 8;

    public array $list_paginate = [8,16,24,32];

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

    public function deleteItem(Item $product)
    {
        $product->delete();
    }

    public function changeLimit()
    {
        $this->resetPage();
    }

    #[On('item-created')]
    #[On('item-import')]
    public function render()
    {
        $items = Item::
            whereLike('name','%' . strtolower($this->search) . '%')
            ->orderBy($this->orderByField, $this->orderByDirection)
            ->paginate($this->limit);

        return view('livewire.item.list-item', compact('items'));
    }
}
