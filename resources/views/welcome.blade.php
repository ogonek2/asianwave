@extends('layouts.app')

@section('sections')
    <main>
        <keep-alive :max="10">
            <router-view></router-view>
        </keep-alive>
    </main>
@endsection
