<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BlueprintCompetency extends Model
{
    use HasFactory;

    protected $fillable = [
        'blueprint_area_id',
        'name',
        'description',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'order_index' => 'integer',
        ];
    }

    public function blueprintArea(): BelongsTo
    {
        return $this->belongsTo(BlueprintArea::class);
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'blueprint_question', 'competency_id', 'question_id')
            ->withPivot(['blueprint_area_id', 'weight'])
            ->withTimestamps();
    }
}
