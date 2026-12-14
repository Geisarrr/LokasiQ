@extends('layouts.app')
@section('description', 'Kelola profil, preferensi tampilan, dan informasi akun.')
@section('content')
<x-profile-form :person="$person" :role="$role" />
@endsection
