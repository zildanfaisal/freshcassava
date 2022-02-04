<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Header --}}
    <div class="container mt-4">
        <h2 class="font-semibold">
            Header
        </h2>
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Text</th>
                        <th scope="col">Image</th>
                    </tr>
                </thead>

                <body>
                    @foreach ($header as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->text }}</td>
                        <td>
                            <img src="{{ asset('header-images/'.$item->bg_img) }}" alt="" style="width: 300px;">
                        </td>
                    </tr>
                    @endforeach
                </body>
            </table>
        </div>
    </div>

    {{-- About --}}
    <div class="container mt-2">
        <h2 class="font-semibold">
            About
        </h2>
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Text</th>
                        <th scope="col">Image</th>
                    </tr>
                </thead>

                <body>
                    @foreach ($about as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->text }}</td>
                        <td>
                            <img src="{{ asset('about-images/'.$item->picture) }}" alt="" style="width: 300px;">
                        </td>
                    </tr>
                    @endforeach
                </body>
            </table>
        </div>
    </div>

    {{-- Value --}}
    <div class="container mt-2">
        <h2 class="font-semibold">
            Value
        </h2>
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Title</th>
                        <th scope="col">Text</th>
                    </tr>
                </thead>

                <body>
                    @foreach ($value as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->text }}</td>
                    </tr>
                    @endforeach
                </body>
            </table>
        </div>
    </div>

    {{-- Product --}}
    <div class="container mt-2">
        <h2 class="font-semibold">
            Product
        </h2>
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Image</th>
                        <th scope="col">Title</th>
                        <th scope="col">Text</th>
                        <th scope="col">Text Detail</th>
                    </tr>
                </thead>

                <body>
                    <?php $i = 1; ?>
                    @foreach ($product as $item)
                    <tr>
                        <td>{{ $i }}</td>
                        <td>
                            <img src="{{ asset('product-images/'.$item->picture) }}" alt="" style="width: 300px;">
                        </td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->text }}</td>
                        <td>{{ $item->text_detail }}</td>
                    </tr>
                    <?php $i++; ?>
                    @endforeach
                </body>
            </table>
        </div>
    </div>

    {{-- Team --}}
    <div class="container mt-2">
        <h2 class="font-semibold">
            Team
        </h2>
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Image</th>
                        <th scope="col">Name</th>
                        <th scope="col">Text</th>
                    </tr>
                </thead>

                <body>
                    @foreach ($team as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>
                            <img src="{{ asset('team-images/'.$item->picture) }}" alt="" style="width: 300px;">
                        </td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->text }}</td>
                    </tr>
                    @endforeach
                </body>
            </table>
        </div>
    </div>

    {{-- Footer --}}
    <div class="container mt-2">
        <h2 class="font-semibold">
            Footer
        </h2>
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
                    </tr>
                </thead>

                <body>
                    @foreach ($footer as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->address }}</td>
                        <td>{{ $item->fb }}</td>
                        <td>{{ $item->ig }}</td>
                        <td>{{ $item->lk }}</td>
                        <td>{{ $item->wa }}</td>
                    </tr>
                    @endforeach
                </body>
            </table>
        </div>
    </div>
</x-app-layout>
