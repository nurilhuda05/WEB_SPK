<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\WeightingFactory;
use App\Services\RankingFactory;

class UploadController extends Controller
{

    public function index()
    {
        return view('home');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $file = $request->file('file');

        $data = Excel::toArray([], $file);

        $sheet = $data[0];

        // Header kriteria
        $headers = array_slice($sheet[0], 1);

        // Alternatif
        $alternatives = [];

        // Matriks keputusan
        $matrix = [];

        foreach (array_slice($sheet, 1) as $row) {

            // Nama alternatif
            $alternatives[] = $row[0];

            // Nilai kriteria
            $matrix[] = array_slice($row, 1);
        }

        // Simpan ke session
        session([
            'alternatives' => $alternatives,
            'criteria' => $headers,
            'matrix' => $matrix
        ]);

        return view(
            'partials.preview',
            compact(
                'sheet',
                'headers'
            )
        );
    }
    public function calculate(Request $request, WeightingFactory $weightingFactory, RankingFactory $rankingFactory) {
        $request->validate([
            'weighting_method' => 'required|string',
            'ranking_method'   => 'required|string',
        ]);

        $matrix           = session('matrix');
        $alternatives     = session('alternatives');
        $criteria         = session('criteria');

        // Ambil tipe kriteria, metode pembobotan, dan metode perankingan dari form
        $types           = $request->input('jenis', []);
        $weightingMethod = $request->input('weighting_method');
        $rankingMethod   = $request->input('ranking_method');

        // 1. Hitung bobot sesuai metode yang dipilih
        $weights = $weightingFactory->make($weightingMethod)->calculate($matrix, $types);

        // 2. Hitung nilai akhir sesuai metode perankingan yang dipilih
        $scores = $rankingFactory->make($rankingMethod)->calculate($matrix, $weights, $types);

        // 3. Buat array hasil dan urutkan dari skor tertinggi
        $results = [];
        foreach ($scores as $i => $score) {
            $results[] = [
                'alternatif' => $alternatives[$i] ?? 'A' . ($i + 1),
                'score'      => $score,
            ];
        }
        usort($results, fn($a, $b) => $b['score'] <=> $a['score']);

        return view(
            'partials.result',
            compact('weights', 'criteria', 'results', 'weightingMethod', 'rankingMethod')
        );
    }
}
