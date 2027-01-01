@extends('layouts.app')
@section('title', 'Input Rekam Medis')
@section('subtitle', 'Pencatatan hasil pemeriksaan klinis, odontogram, dan tindakan perawatan pasien')
@if ($errors->any())
    @section('skip_error_popup', '1')
@endif
@section('content')
@include('dokter.rekam-medis.form', ['action' => route('dokter.rekam-medis.store', $pasien), 'method' => 'POST', 'catatan' => null])
@endsection
