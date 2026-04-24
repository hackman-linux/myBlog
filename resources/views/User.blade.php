@extends('Layout')
@section('title', 'Users')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap');

  .page-wrapper {
    min-height: 100vh;
    background: #0f0f0f;
    font-family: 'DM Sans', sans-serif;
    padding: 2.5rem;
    color: #f5f5f5;
  }

  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
  }

  .page-header h1 {
    font-family: 'DM Serif Display', serif;
    font-size: 2rem;
    margin: 0;
    color: #f5f5f5;
  }

  .btn-logout {
    background: transparent;
    border: 1px solid #333;
    color: #aaa;
    padding: 0.5rem 1.1rem;
    border-radius: 8px;
    font-size: 0.85rem;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: border-color 0.2s, color 0.2s;
  }

  .btn-logout:hover {
    border-color: #e05555;
    color: #e05555;
  }

  .users-table {
    width: 100%;
    border-collapse: collapse;
    background: #181818;
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    overflow: hidden;
  }

  .users-table thead {
    background: #1e1e1e;
  }

  .users-table th {
    text-align: left;
    padding: 0.85rem 1.25rem;
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #666;
    border-bottom: 1px solid #2a2a2a;
  }

  .users-table td {
    padding: 0.9rem 1.25rem;
    font-size: 0.9rem;
    color: #ccc;
    border-bottom: 1px solid #222;
  }

  .users-table tr:last-child td { border-bottom: none; }

  .users-table tbody tr:hover td { background: #1e1e1e; }

  .badge {
    display: inline-block;
    padding: 0.2rem 0.65rem;
    border-radius: 99px;
    font-size: 0.75rem;
    font-weight: 500;
  }

  .badge-admin {
    background: rgba(232, 201, 122, 0.15);
    color: #e8c97a;
    border: 1px solid rgba(232, 201, 122, 0.3);
  }

  .badge-user {
    background: rgba(255,255,255,0.05);
    color: #888;
    border: 1px solid #2a2a2a;
  }
</style>

<div class="page-wrapper">
  <div class="page-header">
    <h1>Users</h1>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn-logout">Sign out</button>
    </form>
  </div>

  <table class="users-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($users as $user)
        <tr>
          <td>{{ $user->id }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>
            <span class="badge badge-{{ $user->role }}">{{ $user->role }}</span>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection