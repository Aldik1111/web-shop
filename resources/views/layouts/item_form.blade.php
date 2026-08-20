    @if ($errors -> any())
        <div class="error-block">
            <ul>
                @foreach ($errors -> all() as $err)
                    <li> {{ $err }} </li>
                @endforeach
            </ul>
        </div>
    @endif

    <h1>@yield('buttons')</h1>
    <form action = "@yield('route')" method="POST" enctype="multipart/form-data"
    x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
        @csrf
        <label for="image">Image</label>
        <input type="file" placeholder="Input image" name ="image" id="image" value="{{ old('image', optional($item)->image) }}">
        <label for="name">Name</label>
        <input type="text" placeholder="Input name" name ="name" id="name" value="{{ old('name', optional($item)->name) }}">
        <label for="description">Description</label>
        <input type="text" placeholder="Input description" name ="description" id="description" value="{{ old('description', optional($item)->description)}}">
        <label for="price">Price</label>
        <input type="number" placeholder="Input price" name ="price" id="price"  value="{{ old('description', optional($item)->price)}}">    
        <label for="stock">Stock</label>
        <input type="number" placeholder="Input stock" name ="stock" id="stock"  value="{{ old('description', optional($item)->stock)}}">

        <select name="category_id">
            @foreach ($categories as $category)
                <option value = {{$category->id}}> {{ $category->name}} </option>           
            @endforeach
        </select>

        <button type="submit">@yield('button')</button>
    </form>