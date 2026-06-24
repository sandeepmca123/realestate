<x-app-layout>
<div class="min-h-screen bg-[#f8fafc] py-2 px-6">

    <div class="max-w-4xl mx-auto text-center mb-16">
        <h1 class="mt-6 text-5xl font-bold text-gray-900">
            Choose Your Perfect Package
        </h1>

        <p class="mt-4 text-lg text-gray-500 mx-auto">
            Flexible plans designed for real estate professionals.
            Start listing properties and grow your business faster.
        </p>
    </div>

    <!-- PRICING CARDS -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($packages as $package)

            <div class="relative bg-white rounded-[32px] border border-gray-200 overflow-hidden transition-all duration-300 hover:-translate-y-3 hover:shadow-2xl
                {{ $loop->index == 1 ? 'ring-2 ring-sky-500 scale-105 shadow-2xl' : 'shadow-lg' }}">

                @if($loop->index == 1)
                    <div class="absolute top-5 right-5 z-20">
                        <span class="px-4 py-2 bg-sky-500 text-white rounded-full text-xs font-bold uppercase tracking-wide">
                            Most Popular
                        </span>
                    </div>
                @endif

                <!-- TOP -->
                <div class="p-8">
                    <h2 class="text-2xl font-bold text-gray-900">
                        {{ $package->name }}
                    </h2>

                    <p class="text-gray-500 mt-3 min-h-[50px]">
                        {{ $package->description }}
                    </p>

                    <div class="mt-8">
                        <div class="flex items-end justify-center gap-1">
                            <span class="text-5xl font-extrabold text-gray-900">
                                ₹{{ $package->price }}
                            </span>

                            <span class="text-gray-500 mb-2">
                                /plan
                            </span>
                        </div>
                    </div>
                </div>

                <!-- FEATURES -->
                <div class="px-8 pb-8">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                ✓
                            </div>

                            <span class="text-gray-700">
                                {{ $package->listing_limit }} Property Listings
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                ✓
                            </div>

                            <span class="text-gray-700">
                                {{ $package->duration_days }} Days Validity
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                ✓
                            </div>

                            <span class="text-gray-700">
                                Property Badge
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                ✓
                            </div>

                            <span class="text-gray-700">
                                Priority Listing Placement
                            </span>
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <button class="stripe-pay-btn mt-10 w-full py-4 rounded-2xl font-semibold transition-all duration-300
                        {{ $loop->index == 1 ? 'bg-sky-500 hover:bg-sky-600 text-white' : 'bg-gray-900 hover:bg-black text-white'}}" data-id="{{ $package->id }}">
                        Select Package
                    </button>

                    <p class="text-center text-xs text-gray-400 mt-4">
                        Secure checkout powered by Stripe
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>

<script>
    document.querySelectorAll('.stripe-pay-btn').forEach(button => {
        button.addEventListener('click', function () {

            let packageId = this.getAttribute('data-id');

            this.innerText = "Processing...";

            fetch("/agent/stripe/checkout", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    package_id: packageId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.url) {
                    window.location.href = data.url;
                }
            })
            .catch(err => {
                alert("Payment init failed");
                console.log(err);
            });

        });
    });
</script>
</x-app-layout>