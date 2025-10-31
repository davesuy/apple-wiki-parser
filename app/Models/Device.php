<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'devices__ios';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'generation',
        'a_number',
        'bootrom',
        'fcc_id',
        'internal_name',
        'identifier',
        'finish',
        'capacity',
        'model',
    ];

    /**
     * Scope a query to search for devices
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('model', 'like', "%{$search}%")
              ->orWhere('identifier', 'like', "%{$search}%")
              ->orWhere('generation', 'like', "%{$search}%")
              ->orWhere('internal_name', 'like', "%{$search}%")
              ->orWhere('a_number', 'like', "%{$search}%");
        });
    }
}

