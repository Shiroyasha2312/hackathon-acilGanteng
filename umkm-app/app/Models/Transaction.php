<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['title','type','amount','date', 'product'];
    protected $casts = ['date'=>'date','amount'=>'decimal:2'];
}
