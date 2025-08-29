@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-semibold mb-6">Your Cart</h1>

    @if($cartWithReports->isNotEmpty())
        <div class="bg-white shadow-lg rounded-lg p-6">
            <table class="min-w-full table-auto border-separate border-spacing-2">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Report Name</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Price</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartWithReports as $item)
                        <tr class="border-b border-gray-200">
                            <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $item['report']->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">${{ number_format($item['cart_item']->amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <!-- Link to remove item from cart -->
                                <form action="{{ route('cart.remove', ['id' => $item['cart_item']->report_id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Price -->
        <div class="mt-6 flex justify-between items-center bg-white p-6 shadow-md rounded-lg">
            <span class="text-xl font-semibold text-gray-800">Total:</span>
            <span class="text-xl font-bold text-gray-800">${{ number_format($totalPrice, 2) }}</span>
        </div>
    @else
        <p>Your cart is empty.</p>
    @endif
</div>
@endsection
