<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EventController extends Controller
{
    public function index()
    {
        $events = Schema::hasTable('events')
            ? DB::table('events')
                ->when(Schema::hasColumn('events', 'is_published'), fn ($q) => $q->where('is_published', true))
                ->orderByDesc('event_date')
                ->orderByDesc('id')
                ->paginate(9)
            : collect();

        return view('event.index', compact('events'));
    }
}