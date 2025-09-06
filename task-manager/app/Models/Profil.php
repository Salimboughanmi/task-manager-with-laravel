<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $fillable = ['user_id', 'phone', 'address', 'date_of_birth', 'bio'];
    protected $table = 'profils';
    // protected $guarded = ['id'];
    public function profil()
    {
        return $this->belongsTo(User::class);
    }
}
