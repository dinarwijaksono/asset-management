<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\Validator;

class CategoryService
{
    public function create(array $data): Category
    {
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            // This is a fallback, primary validation is in the Form Request
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        return Category::create($validator->validated());
    }

    public function getAll()
    {
        return Category::with('items')->get();
    }

    public function update(Category $category, $data): Category
    {
        $category->update($data);

        return $category;
    }

    public function delete(Category $category)
    {
        $category->delete();
    }
}
