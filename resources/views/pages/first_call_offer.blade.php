@extends('../layout/' . $layout)

@section('subhead')
    <title>Manage First Call Offers</title>
@endsection

@section('subcontent')
    {{-- Loader ko remove ya hide karne ke liye --}}
    <div class="loader" style="display: none;"></div>

    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Manage First Call Offers</h2>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">
        @foreach($offers as $offer)
            <div class="intro-y col-span-12 lg:col-span-6">
                <div class="intro-y box p-5">
                    <form action="{{ route('updateFirstCallOffer') }}" method="POST">
                        @csrf
                        <div class="flex items-center border-b border-slate-200 pb-3 mb-4">
                            <div class="font-bold text-base text-primary">Offer #{{ $offer->id }}</div>
                            <div class="ml-auto text-slate-500 text-xs font-medium">{{ $offer->minutes }} Min Plan</div>
                        </div>

                        <input type="hidden" name="id" value="{{ $offer->id }}">

                        <div class="mt-3">
                            <label class="form-label font-semibold text-slate-700">Offer Price (₹)</label>

                            <input name="price" type="number" step="1" min="1" class="form-control w-full"
                                value="{{ $offer->price }}" required>
                        </div>

                        <div class="mt-3">
                            <label class="form-label font-semibold text-slate-700">Duration (Minutes)</label>
                            <input name="minutes" type="number" class="form-control w-full bg-slate-100 cursor-not-allowed"
                                value="{{ $offer->minutes }}" readonly>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div class="p-2 bg-slate-50 rounded border">
                                <label class="form-label text-xs font-bold text-slate-500">Astro Share (%)</label>
                                <div class="input-group">
                                    <input name="astrologer_percent" type="number" step="1" min="0" max="100"
                                        class="form-control" value="{{ $offer->astrologer_percent }}" required>
                                    <div class="input-group-text">%</div>
                                </div>
                            </div>
                            <div class="p-2 bg-slate-50 rounded border">
                                <label class="form-label text-xs font-bold text-slate-500">Admin Share (%)</label>
                                <div class="input-group">
                                    <input name="admin_percent" type="number" step="1" min="0" max="100" class="form-control"
                                        value="{{ $offer->admin_percent }}" required>
                                    <div class="input-group-text">%</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 text-right">
                            <button type="submit" class="btn btn-primary w-32 shadow-md font-bold">SAVE OFFER
                                #{{ $offer->id }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('script')
    <script>
        $(window).on('load', function () {
            $('.loader').fadeOut();
        })

        // Extra Safety: Mouse wheel se scroll karke value change hona band karne ke liye
        $('input[type=number]').on('wheel', function (e) {
            $(this).blur();
        });
    </script>
@endsection