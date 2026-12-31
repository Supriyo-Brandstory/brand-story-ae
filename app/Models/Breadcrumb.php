<?php

namespace App\Models;

use App\Core\BaseModel;

class Breadcrumb extends BaseModel
{
    protected string $table = 'breadcrumbs';
    protected $fillable = [
        'page_url',
        'items_json',
        'is_active',
    ];
}
