<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id';
    protected $fillable = ['kategori_id', 'tanggal', 'judul', 'isi', 'status'];
    public $timestamps = false;
}
