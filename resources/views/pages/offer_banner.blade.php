@extends('../layout/' . $layout)

@section('subhead')
    <title>Manage Offer Banner</title>
@endsection

@section('subcontent')
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Manage Offer Banner</h2>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-8">
            <div class="intro-y box p-5">
                <form action="{{ route('updateOfferBanner') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mt-3">
                        <label class="form-label font-semibold">Current Banner</label>
                        <div class="mt-2">
                            @if($banner && $banner->banner_image)
                                {{-- Image path check kijiye aapke storage ke according --}}
                                <img src="{{ asset('public/storage/'.$banner->banner_image) }}" class="rounded-md border" style="width: 100%; max-height: 250px; object-fit: cover;">
                            @else
                                <div class="p-10 bg-slate-100 text-center rounded border-2 border-dashed">No Banner Uploaded</div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="form-label font-semibold">Upload New Banner Image</label>
                        <input name="banner_image" type="file" class="form-control w-full" required>
                        <div class="text-slate-500 text-xs mt-1">Recommended size: 1200x400 px (JPG, PNG, WEBP)</div>
                    </div>

                    <div class="mt-5 text-right">
                        <button type="submit" class="btn btn-primary w-40 shadow-md font-bold">UPDATE BANNER</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection