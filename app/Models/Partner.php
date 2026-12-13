<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name', 'category', 'description', 'logo_path', 'sort_order'])]
class Partner extends Model {}
