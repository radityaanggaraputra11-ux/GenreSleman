<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BeritaAcaraController extends Controller
{
    public function index()
    {
        $articles = Schema::hasTable('news_articles')
            ? DB::table('news_articles')
                ->where('is_published', true)
                ->orderByDesc('event_date')
                ->orderByDesc('id')
                ->paginate(9)
            : collect();

        return view('berita-acara.index', compact('articles'));
    }

    public function show(string $slug)
    {
        abort_unless(Schema::hasTable('news_articles'), 404);

        $article = DB::table('news_articles')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('berita-acara.show', compact('article'));
    }
}