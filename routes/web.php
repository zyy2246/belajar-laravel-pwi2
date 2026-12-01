<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('modul6.beranda');
});

Route::get('/about', function () {
    return view('modul6.about', [
        'nama'=> 'Frezzy Alva Wijaksana',
        'kelas'=> 'D4SM-4805',
        'nim' => '081268080041',
    ]);
});

Route::get('/contact', function () {
    $contact = [
        ['Instagram', '@ezzy_2246'],
        ['Email', 'ezzy220406@gmail.com'],
        ['Telepon', '081268080041'],
        ['Alamat', 'Indonesia'],
    ];

    return view('modul6.contact', [
        'contact' => $contact,
    ]);
});

// satu controller bisa memiliki beberapa method (perintah)
// untuk menampilkan data dari database
Route::get('/product', [ProductController::class, 'index']);

// menampilkan halaman form insert data (wajib di atas /product/{id})
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

// memasukan data dari form yang diisikan ke dalam database
Route::post('/product', [ProductController::class, 'store']);

// menampilkan detail data produk berdasarkan id tertentu
Route::get('/product/{id}', [ProductController::class, 'show']);

// menampilkan halaman form untuk merubah data
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// menyimpan data yang sudah dirubah pada form edit data
Route::put('/product/{id}', [ProductController::class, 'update']);

// menghapus data berdasarkan id yang kita pilih
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// membuat routing menggunakan resource controller untuk kategori produk
Route::resource('/category', CategoryController::class);





























// <?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\SapaController;
// use App\Http\Controllers\ProductController;
// use App\Http\Controllers\MahasiswaController;


// //MODUL 8

// Route::get('/', function () {
//     return view('modul6.beranda');
// });



// Route::get('/about', function () {
//     return view('modul6.about', [
//         'nama'=> 'Sendy Prayogo',
//         'kelas'=> 'TSM-00',
//         'nim' => '0123456789',
//     ]);
// });

// Route::get('/contact', function () {
//     $contact = [
//         ['Instagram', '@frezzyalva'],
//         ['Email', 'frezzyalvawijaksana@gmail.com'],
//         ['Telepon', '081268080041'],
//         ['Alamat', 'Indonesia'],
//     ];

//     return view('modul6.contact', [
//         'contact' => $contact,
//     ]);
// });

// // satu controller bisa memiliki beberapa method (perintah)
// Route::get('/product', [ProductController::class, 'index']); //untuk menampilkan data 
// Route::get('/product/addProduct', [ProductController::class, 'addProduct']);









// //MODUL 7

// Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// Route::get('/sapa', [SapaController::class, 'index']);


// Route::get('/', function () {
//     return view('modul6.beranda');
// });

// // Satu controller dapat memiliki beberapa method
// Route::get('/product', [ProductController::class, 'getProduct']);
// Route::get('/product/addProduct', [ProductController::class, 'addProduct']);














// Route::get('//', function () {
//     return view('welcome');
// });


// Route::get('/home', function() {
//     return ('Selamat Pagi Dunia, 707082400103_Frezzy Alva Wijaksana');
// });


// Route::get('/page', function () {
//     return view('pages.hi');
// });


// Route::get('/aboutt', function () {
//     return view('pages.about', [
//         'nama'   => 'Frezzy Alva Wijaksana',
//         'nim'    => '707082400103',
//         'kelas'  => 'TRM-4805',
//         'status' => 'Aktif',
//     ]);
// });


// Route::get('/beranda', function () {
//     return view('pages.beranda');
// });


// Route::get('/abouttt', function () {
//     return view('pages.about', [
//         'nama'=> 'Frezzy Alva Wijaksana',
//         'kelas'=> 'D4SM-4805',
//         'nim' => '707082400103',
//     ]);
// });

// Route::get('/contactt', function () {
//     return view('pages.contact', [
//         'email'   => 'frezzyalvawijaksana@student.telkomuniversity.ac.id',
//         'telepon' => '081268080041',
//         'alamat'  => 'Jalan Sukapura No. 1, Bandung, Jawa Barat, Indonesia',
//     ]);
// });









// //MODUL 6

// Route::get('/', function () {
//     return view('modul6.beranda');
// });


// Route::get('/about', function () {
//     return view('modul6.about', [
//         'nama'=> 'Frezzy Alva Wijaksana',
//         'kelas'=> 'D4SM-4805',
//         'nim' => '091268080041',
//     ]);
// });


// Route::get('/contact', function () {
//     $contact = [
//         ['Instagram', '@frezzyalva'],
//         ['Email', 'frezzyalvawijaksana@gmail.com'],
//         ['Telepon', '081268080041'],
//         ['Alamat', 'Indonesia'],
//     ];

//     return view('modul6.contact', [
//         'contact' => $contact,
//     ]);
// });


// Route::get('/product', function () {
//     $product = [
//         ['Laptop', 10, 7500000],
//         ['Mouse', 25, 150000],
//         ['Keyboard', 15, 300000],
//         ['Monitor', 8, 1800000],
//     ];

//     return view('modul6.product', [
//         'product' => $product,
//     ]);
// });


// Route::get('/latihan', function () {
//     $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
    
//     return view('modul6.latihan', ['matakuliah' => $matakuliah]);
// });


// Route::get('/product', function () {
//     $product = [
//         ['Walk', 10, 12000],
//         ['Jasuke', 19, 18000],
//         ['Lumpia Beef', 6, 5000],
//         ['Nitro', 8, 6000000],
//     ];

//     return view('modul6.product', [
//         'product' => $product,
//     ]);
// });



// // Menampilkan halaman produk
// Route::get('/product', [ProductController::class, 'index']);

// // Menyimpan produk baru
// Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

// // Mengubah/Update produk
// Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');

// // Menghapus produk
// Route::delete('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.destroy');