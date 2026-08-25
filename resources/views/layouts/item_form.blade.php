    @if ($errors -> any())
        <div class="error-block">
            <ul>
                @foreach ($errors -> all() as $err)
                    <li> {{ $err }} </li>
                @endforeach
            </ul>
        </div>
    @endif

    <h1 class="form-title">@yield('buttons')</h1>
    <form class="item-form" id="item-form" action = "@yield('route')" method="POST" enctype="multipart/form-data"
    x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
        @csrf
        <label class="form-label" for="image">Image</label>
        <input class="form-input form-input-file" type="file" placeholder="Input image" name ="image" id="image" value="{{ old('image', optional($item)->image) }}">
        <label class="form-label" for="name">Name</label>
        <input class="form-input" type="text" placeholder="Input name" name ="name" id="name" value="{{ old('name', optional($item)->name) }}">
        <label class="form-label" for="description">Description</label>
        <input class="form-input" type="text" placeholder="Input description" name ="description" id="description" value="{{ old('description', optional($item)->description)}}">
        <label class="form-label" for="price">Price</label>
        <input class="form-input" type="number" placeholder="Input price" name ="price" id="price"  value="{{ old('price', optional($item)->price)}}">    
        <label class="form-label" for="stock">Stock</label>
        <input class="form-input" type="number" placeholder="Input stock" name ="stock" id="stock"  value="{{ old('stock', optional($item)->stock)}}">

        <select class="form-select" name="category_id">
            @foreach ($categories as $category)
                <option value = {{$category->id}} @selected(old('category_id', $item->category_id ?? null) == $category->id)> {{ $category->name}} </option>           
            @endforeach
        </select>

        <button class="btn btn-primary" type="submit">@yield('button')</button>
    </form>