<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <h1>English</h1>
    <div>
        <label>Name EN</label>
        <input type='text' name="name[en]" class="form-control">
    </div>
    <div>
        <label>Description EN</label>
        <input type="text" name="description[en]">
    </div>

    <h1>Arabic</h1>
    <div>
        <label>Name Ar</label>
        <input type="text" name="name[ar]" class="form-control">
    </div>
    <div>
        <label for="">Description Ar</label>
        <input type="text" name="description[ar]" class="form-control">
    </div>

    <div>
        <label for="price">Price</label>
        <input type='number' name="price" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary mt-3">Create Product</button>
</form>
