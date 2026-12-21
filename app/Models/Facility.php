<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'name_en', 'image_path', 'sort_order'])]
class Facility extends Model
{
    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }
}
