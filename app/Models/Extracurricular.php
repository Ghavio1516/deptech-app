<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = ['name','pic_name','status'];

    public function students()
    {
        return $this->belongsToMany(Student::class)
            ->withPivot('start_year')
            ->withTimestamps();
    }
}