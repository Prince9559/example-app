 <?php
 
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('insert/',function (){
//     return view('welcome');
// });


Route::get('/', function () {
    return view('post_start');

});
        
Route::post('end/', function () {
    return view('post_end');

});

?>