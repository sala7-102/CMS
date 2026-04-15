@extends('layouts.app')

@section('title', 'لوحة تحكم الدكتور')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">مرحباً بك د. {{ auth('web')->user()->name }}</h4>
            </div>
            <div class="card-body">
                <p>هذه لوحة التحكم الخاصة بالدكتور.</p>
            </div>
        </div>
    </div>
</div>
@endsection
