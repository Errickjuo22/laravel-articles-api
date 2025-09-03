<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Http\Resources\ArticleResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class ArticleController extends Controller
{
    // app/Http/Controllers/ArticleController.php

    public function index(): JsonResponse
    {
        $articles = Article::with('images')
            ->where('status', 1)       // Solo visibles
            ->orderBy('id', 'asc')     // Ordenar por ID ascendente
            ->get();

        return response()->json([
            'data' => ArticleResource::collection($articles)
        ]);
    }


    public function show(string $id): JsonResponse
    {
        $article = Article::with('images')
            ->where('status', 1)       // 👈 si está en 0, dará 404
            ->findOrFail($id);

        return response()->json([
            'data' => new ArticleResource($article)
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'images' => 'required|array|min:1|max:10',
            'images.*' => 'required|image|mimes:jpg,jpeg,png|max:50048',
        ]);

        // ✅ Asociar el artículo al usuario autenticado para que la policy funcione
        $article = new Article([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
        ]);
        $article->user()->associate($request->user());
        $article->save();

        foreach ($request->file('images') as $image) {
            $path = $image->store('images', 'public');
            $article->images()->create(['url' => '/storage/' . $path]);
        }

        return response()->json([
            'data' => new ArticleResource($article->load('images')),
            'message' => 'Artículo creado correctamente'
        ], 201);
    }

    public function update(Request $request, Article $article): JsonResponse
    {
        Gate::authorize('update', $article);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:50048',
            'image_ids_to_replace' => 'nullable|array',
            'image_ids_to_replace.*' => 'integer|exists:images,id',
            'image_ids_to_delete' => 'nullable|array',
            'image_ids_to_delete.*' => 'integer|exists:images,id',
        ]);

        Log::info("UPDATE REQUEST");
        Log::info("Name: " . $request->input('name'));
        Log::info("Description: " . $request->input('description'));
        Log::info("Price: " . $request->input('price'));

        // Actualizar campos
        if ($request->has('name'))
            $article->name = $request->input('name');
        if ($request->has('description'))
            $article->description = $request->input('description');
        if ($request->has('price'))
            $article->price = $request->input('price');
        $article->save();

        // Eliminar imágenes
        if ($request->filled('image_ids_to_delete')) {
            foreach ($request->input('image_ids_to_delete') as $idToDelete) {
                $image = $article->images()->where('id', $idToDelete)->first();
                if ($image) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $image->url));
                    $image->delete();
                }
            }
        }

        // Validar máximo 10 imágenes antes de aplicar cambios
        $currentCount = $article->images()->count();
        $deleting = count($request->input('image_ids_to_delete', []));
        $replacing = count($request->input('image_ids_to_replace', []));
        $adding = count($request->file('images') ?? []);
        $finalTotal = $currentCount - $deleting + $adding;

        if ($finalTotal > 10) {
            return response()->json([
                'message' => "No se pueden exceder 10 imágenes por artículo. Total después de cambios: $finalTotal"
            ], 422);
        }

        // Reemplazar imágenes
        if ($request->hasFile('images') && $request->filled('image_ids_to_replace')) {
            $imageFiles = $request->file('images');
            $imageIds = $request->input('image_ids_to_replace');

            foreach ($imageIds as $index => $imageId) {
                $image = $article->images()->where('id', $imageId)->first();
                if ($image && isset($imageFiles[$index])) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $image->url));
                    $newPath = $imageFiles[$index]->store('images', 'public');
                    $image->url = '/storage/' . $newPath;
                    $image->save();
                }
            }
        }

        // Añadir nuevas imágenes
        if ($request->hasFile('images') && !$request->filled('image_ids_to_replace')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public');
                $article->images()->create(['url' => '/storage/' . $path]);
            }
        }

        $updated = Article::with('images')->find($article->id);
        return response()->json([
            'data' => new ArticleResource($updated),
            'message' => 'Artículo actualizado correctamente'
        ]);
    }



    public function destroy(Article $article): JsonResponse
    {
        Gate::authorize('delete', $article);
        $article->status = 0; // 0 = no visible, 1 = visible
        $article->save();

        return response()->json(['message' => 'Artículo eliminado correctamente'], 200);
    }
}
