<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Footer') }}
        </h2>
    </x-slot>
    <div class="container mt-5">
        <form action="/update_footer/{{ $data->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="InputAddress" class="form-label">Address</label>
                <input type="text" class="form-control" id="InputAddress" name="address" value="{{ $data->address }}">
            </div>
            <div class="mb-3">
                <label for="InputFacebook" class="form-label">Facebook</label>
                <input type="text" class="form-control" id="InputFacebook" name="fb" value="{{ $data->fb }}">
            </div>
            <div class="mb-3">
                <label for="InputInstagram" class="form-label">Instagram</label>
                <input type="text" class="form-control" id="InputInstagram" name="ig" value="{{ $data->ig }}">
            </div>
            <div class="mb-3">
                <label for="InputLinkedIn" class="form-label">LinkedIn</label>
                <input type="text" class="form-control" id="InputLinkedIn" name="lk" value="{{ $data->lk }}">
            </div>
            <div class="mb-3">
                <label for="InputWhatsApp" class="form-label">WhatsApp</label>
                <input type="text" class="form-control" id="InputWhatsApp" name="wa" value="{{ $data->wa }}">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</x-app-layout>
