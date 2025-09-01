@extends('admin.layout.layout')
@section('admin-content')
    <div class="right_col" role="main">
        <div class="">
            <div class="w-100">
                <div class="">
                    <h3>Users </h3>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 col-sm-12 ">
                    <div class="x_panel">

                        <div class="x_content">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card-box table-responsive">
                                        <table id="datatable-buttons" class="table table-striped table-bordered"
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Title</th>
                                                    <th>Category</th>
                                                    <th>Subcategory</th>
                                                    <th>Description</th>
                                                    <th>Price</th>
                                                    <th>Dis. Price</th>
                                                    <th>Image</th>
                                                    <th>Slug</th>
                                                    <th>Created At</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($products as $key => $product)
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $product->title }}</td>
                                                        <td>{{ $product->category_name }}</td>
                                                        <td>{{ $product->subcategory_name }}</td>
                                                        <td>{{ $product->description }}</td>
                                                        <td>{{ $product->price }}</td>
                                                        <td>{{ $product->d_price }}</td>
                                                        <td>
                                                            <img src="{{ asset($product->image) }}"
                                                                alt="{{ $product->title }}" width="50px" height="50px">
                                                        </td>
                                                        <td>{{ $product->slug }}</td>
                                                        <td>{{ $product->created_at }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
