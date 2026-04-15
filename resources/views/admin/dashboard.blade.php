@extends('layouts.app')

@section('title', 'لوحة تحكم المشرف')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">مرحباً بك يا مدير النظام ({{ auth('web')->user()->name }})</h4>
            </div>
            <div class="card-body">
                <p>هذه لوحة التحكم الخاصة بالمشرف.</p>
                <a href="{{ route('admin.doctors.pending') }}" class="btn btn-primary">مراجعة طلبات الدكاترة</a>
            </div>
        </div>
    </div>
</div>
@endsection
