@extends('layouts.app')
@section('title', 'Edit Catatan Rekam Medis')
@section('subtitle', 'Perbarui catatan pemeriksaan, odontogram, dan tindakan perawatan pasien')
@if ($errors->any())
    @section('skip_error_popup', '1')
@endif
@section('content')
@include('dokter.rekam-medis.form', ['action' => route('dokter.rekam-medis.update', $catatan), 'method' => 'PUT'])
@endsection
