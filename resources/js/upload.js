const uploadForm = document.getElementById('uploadForm');
const fileInput = document.getElementById('file');
const fileName = document.getElementById('fileName');

// Menampilkan nama file yang dipilih
if (fileInput) {

    fileInput.addEventListener('change', function () {

        if (this.files.length > 0) {
            fileName.textContent = 'File dipilih: ' + this.files[0].name;
        } else {
            fileName.textContent = 'Belum ada file dipilih';
        }

    });

}


// Upload file menggunakan AJAX
if (uploadForm) {

    uploadForm.addEventListener('submit', async function (e) {

        e.preventDefault();

        let formData = new FormData(this);

        try {

            // Tampilkan loading
            document.getElementById('previewContainer').innerHTML = `
                <div class="mt-6 p-4 bg-blue-100 text-blue-700 rounded-lg">
                    Sedang memproses file...
                </div>
            `;

            const response = await fetch('/upload', {

                method: 'POST',

                headers: {
                    'X-CSRF-TOKEN':
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                },

                body: formData

            });

            // Jika terjadi error dari server
            if (!response.ok) {
                throw new Error('Gagal upload file');
            }

            const html = await response.text();

            // Tampilkan hasil preview
            document
                .getElementById('previewContainer')
                .innerHTML = html;

        } catch (error) {

            console.log(error);

            document.getElementById('previewContainer').innerHTML = `
                <div class="mt-6 p-4 bg-red-100 text-red-700 rounded-lg">
                    Upload gagal. Pastikan file Excel valid.
                </div>
            `;

        }

    });

}