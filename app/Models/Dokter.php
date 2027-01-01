<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['nama_lengkap', 'username', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Dokter extends Authenticatable
{
    use HasFactory;

    protected $table = 'dokter';

    protected $primaryKey = 'id_dokter';

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
