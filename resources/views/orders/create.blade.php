<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Order/Create
            </h2>
            <a href="{{ route('orders.index') }}" class="bg-slate-700 text-white rounded-md px-5 py-3">Back</a> 
        </div>
    </x-slot>

<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div>
                            <div class="my-3">

                                <div class="div-3">
                                    <label for="" class="text-lg font-medium mr-5">Customer Name</label>
                                    <input type="text" class="border-gray-300 shadow-sm w-1/2 rounded-lg" placeholder="Enter customer name" 
                                            name="customer_name" value="{{ old('customer_name') }}">
                                </div>

                                <div class="div-3 mt-4 mb-4">
                                    <label for="" class="text-lg font-medium mr-5">Address</label>
                                    <input type="text" name="address" class="border-gray-300 shadow-sm w-1/2 rounded-lg">
                                </div>

                                <div class="mb-3 mt-4 mb-4">
                                    <label class="mr-5">Order Date</label>
                                    <input type="date" name="order_date" class="border-gray-300 shadow-sm w-1/2 rounded-lg ">
                                </div>

                                <div class="mb-3 mt-4 mb-4">
                                    <label class="mr-5"><strong>Products</strong></label>

                                    @foreach ($products as $product)
                                            <div class="form-check">
                                            <input class="form-check-input product-checkbox " placeholder="Select Products"
                                                type="checkbox"
                                                name="products[]"
                                                value="{{ $product->id }}"
                                                data-price="{{ $product->price }}">

                                            <label class="form-check-label">
                                                {{ $product->name }} (৳ {{ $product->price }})
                                            </label>
                                        </div>
                                    @endforeach

                                </div>

                                <div class="mb-3 mt-4 mb-4">
                                    <label class="mr-5">Total Amount</label>
                                    <input type="number" name="total_amount"
                                        id="total_amount"
                                        class="border-gray-300 shadow-sm w-1/2 rounded-lg "
                                        readonly>
                                </div>
                            
                                
                                @error('name')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <button class="bg-slate-700 text-white rounded-md px-5 py-3" type="submit" id="submitBtn">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

     <script>
        document.addEventListener('DOMContentLoaded', function () {

            let checkboxes = document.querySelectorAll('.product-checkbox');
            let totalInput = document.getElementById('total_amount');

            function calculateTotal() {
                let total = 0;

                checkboxes.forEach(function (checkbox) {
                    if (checkbox.checked) {
                        total += parseFloat(checkbox.dataset.price);
                    }
                });

                totalInput.value = total.toFixed(2);
            }

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', calculateTotal);
            });

        });


        const btn = document.getElementById("submitBtn");
        const form = document.getElementById("myFrom");

        form.addEventListener("submit", function(e){
            btn.setAttribute("disable", true);
        });

    </script>
 </x-app-layout>  



{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center">Create Order</h2>

    <form method="POST" action="{{ route('orders.store') }}" id="myFrom">
        @csrf

        <div class="mb-3">
            <label>Customer Name</label>
            <input type="text" name="customer_name" class="form-control">
        </div>
          
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control">
        </div>

        <div class="mb-3">
            <label>Order Date</label>
            <input type="date" name="order_date" class="form-control">
        </div>

        <div class="mb-3">
            <label><strong>Products</strong></label>

            @foreach ($products as $product)
                <div class="form-check">
                            <input class="form-check-input product-checkbox"
                                type="checkbox"
                                name="products[]"
                                value="{{ $product->id }}"
                                data-price="{{ $product->price }}">

                            <label class="form-check-label">
                                {{ $product->name }} (৳ {{ $product->price }})
                            </label>
                        </div>
                    @endforeach
        </div>

        <div class="mb-3">
            <label>Total Amount</label>
            <input type="number" name="total_amount"
                id="total_amount"
                class="form-control"
                readonly>
        </div>



        <button class="btn btn-success" id="submitBtn">Save</button>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    let checkboxes = document.querySelectorAll('.product-checkbox');
    let totalInput = document.getElementById('total_amount');

    function calculateTotal() {
        let total = 0;

        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) {
                total += parseFloat(checkbox.dataset.price);
            }
        });

        totalInput.value = total.toFixed(2);
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', calculateTotal);
    });

});


const btn = document.getElementById("submitBtn");
const form = document.getElementById("myFrom");

form.addEventListener("submit", function(e){
    btn.setAttribute("disable", true);
});

</script>

@endsection --}}
