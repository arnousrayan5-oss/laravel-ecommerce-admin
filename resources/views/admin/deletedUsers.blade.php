<x-admin-layout title="Deleted Users">
  <div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Deleted Users</h2>
      <a href="{{ route('admin.users') }}" class="btn btn-outline-primary">👥 Back to Active Users</a>
    </div>

    <!-- Deleted Users Table -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Trash / Deleted Users</h5>
        <div class="table-responsive">
          <table class="table table-bordered align-middle text-center">
            <thead class="table-dark">
              <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col" style="width: 220px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($users as $user)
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
                      <!-- Restore User -->
                      <form action="{{ route('admin.restoreUser', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">Restore</button>
                      </form>

                      <!-- Permanently Delete User -->
                      <form action="{{ route('admin.forceDeleteUser', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this user?');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Delete Permanently</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5">No deleted users found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</x-admin-layout>
