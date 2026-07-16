<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use App\Models\Sales;

class RankingController extends Controller
{

    // 1. Munculkan Form Input dan Ranking
    public function index()
    {
        return view('ranking.index');
    }

    //2. Store data Sales ke database
    public function store(Request $request)
    {
        
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2024|max:2100',
            'nama_sales' => 'required|string|max:255',
            'nilai_totalpenjualan' => 'required|numeric|min:0',
            'nilai_absensi' => 'required|numeric|min:0|max:31',
            'nilai_pengetahuanproduk' => 'required|numeric',
            'nilai_kedisiplinan' => 'required|numeric',
        ]);

        $sales = new Sales();
        $sales->bulan = $request->bulan;
        $sales->tahun = $request->tahun;
        $sales->nama_sales = $request->nama_sales;
        $sales->nilai_totalpenjualan = $request->nilai_totalpenjualan;
        $sales->nilai_absensi = $request->nilai_absensi;
        $sales->nilai_pengetahuanproduk = $request->nilai_pengetahuanproduk;
        $sales->nilai_kedisiplinan = $request->nilai_kedisiplinan;
        $sales->save();
        // dd('Sukses Simpan!', $sales->id);

        // return redirect()->back()->with('success', 'Data sales berhasil disimpan!');
        // Ngecek apakah data sama sudah ada? Jika ada, update atau abort.
        // Disini diset rule: Jika nama di bulan & tahun yang sama sudah ada, maka error.
        try{
            return redirect()->back()->with('success', 'Data sales berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan! Data sales dengan nama dan periode yang sama sudah ada.')->withInput();
        }


    }

    // Proses Perhitungan dengan Metode ARAS
    public function hitung(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer'
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $salesData = Sales::where('bulan', $bulan)
                        ->where('tahun', $tahun)
                        ->get();

        if ($salesData->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data sales untuk periode ' . $bulan . '/' . $tahun);
        }

        //Penentuan Bobot Tiap Kriteria
        $bobotTotalPenjualan = 0.25;
        $bobotAbsensi = 0.25;
        $bobotPengetahuanProduk = 0.25;
        $bobotKedisiplinan = 0.25;

        $data = $salesData->toArray();

        // Cari Jumlah Total Setiap Kriteria
        $SumPenjualan = $salesData->sum('nilai_totalpenjualan') ?: 1;
        $SumAbsensi = $salesData->sum('nilai_absensi') ?: 1;
        $SumPengetahuanProduk = $salesData->sum('nilai_pengetahuanproduk') ?: 1;
        $SumKedisiplinan = $salesData->sum('nilai_kedisiplinan') ?: 1;

        // dd([
        //     'Sum Penjualan' => $SumPenjualan,
        //     'Sum Absensi' => $SumAbsensi,
        //     'Sum Pengetahuan' => $SumPengetahuanProduk,
        //     'Sum Kedisiplinan' => $SumKedisiplinan
        // ]);


    
        // Proses Loop ARAS
        for ($i=0; $i < count($data); $i++){
            // CARI NILAI NORMALISASI DAN HASIL PEMBOBOTAN NILAI NORMALISASI SETIAP KRITERIA
            $data[$i]['normalisasi_totalpenjualan'] = ( $data[$i]['nilai_totalpenjualan'] / $SumPenjualan ) * 0.25;
            $data[$i]['normalisasi_absensi'] = ( $data[$i]['nilai_absensi'] / $SumAbsensi ) * 0.25;
            $data[$i]['normalisasi_pengetahuanproduk'] = ( $data[$i]['nilai_pengetahuanproduk'] / $SumPengetahuanProduk) * 0.25;
            $data[$i]['normalisasi_kedisiplinan'] = ( $data[$i]['nilai_kedisiplinan'] / $SumKedisiplinan) * 0.25;

            // Cari Hasil Nilai Totalnya (Si)
            $data[$i]['nilaitotalnormalisasi'] = $data[$i]['normalisasi_totalpenjualan'] + $data[$i]['normalisasi_absensi'] + $data[$i]['normalisasi_pengetahuanproduk'] + $data[$i]['normalisasi_kedisiplinan'];
           
        }

            // Cari Nilai Max Normalisasi Total Tiap Kriteria
            $maxNormalisasiTotalPenjualan = max(array_column($data, 'normalisasi_totalpenjualan'));
            $maxNormalisasiAbsensi = max(array_column($data, 'normalisasi_absensi'));
            $maxNormalisasiPengetahuanProduk = max(array_column($data, 'normalisasi_pengetahuanproduk'));
            $maxNormalisasiKedisiplinan = max(array_column($data, 'normalisasi_kedisiplinan'));

            // // Cari Hasil Nilai Alternatif Ideal (So)
            $hasilNilaiAlternatifIdeal =
            ($maxNormalisasiTotalPenjualan * 0.25) + 
            ($maxNormalisasiAbsensi * 0.25) + 
            ($maxNormalisasiPengetahuanProduk * 0.25) + 
            ($maxNormalisasiKedisiplinan * 0.25);

            // // Cari Hasil Nilai Preferensi
            // $data[$i]['hasilNilaiPreferensi'] = ($data[$i]['nilaitotalnormalisasi']) / ($data[$i]['hasilNilaiAlternatifIdeal']);

        foreach ($data as $key => $item) {
            $data[$key]['NilaiPreferensi'] = $item['nilaitotalnormalisasi'] / $hasilNilaiAlternatifIdeal;
        }

        // URUTKAN BERDASARKAN Ki TERBESAR (Ranking Descending)
        usort($data, function($a, $b) {
            return $b['NilaiPreferensi'] <=> $a['NilaiPreferensi'];
        });

        

        return view('ranking.hasil', compact('data', 'bulan', 'tahun', 'hasilNilaiAlternatifIdeal'));


    }
}
