<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h1>
                        Products Create
                    </h1>

                    @if(session()->has('error'))
                        <div class="alert-danger alert">
                            {{session()->get('error')}}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data">

                        @csrf

                        <div class="row">
                            <input class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="title_ar" placeholder="Title in arabic">
                            @error('title_ar')
                            <p style="color: red">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                        <div class="row">

                        <input class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="title_en" placeholder="Title in english">
                            @error('title_en')
                            <p style="color: red">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                        <div class="row">

                        <textarea class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="description_ar" placeholder="Description in arabic"></textarea>

                        </div>
                        <div class="row">

                        <textarea class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="description_en" placeholder="Description in english"></textarea>

                        </div>
                        <div class="row">

                        <input type="number" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="discount" placeholder="Discount">

                        </div>
                        <div class="row">

                        <input class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="quantity" placeholder="Quantity">

                        </div>
                        <div class="row">

                        <input class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="price" placeholder="Price">

                        </div>
                        <div class="row">

                        <label>
                            Status
                        </label>
                        <select name="status">
                            <option value="active">
                                Active
                            </option>
                            <option value="inactive">
                                Inactive
                            </option>
                        </select>



                        </div>

                        <div class="row">
                            <img/>
                            <label>
                                Upload Product Image
                            </label>
                            <input class="form-control" type="file" name="image" />
                        </div>


                        <div class="row">

                            @foreach($categories as $category)

                                <div class=" col-3">


                                    <input  type="checkbox" class="form-checkbox" name="categories[]" value="{{$category->id}}">

                                    {{$category->name}}
                                </div>

                            @endforeach

                        </div>

                        <button class="btn btn-success">
                            Submit
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
