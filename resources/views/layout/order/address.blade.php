<x-layouts.shop :title="__('Delivery Address')" body-class="font-sans bg-gray-50">
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-5xl mx-auto mb-16">
            @include('layout.order.partials.steps', ['current' => 1])

            {{-- Address Form --}}
            <form action="{{ route('address.store') }}" method="POST" class="bg-white shadow-xs rounded-lg overflow-hidden">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        {{-- Personal Information --}}
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 mb-6">{{ __('Personal Information') }}</h2>
                            <div class="space-y-6">
                                {{-- First Name --}}
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">{{ __('First Name') }}</label>
                                    <input 
                                        type="text" 
                                        id="name" 
                                        name="first_name"
                                        autocomplete="given-name"
                                        value="{{ old('first_name', $contact['first_name'] ?? null) }}"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-xs focus:outline-hidden focus:ring-indigo-500 focus:border-indigo-500 @error('first_name') border-red-500 @enderror"
                                    >
                                    @error('first_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Last Name --}}
                                <div>
                                    <label for="surname" class="block text-sm font-medium text-gray-700">{{ __('Last Name') }}</label>
                                    <input 
                                        type="text" 
                                        id="surname" 
                                        name="last_name"
                                        autocomplete="family-name"
                                        value="{{ old('last_name', $contact['last_name'] ?? null) }}"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-xs focus:outline-hidden focus:ring-indigo-500 focus:border-indigo-500 @error('last_name') border-red-500 @enderror"
                                    >
                                    @error('last_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Phone --}}
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('Phone') }}</label>
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        name="phone_number"
                                        inputmode="tel"
                                        autocomplete="tel"
                                        pattern="\+?[0-9][0-9 \(\)\/.\-]{5,23}"
                                        title="{{ __('Enter a phone number with 7 to 15 digits, e.g. +421 900 123 456.') }}"
                                        value="{{ old('phone_number', $contact['phone_number'] ?? null) }}"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-xs focus:outline-hidden focus:ring-indigo-500 focus:border-indigo-500 @error('phone_number') border-red-500 @enderror"
                                    >
                                    @error('phone_number')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email"
                                        autocomplete="email"
                                        value="{{ old('email', $contact['email'] ?? null) }}"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-xs focus:outline-hidden focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-500 @enderror"
                                    >
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Shipping Information --}}
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 mb-6">{{ __('Shipping Information') }}</h2>
                            <div class="space-y-6">
                                {{-- Street --}}
                                <div>
                                    <label for="street" class="block text-sm font-medium text-gray-700">{{ __('Street') }}</label>
                                    <input 
                                        type="text" 
                                        id="street" 
                                        name="street"
                                        autocomplete="address-line1"
                                        value="{{ old('street', $contact['street'] ?? null) }}"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-xs focus:outline-hidden focus:ring-indigo-500 focus:border-indigo-500 @error('street') border-red-500 @enderror"
                                    >
                                    @error('street')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Street Number --}}
                                <div>
                                    <label for="streetNumber" class="block text-sm font-medium text-gray-700">{{ __('Street Number') }}</label>
                                    <input 
                                        type="text" 
                                        id="streetNumber" 
                                        name="descriptive_number"
                                        autocomplete="address-line2"
                                        value="{{ old('descriptive_number', $contact['descriptive_number'] ?? null) }}"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-xs focus:outline-hidden focus:ring-indigo-500 focus:border-indigo-500 @error('descriptive_number') border-red-500 @enderror"
                                    >
                                    @error('descriptive_number')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- City --}}
                                <div>
                                    <label for="city" class="block text-sm font-medium text-gray-700">{{ __('City') }}</label>
                                    <input 
                                        type="text" 
                                        id="city" 
                                        name="city"
                                        autocomplete="address-level2"
                                        value="{{ old('city', $contact['city'] ?? null) }}"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-xs focus:outline-hidden focus:ring-indigo-500 focus:border-indigo-500 @error('city') border-red-500 @enderror"
                                    >
                                    @error('city')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Country --}}
                                <div>
                                    <label for="country" class="block text-sm font-medium text-gray-700">{{ __('Country') }}</label>
                                    <div class="mt-1">
                                        <x-country-select id="country" name="country" autocomplete="country-name" required
                                                          :value="old('country', $contact['country'] ?? null)" :invalid="$errors->has('country')"/>
                                    </div>
                                    @error('country')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @include('layout.order.partials.errors')

                @include('layout.order.partials.buttons', [
                    'back' => route('cart'), 'backLabel' => __('Back to Cart'), 'nextLabel' => __('Continue to Shipping'),
                ])
            </form>
        </div>
    </main>
</x-layouts.shop>
