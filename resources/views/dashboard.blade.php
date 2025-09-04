<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}


                    <h1>
                        Products List  /   <a href="{{ route('products.create') }}">Create Product</a>
                    </h1>

                    @if(session()->has('success'))
                        <div style="background-color: greenyellow; padding: 10px">
                            {{session()->get('success')}}
                        </div>
                    @endif

                    <table border="1" style="border: 1px; border-color: black" class="table table-bordered w-100">
                        <thead>
                        <th>
                            ID
                        </th>
                        <th>
                            Title
                        </th>

                        <th>
                            Description
                        </th>
                        <th>
                            Price
                        </th>
                        <th>
                            Image
                        </th>
                        <th>
                            Catgeories
                        </th>
                        </thead>
                        <tbody>

                        @foreach($products as $product)

                            <tr>
                                <td>
                                    {{ $product->id }}
                                </td>
                                <td>
                                    {{ $product->title_ar }} - {{ $product->title_en }}
                                </td>
                                <td>
                                    {{ $product->description_ar }} - {{ $product->description_en }}
                                </td>
                                <td>
                                    {{ $product->price }}
                                </td>
                                <td>
                                    <img src="{{asset('/storage/' . $product->image_url ) }}"
                                         onerror="this.src='{{asset('images/default.jpg')}}'" />

                                <td>
                                    @forelse($product->categories as $category)

                                        {{ $category->name }} ,


                                    @empty

                                        No categories attached

                                    @endforelse
                                </td>
                                <td>
                                    <a href="{{route('products.edit', $product->id)}}" class="btn btn-warning">
                                        Edit
                                    </a>
                                    <a href="{{route('products.delete', $product->id)}}" style="background-color: red;color: white;padding: 2px">
                                        Delete
                                    </a>

                                </td>
                            </tr>


                        @endforeach


                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
