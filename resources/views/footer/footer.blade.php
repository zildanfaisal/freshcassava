<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Footer') }}
        </h2>
    </x-slot>
    <div class="container mt-5">
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Address</th>
                        <th scope="col">Facebook</th>
                        <th scope="col">Instagram</th>
                        <th scope="col">LinkedIn</th>
                        <th scope="col">WhatsApp</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <body>
                    @foreach ($data as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->address }}</td>
                        <td>{{ $item->fb }}</td>
                        <td>{{ $item->ig }}</td>
                        <td>{{ $item->lk }}</td>
                        <td>{{ $item->wa }}</td>
                        <td>
                            <a href="footer/edit_footer/{{ $item->id }}" class="btn btn-primary">
                                Update
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </body>
            </table>
        </div>
    </div>
</x-app-layout>
