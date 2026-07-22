@extends('admin.layouts.app')

@section('title','مشاهده کاربر')

@section('content')

<div class="page-header">

    <h2>مشاهده اطلاعات کاربر</h2>

    <div class="page-actions">

        <a href="{{ route('admin.users.edit',$user) }}" class="btn btn-primary">
            ✏️ ویرایش
        </a>

        <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
            ← بازگشت
        </a>

    </div>

</div>

<div class="card">

    <table class="details-table">

        <tr>
            <th>شناسه</th>
            <td>{{ $user->id }}</td>
        </tr>

        <tr>
            <th>نام</th>
            <td>{{ $user->name }}</td>
        </tr>

        <tr>
            <th>ایمیل</th>
            <td>{{ $user->email }}</td>
        </tr>

        <tr>
            <th>تعداد رزروها</th>
            <td>{{ $user->bookings()->count() }}</td>
        </tr>

        <tr>
            <th>تاریخ عضویت</th>
            <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
        </tr>

    </table>

</div>

@endsection