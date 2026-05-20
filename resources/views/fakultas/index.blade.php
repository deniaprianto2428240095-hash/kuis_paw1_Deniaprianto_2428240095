@extends('layout')

@section('content')

<h2>Data Fakultas</h2>

<a href="/fakultas/create"
   class="btn btn-primary mb-3">
   Tambah Data
</a>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>Nama Fakultas</th>
        <th>Nama Dekan</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)

    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama_fakultas }}</td>
        <td>{{ $d->nama_dekan }}</td>

        <td>

            <a href="/fakultas/{{ $d->id }}/edit"
               class="btn btn-warning btn-sm">
               Edit
            </a>

            <form action="/fakultas/{{ $d->id }}"
                  method="POST"
                  style="display:inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm">
                    Hapus
                </button>

            </form>

        </td>
    </tr>

    @endforeach

</table>

@endsection