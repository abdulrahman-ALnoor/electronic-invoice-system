@extends('layouts.app')

@section('title', 'عرض الفاتورة')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

        <div>

            <h3 class="mb-1">

                فاتورة رقم
                {{ $invoice->invoice_number }}

            </h3>

            <small class="text-muted">

                تاريخ الفاتورة:
                {{ $invoice->invoice_date }}

            </small>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('invoices.pdf', $invoice->id) }}"
               class="btn btn-danger">

                تحميل PDF

            </a>

            <a href="{{ route('invoices.create') }}"
               class="btn btn-primary">

                فاتورة جديدة

            </a>

            <a href="{{ route('invoices.index') }}"
               class="btn btn-secondary">

                رجوع

            </a>

        </div>

    </div>

    <div class="card-body">

        <div class="row mb-4">

            <div class="col-md-6">

                <div class="border rounded p-3 bg-light h-100">

                    <h5 class="mb-3">

                        بيانات العميل

                    </h5>

                    <div>

                        <strong>

                            اسم العميل:

                        </strong>

                        {{ $invoice->customer_name }}

                    </div>

                </div>

            </div>

            <div class="col-md-6 mt-3 mt-md-0">

                <div class="border rounded p-3 bg-light h-100">

                    <h5 class="mb-3">

                        معلومات الفاتورة

                    </h5>

                    <div>

                        <strong>

                            رقم الفاتورة:

                        </strong>

                        {{ $invoice->invoice_number }}

                    </div>

                    <div class="mt-2">

                        <strong>

                            التاريخ:

                        </strong>

                        {{ $invoice->invoice_date }}

                    </div>

                </div>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>
                            الصنف
                        </th>

                        <th>
                            الكمية
                        </th>

                        <th>
                            السعر
                        </th>

                        <th>
                            الإجمالي
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($invoice->items as $item)

                        <tr>

                            <td>

                                {{ $item->item_name }}

                            </td>

                            <td>

                                {{ $item->quantity }}

                            </td>

                            <td>

                                {{ number_format($item->price, 2) }}

                            </td>

                            <td class="fw-bold text-success">

                                {{ number_format($item->total, 2) }}

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="row justify-content-end mt-4">

            <div class="col-md-4">

                <div class="card border-0 bg-success text-white">

                    <div class="card-body text-center">

                        <h5>

                            الإجمالي الكلي

                        </h5>

                        <h2 class="fw-bold mb-0">

                            {{ number_format($invoice->total_amount, 2) }}

                        </h2>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection