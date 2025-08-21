<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Anime;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JSONResponse;
 
class AnimeController extends Controller
{
   
    public function index()
    {
        $animes = Anime::all();
 
        return response()->json([
            'status' => 'success',
            'data' => $animes
        ], 200);
    }
 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'serie' => 'required|string|max:255',
            'anio' => 'required|integer|min:1925|max:' . date('Y'),
            'descripcion' => 'required|string',
            'imagen' => 'required|url',
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }
 
        $anime = Anime::create($validator->validated());
 
        return response()->json([
            'status' => 'success',
            'data' => $anime
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'serie' => 'sometimes|required|string|max:255',
            'anio' => 'sometimes|required|integer|min:1925|max:' . date('Y'),
            'descripcion' => 'sometimes|required|string',
            'imagen' => 'sometimes|required|url',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $anime = Anime::find($id);

        if (!$anime) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anime not found'
            ], 404);
        }

        $anime->update($validator->validated());

        return response()->json([
            'status' => 'success',
            'data' => $anime
        ], 200);
    }

    public function destroy($id)
    {
        $anime = Anime::find($id);

        if (!$anime) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anime not found'
            ], 404);
        }

        $anime->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Anime deleted successfully'
        ], 200);
    }

    public function show($id)
    {
        $anime = Anime::find($id);

        if (!$anime) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anime not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $anime
        ], 200);
    }
}