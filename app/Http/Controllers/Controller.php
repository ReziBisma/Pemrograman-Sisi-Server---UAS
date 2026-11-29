<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

abstract class Controller
{
    // PostgreSQL memakai ILIKE (tidak membedakan huruf besar/kecil), database lain memakai LIKE
    protected function like(): string
    {
        return DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
    }

    // ?semua=1 -> seluruh data tanpa pagination; ?per_page=N -> N data per halaman (1 sampai 100)
    protected function halaman(Request $request, Builder $query, string $resource)
    {
        if ($request->boolean('semua')) {
            return $resource::collection($query->get());
        }

        $perHalaman = min(max((int) $request->query('per_page', 10), 1), 100);

        return $resource::collection(
            $query->paginate($perHalaman)->withQueryString()
        );
    }
}