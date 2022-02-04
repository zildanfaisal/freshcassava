<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Header') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <form action="/update_header/{{ $data->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="InputText" class="form-label">Text</label>
                <input type="text" class="form-control" id="text" name="text" value="{{ $data->text }}">
            </div>
            <div class="mb-3">
                <label for="InputImg" class="form-label">Background Image</label>
                <img src="{{ asset('header-images/'.$data->bg_img) }}" alt="" style="width: 300px;" class="mb-2">
                <input type="file" class="form-control" id="bg_img" name="bg_img">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</x-app-layout>
