@extends('layout')

@section('content')

<h2>Tambah Fakultas</h2>

<form action="/fakultas" method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama Fakultas</label>

        <input type="text"
               name="nama_fakultas"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama Dekan</label>

        <input type="text"
               name="nama_dekan"
               class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

@endsection