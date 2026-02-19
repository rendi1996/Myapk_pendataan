// script.js menmangil jQuery
$(document).ready(function() {
    // sembunyikan tombol cari
    $('#tombol-cari').hide();

    // event ketika keyword ditulis
    $('#keyword').on('keyup', function() {
        // munculkan loader
        $('.loader').show();
        
        // ajax menggunakan load
        // $('#container').load('ajax/mahasiswa.php?keyword=' + 
        // $('#keyword').val());


        // $.get()
        $.get('ajax/mahasiswa.php?keyword=' +
            $('#keyword').val(), function(data) {
                // tampil data
                $('#container').html(data);
                // sembunyikan loader
                $('.loader').hide();
                

    });


});
});