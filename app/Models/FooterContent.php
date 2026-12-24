<?php

namespace App\Models;

use App\Core\BaseModel;

class FooterContent extends BaseModel
{
    protected string $table = 'footer_contents';
    protected $fillable = [
        'page_url',
        'title',
        'html_content',
        'css_content',
        'is_active',
    ];
}
