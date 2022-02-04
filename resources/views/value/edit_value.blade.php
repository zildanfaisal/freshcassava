<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Value') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <form action="/update_value/{{ $data->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="InputTitle" class="form-label">Title</label>
                <input type="text" class="form-control" id="InputTitle" name="title" value="{{ $data->title }}">
            </div>
            <div class="mb-3">
                <label for="InputText" class="form-label">Text</label>
                <textarea class="form-control" id="InputText" rows="3" name="text">{{ $data->text }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</x-app-layout>
