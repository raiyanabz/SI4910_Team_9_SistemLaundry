<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mesin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MesinApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Mesin::query()->latest();

        if ($request->filled('merek')) {
            $query->where('merek', 'like', '%'.$request->string('merek')->trim().'%');
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('kode_mesin', 'like', "%{$search}%")
                    ->orWhere('merek', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $mesins = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data mesin berhasil diambil.',
            'data' => $mesins,
        ], Response::HTTP_OK);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_mesin' => ['required', 'string', 'max:50'],
            'merek' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
        ]);

        $mesin = Mesin::query()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data mesin berhasil ditambahkan.',
            'data' => $mesin,
        ], Response::HTTP_CREATED);
    }

    public function show(Mesin $mesin): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail data mesin berhasil diambil.',
            'data' => $mesin,
        ], Response::HTTP_OK);
    }

    public function update(Request $request, Mesin $mesin): JsonResponse
    {
        $rulePrefix = $request->isMethod('patch')
            ? ['sometimes', 'required']
            : ['required'];

        $validated = $request->validate([
            'kode_mesin' => [...$rulePrefix, 'string', 'max:50'],
            'merek' => [...$rulePrefix, 'string', 'max:100'],
            'model' => [...$rulePrefix, 'string', 'max:100'],
        ]);

        $mesin->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data mesin berhasil diperbarui.',
            'data' => $mesin->fresh(),
        ], Response::HTTP_OK);
    }

    public function destroy(Mesin $mesin): JsonResponse
    {
        $mesin->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data mesin berhasil dihapus.',
        ], Response::HTTP_OK);
    }
}
