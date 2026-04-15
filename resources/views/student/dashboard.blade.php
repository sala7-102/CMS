@extends('layouts.app')

@section('title', 'بوابة الطالب الجامعي')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">مرحباً بك يا {{ auth('student')->user()->name }}</h4>
            </div>
            <div class="card-body">
                <p>هذه البوابة الأكاديمية الخاصة بالطالب.</p>
                <ul>
                    <li>الرقم الجامعي: {{ auth('student')->user()->university_id }}</li>
                    <li>البريد: {{ auth('student')->user()->email }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
