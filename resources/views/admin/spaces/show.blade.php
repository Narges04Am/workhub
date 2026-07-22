@extends('admin.layouts.app')

@section('title', 'مدیریت فضاها')

@section('content')

<div class="card">

    <div class="card-header">

        <h2>مدیریت فضاها</h2>

        <a href="{{ route('admin.spaces.create') }}" class="btn btn-primary">
            + افزودن فضای جدید
        </a>

    </div>

    <div class="table-responsive">

        <table>

            <thead>

                <tr>
                    <th>نام فضا</th>
                    <th>نوع</th>
                    <th>ظرفیت</th>
                    <th>قیمت ساعتی</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>

            </thead>

            <tbody>

                @forelse($spaces as $space)

                    <tr>

                        <td>{{ $space->name }}</td>

                        <td>{{ $space->type }}</td>

                        <td>{{ $space->capacity }} نفر</td>

                        <td>
                            {{ number_format($space->price_per_hour) }}
                            تومان
                        </td>

                        <td>

                            @if($space->is_active)

                                <span class="status active">
                                    فعال
                                </span>

                            @else

                                <span class="status inactive">
                                    غیرفعال
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('admin.spaces.edit', $space->id) }}"
                               class="btn btn-outline btn-sm">
                                ویرایش
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" style="text-align:center; padding:20px;">
                            هنوز هیچ فضایی ثبت نشده است.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection