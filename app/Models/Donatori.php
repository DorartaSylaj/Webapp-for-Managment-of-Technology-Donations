<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Donatori extends Model
{
	public $timestamps = false;
    protected $table = 'crudapp_donacioneteknologjike';
    protected $primaryKey = 'id';
    protected $fillable = ['Projekti_umdpt', 'Donatori_umdpt', 'ShumaDonacionit_umdpt'];
	
}
