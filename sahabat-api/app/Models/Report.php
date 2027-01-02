<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'category_id',
        'report_code',
        'incident_date',
        'incident_time',
        'incident_location',
        'chronology',
        'alleged_perpetrator',
        'witnesses',
        'is_anonymous',
        'status',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'is_anonymous' => 'boolean',
        ];
    }
    
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

}
