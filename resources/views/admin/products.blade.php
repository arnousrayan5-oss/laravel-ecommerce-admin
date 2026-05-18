<x-admin-layout title="Products Management">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Products</h2>
      <a href="#addProductForm" class="btn btn-primary">➕ Add Product</a>
    </div>

    <!-- Product List -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h5 class="card-title">All Products</h5>
        <ul class="list-group list-group-flush">
          @foreach($products as $product)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <strong>{{ $product->name }}</strong>
               <img src="/assets/uploads/{{ $product->main_image }}" alt="Product Image" width="100" class="img-thumbnail">
              <a href="{{ route('admin.editProduct', $product->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <!-- Add Product Form -->
    <div class="card shadow-sm" id="addProductForm">
      <div class="card-body">
        <h5 class="card-title mb-3">Add New Product</h5>
        <form action="{{ route('admin.productAdd') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="col-md-6">
              <input type="text" name="description" class="form-control" placeholder="Description" required>
            </div>
            <div class="col-12">
              <textarea name="info" class="form-control" rows="3" placeholder="Additional Info"></textarea>
            </div>
            <div class="col-md-6">
              <input type="number" name="price" class="form-control" placeholder="Price" min="0" required>
            </div>
            <div class="col-md-6">
              <input type="number" name="quantity" class="form-control" placeholder="Quantity" min="0" value="0" required>
            </div>
            <div class="col-12">
              <input type="file" name="main_image" class="form-control">
            </div>
            <div class="col-12 text-end">
              <button type="submit" class="btn btn-success">Add Product</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger mt-4">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
  </div>
</x-admin-layout>
