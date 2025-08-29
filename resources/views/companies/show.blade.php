@extends("layouts.app")

@section("content")
<div class="container mx-auto p-6">
    @if(session('message'))
        <div class="alert alert-{{ session('alert-type', 'info') }} p-4 mb-4 rounded-md">
            <strong>{{ session('message') }}</strong>
        </div>
    @endif
    <!-- Company Information -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h1 class="text-4xl font-semibold text-gray-800 mb-4">{{ $company->name }}</h1>
        
        <div class="space-y-2 mb-4">
            <p class="text-lg text-gray-600"><strong>Slug:</strong> {{ $company->slug }}</p>
            <p class="text-lg text-gray-600"><strong>Identifiers:</strong> {{ $company->identifiers ?? 'N/A' }}</p>
            <p class="text-lg text-gray-600"><strong>Address:</strong> {{ $company->address }}</p>
        </div>
    </div>

    <!-- Reports Section -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-3xl font-medium text-gray-800 mb-4">Reports</h3>

        @if($reports->isEmpty())
            <p class="text-gray-500">No reports available for this company.</p>
        @else
            <div class="space-y-4">
                @foreach($reports as $report)
                    <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg shadow-md">
                        <div class="flex flex-col">
                            <span class="text-lg font-medium text-gray-800">{{ $report->name }}</span>
                            <span class="text-sm text-gray-500">${{ number_format($report->amount, 2) }}</span>
                        </div>
                        
                        <form action="{{ route('cart.add', ['database' => request()->route('database'), 'reportId' => $report->id]) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
