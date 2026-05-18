<x-admin-layout title="Tags Management">
  <div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Tags</h2>
      <a href="#addTagForm" class="btn btn-primary">➕ Add Tag</a>
    </div>

    <!-- Tags Table -->
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5 class="card-title mb-3">All Tags</h5>
        <div class="table-responsive">
          <table class="table table-bordered align-middle text-center">
            <thead class="table-dark">
              <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($tags as $tag)
              <tr>
                <td>{{ $tag->id }}</td>
                <td>{{ $tag->name }}</td>
                <td>
                  <div class="d-flex justify-content-center gap-2">
                    @endforeach
                    {{-- <!-- Edit Tag -->
                    <a href="{{ route('admin.editTag', $tag->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                    <!-- Delete Tag -->
                    <form action="{{ route('admin.deleteTag', $tag->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this tag?');">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div> --}}

    <!-- Add Tag Form -->
    <div class="card shadow-sm" id="addTagForm">
      <div class="card-body">
        <h5 class="card-title mb-3">Add New Tag</h5>
        <form action="{{ route('admin.tagCreate') }}" method="POST">
          @csrf
          <div class="row g-3 align-items-center">
            <div class="col-md-8">
              <input type="text" name="name" class="form-control" placeholder="Tag name" required>
            </div>
            <div class="col-md-4 text-end">
              <button type="submit" class="btn btn-success w-100">Add Tag</button>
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
