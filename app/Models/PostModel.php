<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostModel extends Model
{
    use HasFactory;

   protected $table = 'posts';

    protected $fillable = [
        'title',
        'description',
        'user_id',
        'media_file_path'
    ];

    protected $guarded = ['id'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getTitleAttribute(){
        return $this->attributes['title'] . " ---- ";
    }

    protected function title(): Attribute 
    {
        return Attribute::make(
            set: function (string $value) {
                return strtoupper($value);
            }
        );
    }
}
