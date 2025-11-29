<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Forecast extends Model
{
    protected $fillable = ['metric','period_start','period_end','prediction','method','meta'];
    protected $casts = ['period_start'=>'date','period_end'=>'date','meta'=>'array','prediction'=>'decimal:2'];
}
