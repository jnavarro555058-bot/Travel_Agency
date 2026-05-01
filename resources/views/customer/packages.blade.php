<x-app-layout>
    <h1>Available Packages</h1>

    @foreach($packages as $package)
        <div style="border:1px solid black; margin:10px; padding:10px;">
            <h3>{{ $package->name }}</h3>
            <p>{{ $package->destination }}</p>
            <p>Price: {{ $package->price }}</p>

            <form method="POST" action="{{ route('customer.bookings.store') }}">
                @csrf
                <input type="hidden" name="package_id" value="{{ $package->id }}">
                <input type="date" name="booking_date">
                <button type="submit">Book</button>
            </form>
        </div>
    @endforeach
</x-app-layout>