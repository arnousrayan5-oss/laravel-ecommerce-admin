<x-admin-layout title="All Users">
  <div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">All Users</h2>
      <a href="{{ route('admin.users') }}" class="btn btn-outline-primary">👥 Back to Active Users</a>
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
                <th scope="col" style="width: 220px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($users as $user)
                <tr @if($user->deleted_at) class="table-danger" @endif>
                  <td>{{ $user->id }}</td>
                  <td>{{ $user->name }}</td>
                  <td>{{ $user->email }}</td>
                  <td>
                    <span class="badge {{ $user->role == 'admin' ? 'bg-success' : 'bg-secondary' }}">
                      {{ ucfirst($user->role) }}
                    </span>
                  </td>
                  <td>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                      @if($user->deleted_at)
                        <!-- Restore Deleted User -->
                        <form action="{{ route('admin.restoreUser', $user->id) }}" method="POST">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-success">Restore</button>
                        </form>

                        <!-- Permanently Delete User -->
                        <form action="{{ route('admin.forceDeleteUser', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this user?');">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-danger">Delete Permanently</button>
                        </form>
                      @else
                        <!-- Toggle Role -->
                        <form action="{{ route('admin.toggleRole', $user->id) }}" method="POST">
                          @csrf
                          <button type="submit" class="btn btn-sm {{ $user->role == 'admin' ? 'btn-warning' : 'btn-success' }}">
                            {{ $user->role == 'admin' ? 'Make User' : 'Make Admin' }}
                          </button>
                        </form>

                        <!-- Soft Delete -->
                        <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5">No users found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</x-admin-layout>
