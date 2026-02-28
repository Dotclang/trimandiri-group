<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubModule extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'module_id',
        'name',
        'description',
    ];

    /**
     * Get the module that owns this sub-module.
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
