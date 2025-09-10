@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Surat Keluar</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> Ada masalah dengan inputan kamu.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('surat-keluar.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mt-2">
            <label>No Surat</label>
            <input type="text" name="no_surat" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>Tujuan</label>
            <input type="text" name="tujuan" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>Perihal</label>
            <input type="text" name="perihal" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>File (Opsional)</label>
            <input type="file" name="file" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
    </form>
</div>
@endsection
