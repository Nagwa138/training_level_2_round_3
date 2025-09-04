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
                        Product Update, {{ $product->title_ar }} - {{ $product->title_en }}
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

                    <form method="post" action="{{ route('products.update' , $product->id) }}" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row">
                            <label>
                                Title Arabic
                            </label>
                            <input class="form-control" name="title_ar" value="{{ old('title_ar', $product->title_ar) }}" placeholder="Title in arabic">
                            @error('title_ar')
                            <p style="color: red">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                        <div class="row">

                        <input class="form-control" name="title_en" value="{{ old('title_en', $product->title_en) }}" placeholder="Title in english">
                            @error('title_en')
                            <p style="color: red">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                        <div class="row">


                        <textarea class="form-control" name="description_ar" placeholder="Description in arabic">{{ old('description_ar', $product->description_ar) }}</textarea>

                        </div>
                        <div class="row">

                        <textarea class="form-control" name="description_en" placeholder="Description in english">{{ old('description_en', $product->description_en) }}</textarea>

                        </div>
                        <div class="row">

                        <input type="number" class="form-control" name="discount" value="{{ old('discount', $product->discount) }}" placeholder="Discount">

                        </div>
                        <div class="row">

                        <input class="form-control" name="quantity" value="{{ old('quantity', $product->quantity) }}" placeholder="Quantity">

                        </div>
                        <div class="row">

                        <input class="form-control" name="price" value="{{ old('price', $product->price) }}" placeholder="Price">

                        </div>
                        <div class="row">

                        <label>
                            Status
                        </label>
                        <select name="status">
                            <option value="active" {{ $product->status == 'active' ? 'selected' : ''  }}>
                                Active
                            </option>
                            <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : ''  }}>
                                Inactive
                            </option>
                        </select>


                        </div>

                        <div class="row">
                            <label>
                                Upload Product Image
                            </label>
                                <img src="{{asset('/storage/' . $product->image_url ) }}"
                                     onerror="this.src='{{asset('images/default.jpg')}}'" />

                            <input class="form-control" type="file" name="image" />
                        </div>


                        <div class="row">

                            @foreach($categories as $category)

                                <div class=" col-3">

                                    <input  type="checkbox" class="form-checkbox" name="categories[]" value="{{$category->id}}"

                                            {{  $product->categories()->where('category_id', $category->id)->exists() ?  'checked' : '' }}
                                    >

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
