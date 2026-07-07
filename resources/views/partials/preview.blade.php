<div class="mt-10 bg-white rounded-xl shadow-lg p-6">

    {{-- Preview Data --}}
    <h2 class="text-2xl font-bold mb-4">
        Preview Data Excel
    </h2>

    <div class="overflow-x-auto">

        <table class="min-w-full border border-gray-300">

            @foreach ($sheet as $baris)
                @if ($loop->first)
                    <thead class="bg-blue-600 text-white">
                        <tr>

                            @foreach ($baris as $kolom)
                                <th class="border px-4 py-2">
                                    {{ $kolom ?? 'Alternatif' }}
                                </th>
                            @endforeach

                        </tr>
                    </thead>

                    <tbody>
                    @else
                        <tr class="hover:bg-gray-100">

                            @foreach ($baris as $kolom)
                                <td class="border px-4 py-2">
                                    {{ $kolom }}
                                </td>
                            @endforeach

                        </tr>
                @endif
            @endforeach

            </tbody>

        </table>

    </div>


 <form id="calculateForm">

    @csrf

    {{-- Pengaturan Kriteria --}}
    <div class="mt-10">

        <h2 class="text-2xl font-bold mb-4">
            Pengaturan Kriteria
        </h2>

        <div class="space-y-4">

            @foreach ($headers as $index => $header)

                <input
                    type="hidden"
                    name="criteria[]"
                    value="{{ $header }}">

                <div class="grid grid-cols-2 gap-4 items-center">

                    <div>
                        <input
                            type="text"
                            value="{{ $header }}"
                            readonly
                            class="w-full border rounded-lg px-3 py-2 bg-gray-100">
                    </div>

                    <div>
                        <select
                            name="jenis[]"
                            class="w-full border rounded-lg px-3 py-2">

                            <option value="benefit">
                                Benefit
                            </option>

                            <option value="cost">
                                Cost
                            </option>

                        </select>
                    </div>

                </div>

            @endforeach

        </div>

    </div>


    {{-- Metode --}}
    <div class="mt-10">

        <h2 class="text-2xl font-bold mb-4">
            Metode SPK
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block mb-2 font-medium">
                    Metode Pembobotan
                </label>

                <select
                    name="weighting_method"
                    id="weighting_method"
                    class="w-full border rounded-lg px-3 py-2">

                    <option value="" disabled selected>
                        Pilih Jenis Pembobotan
                    </option>

                    <option value="entropy">
                        Entropy
                    </option>

                    <option value="merec">
                        MEREC
                    </option>

                </select>

                <span id="error_weighting" class="hidden text-red-500 text-sm mt-1">
                    ⚠ Harap pilih metode pembobotan terlebih dahulu.
                </span>
            </div>


            <div>
                <label class="block mb-2 font-medium">
                    Metode Perankingan
                </label>

                <select
                    name="ranking_method"
                    id="ranking_method"
                    class="w-full border rounded-lg px-3 py-2">

                    <option value="" disabled selected>
                        Pilih Jenis Perankingan
                    </option>

                    <option value="smart">
                        SMART
                    </option>

                    <option value="marcos">
                        MARCOS
                    </option>

                </select>

                <span id="error_ranking" class="hidden text-red-500 text-sm mt-1">
                    ⚠ Harap pilih metode perankingan terlebih dahulu.
                </span>
            </div>

        </div>

        <div class="mt-8">

            <button
                type="submit"
                class="w-full bg-green-600 hover:bg-green-700
                       text-white py-3 rounded-lg">

                Hitung

            </button>

        </div>

    </div>

</form>

<div id="hasilPerhitungan" class="mt-10"></div>
</div>

