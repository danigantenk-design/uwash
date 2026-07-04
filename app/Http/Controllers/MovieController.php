<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MovieController extends Controller
{
    // Data dummy film
    private $movies = [
        1 => [
            'id' => 1,
            'title' => '10 Things I Hate About You',
            'year' => '1999',
            'director' => 'Gil Junger',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/4/9/0/4/7/49047-10-things-i-hate-about-you-0-2000-0-3000-crop.jpg?v=55ccac3542',
            'synopsis' => 'Pada hari pertama di sekolah barunya, Cameron langsung jatuh cinta pada Bianca, gadis cantik impiannya. Satu-satunya masalah adalah Bianca dilarang berpacaran sampai kakak perempuannya yang pemarah dan sama sekali tidak bisa diajak berkencan, Kat, juga berpacaran. Dalam upaya untuk memecahkan masalahnya, Cameron memilih satu-satunya pria yang mungkin cocok untuk Kat: seorang bad boy misterius dengan reputasi buruknya sendiri.'
        ],
        2 => [
            'id' => 2,
            'title' => 'Flipped',
            'year' => '2010',
            'director' => 'Rob Reiner',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/2/1/2/1/1/21211-flipped-0-2000-0-3000-crop.jpg?v=07943ed4b4',
            'synopsis' => 'Saat Juli bertemu Bryce di kelas dua SD, dia tahu itu adalah cinta sejati. Setelah menghabiskan enam tahun mencoba meyakinkan Bryce hal yang sama, dia siap menyerah - sampai Bryce mulai mempertimbangkan kembali.'
        ],
        3 => [
            'id' => 3,
            'title' => 'Mean Girls',
            'year' => '2004',
            'director' => 'Mark Waters',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/4/6/0/4/9/46049-mean-girls-0-2000-0-3000-crop.jpg?v=e6378abb7b',
            'synopsis' => 'Cady Heron sangat populer di kalangan The Plastics, kelompok gadis paling terkenal di sekolah barunya, sampai dia melakukan kesalahan dengan jatuh cinta pada Aaron Samuels, mantan pacar Regina George, pemimpin kelompok The Plastics.'
        ],
        4 => [
            'id' => 4,
            'title' => 'To All the Boys I’ve Loved Before',
            'year' => '2018',
            'director' => 'Susan Johnson',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/3/9/7/9/4/2/397942-to-all-the-boys-i-ve-loved-before-0-2000-0-3000-crop.jpg?v=e623dcf4f3',
            'synopsis' => 'Kehidupan percintaan Lara Jean berubah dari imajiner menjadi di luar kendali ketika surat-surat rahasianya kepada setiap laki-laki yang pernah ia sukai secara misterius terkirim.'
        ],
        5 => [
            'id' => 5,
            'title' => '10 Things I Hate About You',
            'year' => '1999',
            'director' => 'Gil Junger',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/4/9/0/4/7/49047-10-things-i-hate-about-you-0-2000-0-3000-crop.jpg?v=55ccac3542',
            'synopsis' => 'Pada hari pertama di sekolah barunya, Cameron langsung jatuh cinta pada Bianca, gadis cantik impiannya. Satu-satunya masalah adalah Bianca dilarang berpacaran sampai kakak perempuannya yang pemarah dan sama sekali tidak bisa diajak berkencan, Kat, juga berpacaran. Dalam upaya untuk memecahkan masalahnya, Cameron memilih satu-satunya pria yang mungkin cocok untuk Kat: seorang bad boy misterius dengan reputasi buruknya sendiri.'
        ],
        6 => [
            'id' => 6,
            'title' => 'Flipped',
            'year' => '2010',
            'director' => 'Rob Reiner',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/2/1/2/1/1/21211-flipped-0-2000-0-3000-crop.jpg?v=07943ed4b4',
            'synopsis' => 'Saat Juli bertemu Bryce di kelas dua SD, dia tahu itu adalah cinta sejati. Setelah menghabiskan enam tahun mencoba meyakinkan Bryce hal yang sama, dia siap menyerah - sampai Bryce mulai mempertimbangkan kembali.'
        ],
        7 => [
            'id' => 7,
            'title' => 'Mean Girls',
            'year' => '2004',
            'director' => 'Mark Waters',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/4/6/0/4/9/46049-mean-girls-0-2000-0-3000-crop.jpg?v=e6378abb7b',
            'synopsis' => 'Cady Heron sangat populer di kalangan The Plastics, kelompok gadis paling terkenal di sekolah barunya, sampai dia melakukan kesalahan dengan jatuh cinta pada Aaron Samuels, mantan pacar Regina George, pemimpin kelompok The Plastics.'
        ],
        8 => [
            'id' => 8,
            'title' => 'To All the Boys I’ve Loved Before',
            'year' => '2018',
            'director' => 'Susan Johnson',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/3/9/7/9/4/2/397942-to-all-the-boys-i-ve-loved-before-0-2000-0-3000-crop.jpg?v=e623dcf4f3',
            'synopsis' => 'Kehidupan percintaan Lara Jean berubah dari imajiner menjadi di luar kendali ketika surat-surat rahasianya kepada setiap laki-laki yang pernah ia sukai secara misterius terkirim.'
        ],
         9 => [
            'id' => 9,
            'title' => '10 Things I Hate About You',
            'year' => '1999',
            'director' => 'Gil Junger',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/4/9/0/4/7/49047-10-things-i-hate-about-you-0-2000-0-3000-crop.jpg?v=55ccac3542',
            'synopsis' => 'Pada hari pertama di sekolah barunya, Cameron langsung jatuh cinta pada Bianca, gadis cantik impiannya. Satu-satunya masalah adalah Bianca dilarang berpacaran sampai kakak perempuannya yang pemarah dan sama sekali tidak bisa diajak berkencan, Kat, juga berpacaran. Dalam upaya untuk memecahkan masalahnya, Cameron memilih satu-satunya pria yang mungkin cocok untuk Kat: seorang bad boy misterius dengan reputasi buruknya sendiri.'
        ],
        10 => [
            'id' => 10,
            'title' => 'Flipped',
            'year' => '2010',
            'director' => 'Rob Reiner',
            'poster' => 'https://a.ltrbxd.com/resized/film-poster/2/1/2/1/1/21211-flipped-0-2000-0-3000-crop.jpg?v=07943ed4b4',
            'synopsis' => 'Saat Juli bertemu Bryce di kelas dua SD, dia tahu itu adalah cinta sejati. Setelah menghabiskan enam tahun mencoba meyakinkan Bryce hal yang sama, dia siap menyerah - sampai Bryce mulai mempertimbangkan kembali.'
        ],
    ];

    public function index()
    {
        // Karena filenya index.blade.php, panggil 'index', BUKAN 'movies.index'
        return view('index', ['movies' => $this->movies]);
    }

    public function show($id)
    {
        // Mencari film berdasarkan ID, jika tidak ada tampilkan 404
        $movie = $this->movies[$id] ?? null;
        
        if (!$movie) {
            abort(404);
        }

        // Mengirim data satu film ke halaman detail
        return view('show', ['movie' => $movie]);
    }
}