@extends('admin.layout.layout')
@section('admin-content')
    <div class="right_col" role="main">
        <div class="">
            <div class="row">
                <div class="col-md-12 col-sm-12 ">
                    <div class="x_panel">
                        <div class="">
                            <h2>Form Design</h2>

                        </div>
                        <div class="x_content">
                            <br />
                            <form method="post" action="{{ route('products.store') }}"
                                class="form-horizontal form-label-left" enctype="multipart/form-data">
                                @csrf
                                <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="first-name">Title
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input type="text" name="title" id="title" required="required"
                                            class="form-control ">
                                    </div>
                                </div>
                                <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="first-name">Sub
                                        Catgeory
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="mb-3">
                                            <select class="form-control" id="category" name="category_id">
                                                <option value="" disabled selected hidden>Select Category---</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="first-name">Sub
                                        Catgeory
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="mb-3">
                                            <select class="form-control" name="subcategory" id="subcategory">

                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="first-name">Description
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="mb-3">
                                            <textarea name="description" id="" cols="30" rows="5" class="form-control"></textarea>
                                        </div>

                                    </div>
                                </div>
                                <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="first-name">Image
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6">
                                        <input type="file" name="image" id="title" required="required"
                                            class="form-control ">
                                    </div>
                                </div>
                                <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="first-name">Price
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6">
                                        <input type="text" name="price" id="title" required="required"
                                            class="form-control ">
                                    </div>
                                </div>
                                <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="first-name">Discounted
                                        Price
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6">
                                        <input type="text" name="d_price" id="title" required="required"
                                            class="form-control ">
                                    </div>
                                </div>

                                <div class="item form-group">
                                    <div class="col-md-6 col-sm-6 offset-md-3">
                                        <button type="submit" name="submit" class="btn btn-dark w-25">Submit</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('loadSubCategory')
    <script>
        $('#category').on('change', function() {
            console.log('hello');
            var category_id = $(this).val();
            $.ajax({
                type: "post",
                url: "{{ route('fetch.subcategories') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    getData: true,
                    category: category_id
                },
                success: function(response) {
                    if (typeof response === "string") {
                        response = JSON.parse(response);
                    }

                    // Clear old options
                    $('#subcategory').empty();
                    $('#subcategory').append(
                        '<option value="" disabled hidden selected>-- Select Subcategory --</option>'
                    );

                    // Append new options
                    $.each(response, function(index, item) {
                        $('#subcategory').append('<option value="' + item.id + '">' + item
                            .name + '</option>');
                    });
                }
            });
        })
    </script>
@endpush
