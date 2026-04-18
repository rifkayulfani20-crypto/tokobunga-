@extends('layouts.app')

@section('content')
<div class="card">
    <h1>📝 Register</h1>

    <input type="text" placeholder="Nama" style="width:100%; padding:10px; margin-bottom:10px;">
    <input type="email" placeholder="Email" style="width:100%; padding:10px; margin-bottom:10px;">
    <input type="password" placeholder="Password" style="width:100%; padding:10px; margin-bottom:10px;">

    <button class="btn">Register</button>
</div>
@endsection