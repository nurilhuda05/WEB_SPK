<div class="bg-white rounded-xl shadow-lg p-6 space-y-10">

    {{-- Tabel Bobot Entropy --}}
    <div>
        <h2 class="text-2xl font-bold mb-4">
            Hasil Bobot {{ strtoupper($weightingMethod ?? 'Entropy') }}
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300">

                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="border px-4 py-2">Kriteria</th>
                        <th class="border px-4 py-2">Bobot</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($weights as $index => $weight)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2 text-center">
                                {{ $criteria[$index] ?? 'Kriteria ' . ($index + 1) }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                {{ round($weight, 4) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

    {{-- Tabel Ranking SMART --}}
    <div>
        <h2 class="text-2xl font-bold mb-4">
            Hasil Ranking {{ strtoupper($rankingMethod ?? 'SMART') }}
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300">

                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="border px-4 py-2">Peringkat</th>
                        <th class="border px-4 py-2">Alternatif</th>
                        <th class="border px-4 py-2">Nilai Akhir</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($results as $rank => $result)
                        <tr class="hover:bg-gray-50 {{ $rank === 0 ? 'bg-yellow-50 font-semibold' : '' }}">
                            <td class="border px-4 py-2 text-center">
                                {{ $rank + 1 }}
                                @if($rank === 0)
                                    🏆
                                @endif
                            </td>
                            <td class="border px-4 py-2 text-center">
                                {{ $result['alternatif'] }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                {{ round($result['score'], 4) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>