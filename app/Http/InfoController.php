<?php  
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
 
class InfoController extends Controller 
{ 
    // Membuat method baru    
     public function halo() 
    { 
        return "Halo! Ini adalah respon dari InfoController."; 
    } 
}
