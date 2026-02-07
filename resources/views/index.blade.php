<a href="{{ route('setLocale', 'en') }}" class="btn btn-primary">EN</a>
<a href="{{ route('setLocale', 'ar') }}" class="btn btn-success">AR</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>@lang('fields.name')</th>
            <th>@lang('fields.description')</th>
            <th>@lang('fields.price')</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->getTranslation('name',app()->getLocale()) }}</td>
                <td>{{$product->getTranslation('description',app()->getLocale()) }}</td>
                <td>{{$product->price}}</td>
            </tr>
        @endforeach
    </tbody>
</table>
