<?php

// app/Models/YourModelName.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestModel extends Model
{
    use HasFactory;

    protected $table = 'your_table_name';

    protected $fillable = [
        'long_text',
        'uploaded_files',
    ];

    protected $casts = [
        'uploaded_files' => 'array', // Cast to array to handle JSON data
    ];
}

