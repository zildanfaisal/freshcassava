<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Team') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Image</th>
                        <th scope="col">Name</th>
                        <th scope="col">Text</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <body>
                    @foreach ($data as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>
                            <img src="{{ asset('team-images/'.$item->picture) }}" alt="" style="width: 300px;">
                        </td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->text }}</td>
                        <td>
                            <a href="team/edit_team/{{ $item->id }}" class="btn btn-primary">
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