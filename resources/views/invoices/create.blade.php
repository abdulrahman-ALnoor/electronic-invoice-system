@extends('layouts.app')

@section('title', 'إنشاء فاتورة')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="mb-0">

            إنشاء فاتورة جديدة

        </h3>

    </div>

    <div class="card-body">

        <form action="{{ route('invoices.store') }}"
              method="POST">

            @csrf

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <label class="form-label">

                        اسم العميل

                    </label>

                    <input type="text"
                           name="customer_name"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-6">

                    <label class="form-label">

                        تاريخ الفاتورة

                    </label>

                    <input type="date"
                           name="invoice_date"
                           class="form-control"
                           required>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table align-middle"
                       id="itemsTable">

                    <thead>

                        <tr>

                            <th>
                                الصنف
                            </th>

                            <th width="150">
                                الكمية
                            </th>

                            <th width="150">
                                السعر
                            </th>

                            <th width="150">
                                الإجمالي
                            </th>

                            <th width="100">
                                حذف
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>

                                <input type="text"
                                       name="items[0][item_name]"
                                       class="form-control"
                                       required>

                            </td>

                            <td>

                                <input type="number"
                                       name="items[0][quantity]"
                                       class="form-control quantity"
                                       min="1"
                                       required>

                            </td>

                            <td>

                                <input type="number"
                                       step="0.01"
                                       name="items[0][price]"
                                       class="form-control price"
                                       min="0"
                                       required>

                            </td>

                            <td>

                                <input type="text"
                                       class="form-control total"
                                       readonly>

                            </td>

                            <td>

                                <button type="button"
                                        class="btn btn-danger remove-row">

                                    ×

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">

                <button type="button"
                        class="btn btn-primary"
                        id="addRow">

                    إضافة صنف

                </button>

            </div>

            <div class="row justify-content-end">

                <div class="col-md-4">

                    <label class="form-label fw-bold">

                        الإجمالي الكلي

                    </label>

                    <input type="text"
                           id="grandTotal"
                           class="form-control text-success fw-bold"
                           readonly>

                </div>

            </div>

            <div class="mt-4 d-flex flex-wrap gap-2">

                <button type="submit"
                        class="btn btn-success">

                    حفظ الفاتورة

                </button>

                <a href="{{ route('invoices.index') }}"
                   class="btn btn-secondary">

                    رجوع

                </a>

            </div>

        </form>

    </div>

</div>

<script>

    let index = 1;

    document.getElementById('addRow')
        .addEventListener('click', function () {

        let row = `

            <tr>

                <td>

                    <input type="text"
                           name="items[${index}][item_name]"
                           class="form-control"
                           required>

                </td>

                <td>

                    <input type="number"
                           name="items[${index}][quantity]"
                           class="form-control quantity"
                           min="1"
                           required>

                </td>

                <td>

                    <input type="number"
                           step="0.01"
                           name="items[${index}][price]"
                           class="form-control price"
                           min="0"
                           required>

                </td>

                <td>

                    <input type="text"
                           class="form-control total"
                           readonly>

                </td>

                <td>

                    <button type="button"
                            class="btn btn-danger remove-row">

                        ×

                    </button>

                </td>

            </tr>

        `;

        document.querySelector('#itemsTable tbody')
            .insertAdjacentHTML('beforeend', row);

        index++;
    });

    document.addEventListener('input', function (e) {

        if (
            e.target.classList.contains('quantity') ||
            e.target.classList.contains('price')
        ) {

            let row = e.target.closest('tr');

            let quantity =
                row.querySelector('.quantity').value || 0;

            let price =
                row.querySelector('.price').value || 0;

            let total = quantity * price;

            row.querySelector('.total').value =
                total.toFixed(2);

            calculateGrandTotal();
        }
    });

    function calculateGrandTotal()
    {
        let grandTotal = 0;

        document.querySelectorAll('.total')
            .forEach(function (input) {

            grandTotal += parseFloat(input.value) || 0;
        });

        document.getElementById('grandTotal').value =
            grandTotal.toFixed(2);
    }

    document.addEventListener('click', function (e) {

        if (e.target.classList.contains('remove-row')) {

            e.target.closest('tr').remove();

            calculateGrandTotal();
        }
    });

</script>

@endsection