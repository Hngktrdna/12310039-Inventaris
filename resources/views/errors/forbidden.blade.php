@extends('layouts.app')

@section('title', 'Access Denied')

@section('body')
    <div class="full-center">
        <div class="box">
            <p>You can't access this page.</p>
            <a href="{{ route('landing') }}" class="link-btn">Back</a>
        </div>
    </div>
@endsection