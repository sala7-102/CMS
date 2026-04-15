@extends('layouts.app')

@section('title', 'طلبات تسجيل الدكاترة')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">مراجعة طلبات الدكاترة</h4>
    </div>
    <div class="card-body">
        @if($doctors->isEmpty())
            <div class="alert alert-info text-center mb-0">
                لا توجد طلبات معلقة حالياً.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الرقم القومي</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($doctors as $doctor)
                        <tr>
                            <td>{{ $doctor->name }}</td>
                            <td>{{ $doctor->email }}</td>
                            <td>{{ $doctor->national_id }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.doctors.approve', $doctor->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">موافقة</button>
                                </form>
                                <form action="{{ route('admin.doctors.reject', $doctor->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">رفض</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
