@extends('layouts.master')

@section('content')
<div class="alert alert-primary" role="alert">
    <h4>Contact</h4>

    @foreach ($contact as $data)
        <p>{{ $data[0] }} : {{ $data[1] }}</p>
    @endforeach
</div>
@endsection