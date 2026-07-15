@extends('layouts.app')

@section('title', 'جميع الفواتير')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

        <h3 class="mb-0">

            جميع الفواتير

        </h3>

        <a href="{{ route('invoices.create') }}"
           class="btn btn-primary">

            إنشاء فاتورة

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>
                            رقم الفاتورة
                        </th>

                        <th>
                            العميل
                        </th>

                        <th>
                            التاريخ
                        </th>

                        <th>
                            الإجمالي
                        </th>

                        <th width="300">
                            العمليات
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($invoices as $invoice)

                        <tr>

                            <td>

                                <strong>

                                    {{ $invoice->invoice_number }}

                                </strong>

                            </td>

                            <td>

                                {{ $invoice->customer_name }}

                            </td>

                            <td>

                                {{ $invoice->invoice_date }}

                            </td>

                            <td class="text-success fw-bold">

                                {{ number_format($invoice->total_amount, 2) }}

                            </td>

                            <td>

                                <div class="d-flex gap-2 flex-wrap">

                                    <a href="{{ route('invoices.show', $invoice->id) }}"
                                       class="btn btn-info btn-sm">

                                        عرض

                                    </a>
                                     <a href="{{ route('invoices.edit', $invoice->id) }}"
                                       class="btn btn-warning btn-sm">

                                          تعديل

                                      </a>
                                    <a href="{{ route('invoices.pdf', $invoice->id) }}"
                                       class="btn btn-danger btn-sm">

                                        PDF

                                    </a>

                                    <form action="{{ route('invoices.destroy', $invoice->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-dark btn-sm"

                                                onclick="return confirm('هل أنت متأكد من حذف الفاتورة؟')">

                                            حذف

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center text-muted py-4">

                                لا توجد فواتير حالياً

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection