
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_number',
        'business_type',
        'sector',
        'city',
        'is_filler'
    ];

    protected $casts = [
        'is_filler' => 'boolean'
    ];
}
