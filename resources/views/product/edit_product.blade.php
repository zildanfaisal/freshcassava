<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <form action="/update_product/{{ $data->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="InputPicture" class="form-label">Picture</label>
                <img src="{{ asset('product-images/'.$data->picture) }}" alt="" style="width: 300px;" class="mb-2">
                <input type="file" class="form-control" id="picture" name="picture">
            </div>
            <div class="mb-3">
                <label for="InputTitle" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ $data->title }}">
            </div>
            <div class="mb-3">
                <label for="InputText" class="form-label">Text</label>
                <input type="text" class="form-control" id="text" name="text" value="{{ $data->text }}">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</x-app-layout>
