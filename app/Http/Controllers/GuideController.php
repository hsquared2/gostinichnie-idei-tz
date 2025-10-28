<?php

namespace App\Http\Controllers;

use App\Http\Resources\GuidesResource;
use App\Models\Guide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Throwable;

class GuideController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Guide::isActive();

            if ($request->has('min_experience')) {
                $query->where('experience_years', '>=', $request->input('min_experience'));
            }
        } catch (Throwable $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ]);
        }

        return GuidesResource::collection($query->get());
    }
}
