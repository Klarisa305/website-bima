<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['primary_color', 'accent_color', 'background_color', 'surface_color', 'logo_path'])]
class SiteTheme extends Model {}
