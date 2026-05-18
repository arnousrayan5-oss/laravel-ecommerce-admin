<x-admin-layout title="Admin Dashboard">
  <div class="container-fluid">
    <h2 class="mb-4">Welcome to the Admin Dashboard</h2>
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Quick Access</h5>
        <div class="list-group">
          <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">👤 User Management</a>
          <a href="{{ route('admin.carousel') }}" class="list-group-item list-group-item-action">🖼️ Carousel</a>
          <a href="{{ route('admin.tags') }}" class="list-group-item list-group-item-action">🏷️ Tags</a>
          <a href="{{ route('admin.products') }}" class="list-group-item list-group-item-action">📦 Products</a>
        </div>
      </div>
    </div>
  </div>
</x-admin-layout>
