@include('kunjungan.show', [
    'c' => $c,
    'kembali' => route('admin.kunjungan.index', ['pasien' => $c->rekamMedis->id_pasien]),
    'autoOpenModal' => true,
])
