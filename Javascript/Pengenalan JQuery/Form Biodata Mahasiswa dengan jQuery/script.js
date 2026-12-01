$(document).ready(function() {

    $('#formBiodata').on('submit', function (event) {
        // Mencegah Reload Halaman
        event.preventDefault();

        // Reset Status Error
        resetError();

        let isValid = true;

        // Validasi Nama
        let nama = $('#nama').val().trim();
        if(nama === '') {
            showError('#nama', '#errNama', 'Nama Wajib Diisi!');
            isValid = false;
        }

        // Validasi NIM
        let nim = $('#nim').val().trim();
        if (nim === '') {
            showError('#nim', '#errNim', 'NIM Wajib Diisi!');
            isValid = false;
        }

        // Validasi Program Studi
        let prodi = $('#prodi').val();
        if (prodi === '') {
            showError('#prodi', '#errProdi', 'Pilih Salah Satu Program Studi');
            isValid = false;
        }

        // Validasi Jenis Kelamin
        let gender = $('input[name="gender"]:checked').val();
        if (!gender) {
            showError('#genderContainer', '#errGender', 'Pilih Jenis Kelamin!');
            isValid = false;
        }

        // Jika Semua Validasi Berhasil
        if (isValid) {
            alert("Data Berhasil Disimpan!\n\n" +
                "Nama: " + nama + "\n" +
                "NIM: " + nim + "\n" +
                "Prodi: " + prodi + "\n" +
                "Jenis Kelamin: " + gender);
        
            // Reset form
            $('#formBiodata')[0].reset();
        }
    });

    // Fungsi Pembantu untuk menampilkan indikator error
    function showError(elementSelector, errorSelector, message) {
        $(elementSelector).addClass('is-invalid');
        $(errorSelector).text(message).hide().fadeIn('fast');
    }

    // Fungsi Pembantu untuk mereset seluruh indikator error
    function resetError() {
        $('.is-invalid').removeClass('is-invalid');
        $('.error-msg').text('');
    }
});