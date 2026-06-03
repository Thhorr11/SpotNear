<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return ApiResponse::success(
            SportCategory::query()->orderBy('name')->get()->map(fn (SportCategory $category) => $this->format($category))->values(),
            'Data kategori berhasil diambil',
        );
    }

    public function show(SportCategory $category)
    {
        return ApiResponse::success($this->format($category), 'Detail kategori berhasil diambil');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:sport_categories,name'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        $data['slug'] = Str::slug($data['name']);

        $category = SportCategory::query()->create($data);

        return ApiResponse::success($this->format($category), 'Kategori berhasil ditambahkan', 201);
    }

    public function update(Request $request, SportCategory $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('sport_categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $category->update($data);

        return ApiResponse::success($this->format($category->refresh()), 'Kategori berhasil diperbarui');
    }

    public function destroy(SportCategory $category)
    {
        if ($category->places()->exists()) {
            return ApiResponse::error('Kategori masih digunakan oleh tempat fasilitas', null, 422);
        }

        $category->delete();

        return ApiResponse::success(null, 'Kategori berhasil dihapus');
    }

    private function format(SportCategory $category): array
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'icon' => $category->icon,
        ];
    }
}
