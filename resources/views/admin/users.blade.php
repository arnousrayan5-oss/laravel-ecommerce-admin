<x-admin-layout title="Users Management">
  <div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Users</h2>
      <div>
        <a href="{{ route('admin.deletedUsers') }}" class="btn btn-outline-danger me-2">🗑️ Deleted Users</a>
        <a href="{{ route('admin.allUsers') }}" class="btn btn-outline-primary">👥 All Users</a>
      </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">User List</h5>
        <div class="table-responsive">
          <table class="table table-bordered align-middle text-center">
            <thead class="table-dark">
              <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col" style="width: 200px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($users as $user)
              <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                  <span class="badge {{ $user->role == 'admin' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($user->role) }}
                  </span>
                </td>
                <td>
                  <div class="d-flex justify-content-center gap-2">
                    <!-- Toggle Role -->
                    <form action="{{ route('admin.toggleRole', $user->id) }}" method="POST">
                      @csrf
                      <button type="submit" class="btn btn-sm {{ $user->role == 'admin' ? 'btn-warning' : 'btn-success' }}">
                        {{ $user->role == 'admin' ? 'Make User' : 'Make Admin' }}
                      </button>
                    </form>

                    <!-- Delete User -->
                    <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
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
    </div>

  </div>
</x-admin-layout>
