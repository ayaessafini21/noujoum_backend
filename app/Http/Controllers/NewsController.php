<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
        {
            $newsItems = News::query()
                ->orderBy('date_posted', 'desc')
                ->orderBy('time_posted', 'desc')
                ->take(5)
                ->get();

            // Map through each news item to attach a temporary signed URL
            $newsItems->transform(function ($news) {
                // Check if the news item actually has an image key stored
                if ($news->image_path) {
                    // Generate a temporary link valid for 20 minutes
                    /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
                    $disk = Storage::disk('b2');
                    $news->image_url = $disk->temporaryUrl(
                        $news->image_path, 
                        now()->addMinutes(20)
                    );
                } else {
                    $news->image_url = null;
                }
                
                return $news;
            });

            return response()->json([
                'success' => true,
                'news' => $newsItems
            ]);
        }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        //
    }
}
