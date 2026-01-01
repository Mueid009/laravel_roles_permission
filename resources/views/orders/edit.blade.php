
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Permission/Edit
            </h2>
            <a href="{{ route('permissions.list') }}" class="bg-slate-700 text-white rounded-md px-5 py-3">Back</a> 
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('orders.update',$order->id) }}" method="POST" id="myFrom">
                        @csrf
                        @method('PUT')
                        <div>
                            <div class="mb-3">
                                <label>Customer Name</label>
                                <input type="text" name="customer_name"
                                    value="{{ old('customer',$order->customer_name) }}"
                                    class="form-control">

                                @error('name')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Address</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $order->address) }}">

                                @error('name')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Order Date</label>
                                <input type="date" name="order_date"
                                    value="{{ old('order_date',$order->order_date) }}"
                                    class="form-control">

                                @error('name')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label><strong>Products</strong></label>

                                @foreach ($products as $product)
                                    <div class="form-check">
                                        <input class="form-check-input product-checkbox"
                                            type="checkbox"
                                            name="products[]"
                                            value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                            {{ $order->products->contains($product->id) ? 'checked' : '' }}
                                            >

                                        <label class="form-check-label">
                                            {{ $product->name }} (৳ {{ $product->price }})
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mb-3">
                                <label>Total Amount</label>
                                <input type="number" 
                                    name="total_amount"
                                    id="total_amount"
                                    class="form-control" 
                                    value="{{ $order->total_amount }}"
                                    readonly>
                            </div>
                            <button class="bg-slate-700 text-white rounded-md px-5 py-3">Update</button>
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

        calculateTotal();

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
