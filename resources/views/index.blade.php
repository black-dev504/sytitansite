@extends('layouts.app')

@section('title', 'SYTITAN')

@section('logo', 'assets/images/logo.svg')
@section('navbar-bg', 'bg-dark border-b border-white/20')
@section('navbar-text', 'text-white/70')
@section('textColor', 'text-white')

{{-- @section('logo', 'assets/images/logo.svg') --}}

@section('content')
    <x-landing.hero />
    <x-landing.info />
    <x-landing.dogs />
    <x-landing.cta />
@endsection
