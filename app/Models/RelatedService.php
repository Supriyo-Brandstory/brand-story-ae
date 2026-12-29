<?php

namespace App\Models;

use App\Core\BaseModel;

class RelatedService extends BaseModel
{
    protected string $table = 'related_services';
    protected $fillable = [
        'page_url',
        'section_title',
        'services_json',
        'is_active',
    ];
}
