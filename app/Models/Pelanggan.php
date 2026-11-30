<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Pelanggan extends Model
{
    // Mengunci nama tabel agar mengarah ke tabel 'pelanggan' di HeidiSQL
    protected $table = 'pelanggan';

    // Memberitahu Laravel bahwa primary key-nya bukan bernama 'id'
    protected $primaryKey = 'pelanggan_id';

    // Daftar kolom yang diizinkan untuk diisi data massal
    protected $fillable = [
        'first_name',
        'last_name',
        'birthday',
        'gender',
        'email',
        'phone'
    ];

    public function scopeFilter(Builder $query, $request, array $filterableColumns): Builder
    {
        foreach ($filterableColumns as $column) {
            if ($request->filled($column)) {
                $query->where($column, $request->input($column));
            }
        }

        return $query;
    }

    public function scopeSearch($query, $request, array $columns){
        if ($request->filled('search')) {
            $query->where(function($q) use ($request, $columns) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'LIKE', '%' . $request->search . '%');
                }
            });
        }
    }
}
