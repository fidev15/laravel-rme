use App\Http\Controllers\PasienController;

Route::get('/', function () {
    return redirect()->route('pasien.index');
});

Route::resource('pasien.index', PasienController::class);
