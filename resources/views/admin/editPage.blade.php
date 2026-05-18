<x-admin-layout title="Edit Product">
  <div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Edit Product</h2>
      <a href="{{ route('admin.products') }}" class="btn btn-outline-primary">📦 Back to Products</a>
    </div>

    <!-- Edit Product Form -->
    <div class="card shadow-sm">
      <div class="card-body">
        <form action="{{ route('admin.productEditAction', $product->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row g-3">

            <!-- Name -->
            <div class="col-md-6">
              <label for="name" class="form-label">Product Name</label>
              <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" placeholder="Enter product name" required>
            </div>

            <!-- Description -->
            <div class="col-md-6">
              <label for="description" class="form-label">Description</label>
              <input type="text" name="description" id="description" class="form-control" value="{{ old('description', $product->description) }}" placeholder="Enter product description" required>
            </div>

            <!-- Info -->
            <div class="col-12">
              <label for="info" class="form-label">Additional Info</label>
              <textarea name="info" id="info" class="form-control" rows="4" placeholder="Product details">{{ old('info', $product->info) }}</textarea>
            </div>

            <!-- Price -->
            <div class="col-md-6">
              <label for="price" class="form-label">Price</label>
              <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" placeholder="Enter price" required>
            </div>

            <!-- Quantity -->
            <div class="col-md-6">
              <label for="quantity" class="form-label">Quantity</label>
              <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" min="0" placeholder="Enter quantity" required>
            </div>

            <!-- Main Image -->
            <div class="col-md-6">
              <label for="main_image" class="form-label">Product Image</label>
              <input type="file" name="main_image" id="main_image" class="form-control">
            </div>

            <!-- Current Image Preview -->
            <div class="col-md-6 d-flex align-items-center">
              <label class="form-label me-3">Current Image:</label>
              <img src="/assets/uploads/{{ $product->main_image }}" alt="Product Image" width="100" class="img-thumbnail">
            </div>

            
            <!-- Submit Button -->
            <div class="col-12 text-end">
              <button type="submit" class="btn btn-success mt-3">Update Product</button>
            </div>

          </div>
        </form>

        

      </div>
    </div>

  </div>

      <!--Tags-->
  <label for="tags" class="form-label">Add Tags</label>
            <form action="{{route('admin.productAddTag', $product->id)}}"  method="POST">
              @csrf
               <select name="tag">
                 @foreach($tags as $tag)
                  <option value="{{$tag->id}}">{{$tag->name}}</option>
                 @endforeach
               </select>
               <button type="submit" class="btn btn-success "> Add</button>
            </form>
            
              <label for="tags" class="form-label">Tags</label>
             <ul>
              @forelse($product->tags as $tag) 
                  <li>{{$tag->name}}
                  <form action="{{route('admin.productRemoveTag', [$product->id, $tag->id])}}" method="POST">
                    @csrf
                    <input type="submit" value="Remove">
                  </form>
                  </li>
                @empty 
                  <li>Product doesn't have any tags</li>
              @endforelse
             </ul>

            <!-- Images -->
    <label for="tags" class="form-label">Add Image</label>
            <form action="{{route('admin.productUploadImage', $product->id)}}"  method="POST" enctype="multipart/form-data">
              @csrf
              <input type="file" value="add image" required name="image">
              <input type="submit" class="btn btn-success " value="Add Image">
            </form>
        @forelse($product->images as $image)
           <img src="/assets/uploads/{{$image->image }}" width="100px">
          @empty
            <p>Product has no images</p>
        @endforelse 
      <!-- Validation Errors -->
        @if ($errors->any())
          <div class="alert alert-danger mt-4">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
</x-admin-layout>
