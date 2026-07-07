<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SPK Dinamis</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-4xl mx-auto py-16 px-4">

        {{-- Card Upload --}}
        <div class="bg-white rounded-xl shadow-lg p-8">

            <h2 class="text-3xl font-bold text-gray-800 mb-6">
                Upload File Excel
            </h2>

            <form id="uploadForm" enctype="multipart/form-data">

                <div class="mb-6">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Pilih File Excel
                    </label>

                    <input
                        type="file"
                        id="file"
                        name="file"
                        accept=".xlsx,.xls"
                        required
                        class="block w-full text-sm text-gray-700
                               file:mr-4 file:py-2 file:px-4
                               file:rounded-lg file:border-0
                               file:text-sm file:font-semibold
                               file:bg-blue-600 file:text-white
                               hover:file:bg-blue-700
                               border border-gray-300 rounded-lg
                               cursor-pointer"
                    >

                    <p id="fileName" class="mt-2 text-gray-600">
                        Belum ada file dipilih
                    </p>

                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700
                           text-white font-semibold py-3 rounded-lg">

                    Upload

                </button>

            </form>

        </div>

        {{-- Hasil Preview --}}
        <div id="previewContainer"></div>

    </div>

</body>
</html>