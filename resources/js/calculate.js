document.addEventListener('submit', async function (e) {

    if (e.target.id === 'calculateForm') {

        e.preventDefault();

        const weightingMethod = document.getElementById('weighting_method');
        const rankingMethod   = document.getElementById('ranking_method');
        const errorWeighting  = document.getElementById('error_weighting');
        const errorRanking    = document.getElementById('error_ranking');

        let hasError = false;

        // Validasi pembobotan
        if (!weightingMethod.value) {
            weightingMethod.classList.add('border-red-500');
            errorWeighting.classList.remove('hidden');
            hasError = true;
        } else {
            weightingMethod.classList.remove('border-red-500');
            errorWeighting.classList.add('hidden');
        }

        // Validasi perankingan
        if (!rankingMethod.value) {
            rankingMethod.classList.add('border-red-500');
            errorRanking.classList.remove('hidden');
            hasError = true;
        } else {
            rankingMethod.classList.remove('border-red-500');
            errorRanking.classList.add('hidden');
        }

        if (hasError) return;

        // Sembunyikan error saat mulai proses
        errorWeighting.classList.add('hidden');
        errorRanking.classList.add('hidden');

        let formData = new FormData(e.target);

        try {

            const response = await fetch('/calculate', {

                method: 'POST',

                headers: {
                    'X-CSRF-TOKEN':
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                },

                body: formData

            });

            const html = await response.text();

            document
                .getElementById('hasilPerhitungan')
                .innerHTML = html;

            // Scroll ke hasil
            document
                .getElementById('hasilPerhitungan')
                .scrollIntoView({ behavior: 'smooth' });

        } catch (error) {

            console.log(error);

            alert('Terjadi kesalahan saat menghitung. Silakan coba lagi.');

        }
    }

    // Hapus pesan error saat user mulai memilih
    if (e.target.id === 'weighting_method' || e.target.name === 'weighting_method') {
        document.getElementById('error_weighting')?.classList.add('hidden');
        e.target.classList.remove('border-red-500');
    }
    if (e.target.id === 'ranking_method' || e.target.name === 'ranking_method') {
        document.getElementById('error_ranking')?.classList.add('hidden');
        e.target.classList.remove('border-red-500');
    }

});

// Hapus error saat user mengubah pilihan dropdown
document.addEventListener('change', function (e) {
    if (e.target.id === 'weighting_method') {
        document.getElementById('error_weighting')?.classList.add('hidden');
        e.target.classList.remove('border-red-500');
    }
    if (e.target.id === 'ranking_method') {
        document.getElementById('error_ranking')?.classList.add('hidden');
        e.target.classList.remove('border-red-500');
    }
});