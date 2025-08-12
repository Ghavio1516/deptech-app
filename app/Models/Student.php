<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'first_name','last_name','phone','nis','address','gender','photo_path'
    ];

    public function extracurriculars()
    {
        return $this->belongsToMany(Extracurricular::class)
            ->withPivot('start_year')
            ->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.($this->last_name ?? ''));
    }
}