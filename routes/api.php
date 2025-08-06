use App\Models\Buku;

Route::get('/buku', function () {
    $buku = Buku::all();
    return response()->json($buku);
});
