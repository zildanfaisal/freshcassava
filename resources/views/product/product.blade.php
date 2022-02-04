<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <a href="product/create_product" class="btn btn-success mb-2">
            Create
        </a>
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Image</th>
                        <th scope="col">Title</th>
                        <th scope="col">Text</th>
                        <th scope="col">Text Detail</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <body>
                    <?php $i = 1; ?>
                    @foreach ($data as $item)
                    <tr>
                        <td scope="row">{{ $i }}</td>
                        <td>
                            <img src="{{ asset('product-images/'.$item->picture) }}" alt="" style="width: 300px;">
                        </td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->text }}</td>
                        <td>{{ $item->text_detail }}</td>
                        <td>
                            <a href="product/edit_product/{{ $item->id }}" class="btn btn-primary">
                                Update
                            </a>
                            <a href="/delete_product/{{ $item->id }}" class="btn btn-danger">
                                Delete
                            </a>
                        </td>
                    </tr>
                    <?php $i++; ?>
                    @endforeach
                </body>
            </table>
        </div>
    </div>
</x-app-layout>
