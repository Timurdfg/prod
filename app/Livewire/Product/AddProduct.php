<?php

namespace App\Livewire\Product;

use App\Models\Product;
use App\Models\Category;
use App\Models\Country;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class AddProduct extends Component
{
    use WithFileUploads;
    
    #[Validate('required|min:3|max:255|unique:products')]
    public string $name = '';

    #[Validate('required|min:10|max:1000')]
    public string $description = '';

    #[Validate('nullable|image|max:2048')] 
    public $image;

    #[Validate('required|integer|min:0')]
    public string $count = '';

    #[Validate('required|numeric|min:0.01')]
    public string $price = '';

    #[Validate('required|exists:categories,id')]
    public string $category_id = '';

    #[Validate('required|exists:countries,id')]
    public string $country_id = '';

    public bool $is_active = false;

    public $categories = [];
    public $countries = [];

    public function mount()
    {
        $this->loadCategoriesAndCountries();
    }

    public function loadCategoriesAndCountries()
    {
        $this->categories = Category::orderBy('name')->get();
        $this->countries = Country::orderBy('name')->get();
    }

    public function toggleActive()
    {
        $this->is_active = !$this->is_active;
    }

    public function rules()
    {
        return [
            'name' => 'required|min:3|max:255|unique:products,name',
            'price' => 'required|numeric|min:0.01|max:999999.99',
            'category_id' => 'required|exists:categories,id',
            'country_id' => 'required|exists:countries,id',
            'description' => 'required|min:10|max:1000',
            'image' => 'nullable|image|max:2048', // 2MB max
            'count' => 'required|integer|min:0|max:9999',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Название продукта обязательно',
            'name.min' => 'Название должно быть не менее 3 символов',
            'name.unique' => 'Продукт с таким названием уже существует',
            'price.required' => 'Цена обязательна',
            'price.numeric' => 'Цена должна быть числом',
            'price.min' => 'Цена должна быть больше 0',
            'category_id.required' => 'Выберите категорию',
            'category_id.exists' => 'Выбранная категория не существует',
            'country_id.required' => 'Выберите страну',
            'country_id.exists' => 'Выбранная страна не существует',
            'description.required' => 'Описание обязательно',
            'description.min' => 'Описание должно быть не менее 10 символов',
            'image.image' => 'Файл должен быть изображением',
            'image.max' => 'Размер изображения не должен превышать 2MB',
            'count.required' => 'Количество обязательно',
            'count.integer' => 'Количество должно быть целым числом',
            'count.min' => 'Количество не может быть отрицательным',
        ];
    }

    public function addProduct()
    {
        $validated = $this->validate();

        try {
            $imagePath = null;
            if (isset($validated['image'])) {
                $imagePath = $validated['image']->store('products', 'public');
                $validated['image'] = $imagePath;
            }

            $validated['is_active'] = $this->is_active;

            Product::create($validated);

            $this->resetForm();

            session()->flash('success', 'Продукт успешно создан!');

            $this->dispatch('product-created');

        } catch (\Exception $e) {
            session()->flash('error', 'Ошибка при создании продукта: ' . $e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->reset([
            'name',
            'description',
            'image',
            'count',
            'price',
            'category_id',
            'country_id',
            'is_active'
        ]);

        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.product.add-product');
    }
}