<x-admin-layout title="Carousel Management">
  <div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Carousel Management</h2>
    </div>

    <!-- Upload Carousel Image Form -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Upload New Carousel Image</h5>

        <form action="{{ route('admin.carouselUpload') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row g-3">

            <div class="col-md-6">
              <label for="title" class="form-label">Title</label>
              <input type="text" name="title" id="title" class="form-control" placeholder="Enter carousel title" required>
            </div>

            <div class="col-md-6">
              <label for="description" class="form-label">Description</label>
              <input type="text" name="description" id="description" class="form-control" placeholder="Enter carousel description" required>
            </div>

            <div class="col-md-12">
              <label for="pic" class="form-label">Image</label>
              <input type="file" name="pic" id="pic" class="form-control" required>
            </div>

            <div class="col-12 text-end">
              <button type="submit" class="btn btn-success mt-3">Upload</button>
            </div>

          </div>
        </form>
      </div>
    </div>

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

  </div>
</x-admin-layout>
