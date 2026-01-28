<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function index()
    {
        $bookmarks = Bookmark::where('user_id', Auth::id())
            ->with('product.images')
            ->latest()
            ->get();

        return response()->json($bookmarks);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $bookmark = Bookmark::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
        ]);

        return response()->json($bookmark->load('product'), 201);
    }

    public function destroy($id)
    {
        // $id here refers to the product_id for easier frontend logic toggle
        // Or we can delete by bookmark ID. Let's support deletion by product_id
        // since the frontend will toggle state based on product.

        $deleted = Bookmark::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->delete();

        if ($deleted) {
            return response()->json(['message' => 'Bookmark removed']);
        }

        // Fallback for deleting by actual bookmark ID if needed
        $bookmark = Bookmark::where('user_id', Auth::id())->find($id);
        if ($bookmark) {
            $bookmark->delete();
            return response()->json(['message' => 'Bookmark removed']);
        }

        return response()->json(['message' => 'Bookmark not found'], 404);
    }
}
