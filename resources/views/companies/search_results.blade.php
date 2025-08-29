@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Search Results</h2>

    <!-- Search Form -->
    <form method="GET" action="{{ route('company.search') }}" class="mb-4 flex gap-4 items-center">
        <input type="text" name="query" class="p-2 border rounded" placeholder="Search by Name or Registration Number" value="{{ request()->input('query') }}">
        <button type="submit" class="bg-blue-500 text-white p-2 rounded hover:bg-blue-600 transition">Search</button>
    </form>

    @if($results->isNotEmpty())
        <div class="overflow-x-auto bg-white shadow-md rounded-lg p-4">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 border-b">#</th>
                        <th class="py-2 px-4 border-b">Company Name</th>
                        <th class="py-2 px-4 border-b">Country</th>
                        <th class="py-2 px-4 border-b">Registration Number</th>
                        <th class="py-2 px-4 border-b">Address</th>
                        <th class="py-2 px-4 border-b">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $index => $company)
                        <tr class="{{ (int)$index % 2 == 0 ? 'bg-gray-50' : '' }}">
                            <td class="py-2 px-4 border-b">{{ $index + 1 }}</td>
                            <td class="py-2 px-4 border-b font-medium">{{ $company->name }}</td>
                            <td class="py-2 px-4 border-b">{{ $company->connection == 'mysql_sg' ? 'Singapore' : 'Mexico' }}</td>
                            <td class="py-2 px-4 border-b">{{ $company->registration_number ?? '-' }}</td>
                            <td class="py-2 px-4 border-b">{{ $company->address ?? '-' }}</td>
                            <td class="py-2 px-4 border-b">
                                <a href="{{ route('company.show', ['database' => $company->connection, 'id' => $company->id]) }}" class="text-blue-500 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $companies->links() }}
            {{-- {{ $paginatedResults->links('pagination::tailwind') }} --}}
        </div>
    @else
        <p class="text-gray-500">No companies found.</p>
    @endif
@endsection
