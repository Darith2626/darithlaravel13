<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.2/font/bootstrap-icons.css" rel="stylesheet">
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="col-md-5 shadow-lg p-5 bg-white rounded-3">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <h1 class="text-center mb-4 text-success h2">CREATE PRODUCT INFORMATION</h1>
                <div class="mb-3"> 
                    <label for="productname">ProductName:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-cart-check h5 "></i></span>
                        <input type="text" class="form-control" name="productname"
                        id="productname" placeholder="Enter your productname" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="price">Price:</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-currency-dollar h5 "></i>
                        </span>
                        <input type="number" class="form-control" name="price" min="0"
                        id="price" placeholder="Enter your price" required>
                    </div>
                </div>
                <div class="mb-3"> 
                    <label for="quantity">Quantity:</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-stack h5 "></i>
                        </span>
                        <input type="number" class="form-control" name="quantity" min="0"
                        id="quantity" placeholder="Enter your quantity" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="description">Description:</label>
                    <textarea class="form-control" name="description"
                     id="description" placeholder="Enter your description" required>
                    </textarea>
                </div>
                <div class="mb-3">
                    <label for="categoryname">CategoryName:</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-bag-check h5  text-warning"></i>
                        </span>
                        <select name="catid" id="catid" class="form-select">
                            <option value="">--select categoryname--</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->categoryid }}"
                                    {{old ('categoryid') == 
                                    $category->categoryid ? 'selected' : ''}}>
                                    {{ $category->categoryname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-success w-50 me-2">
                        <i class="bi bi-plus-circle h4">
                            </i> Submit</button>
                    <button type="reset" class="btn btn-danger w-50 me-2">
                        <i class="bi bi-x-circle h4">
                            </i> Clear</button>
                    <a type="button" class="btn btn-info" href="{{ route('products.list') }}">
                        <i class="bi bi-arrow-right-circle h4">
                            </i> GO</a>
                </div>
            </form>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
