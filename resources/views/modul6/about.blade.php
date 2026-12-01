
@extends('layouts.master')

@section('content')
<div class="alert alert-primary" role="alert">
    <h4>About Me</h4>
    <p>Nama: {{ $nama }}</p>
    <p>Kelas: {{ $kelas }}</p>
    <p>NIM: {{ $nim }}</p>
</div>
@endsection
