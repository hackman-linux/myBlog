@extends('Layout')
@section('title', 'Register')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap');

  .auth-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0f0f0f;
    font-family: 'DM Sans', sans-serif;
    padding: 2rem;
  }

  .auth-card {
    width: 100%;
    max-width: 420px;
    background: #181818;
    border: 1px solid #2a2a2a;
    border-radius: 16px;
    padding: 2.5rem;
  }

  .auth-card h1 {
    font-family: 'DM Serif Display', serif;
    font-size: 2rem;
    color: #f5f5f5;
    margin: 0 0 0.25rem;
  }

  .auth-card p.subtitle {
    color: #666;
    font-size: 0.9rem;
    margin: 0 0 2rem;
  }

  .form-group {
    margin-bottom: 1.25rem;
  }

  .form-group label {
    display: block;
    color: #aaa;
    font-size: 0.8rem;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 0.5rem;
  }

  .form-group input {
    width: 100%;
    background: #222;
    border: 1px solid #333;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    color: #f5f5f5;
    font-size: 0.95rem;
    font-family: 'DM Sans', sans-serif;
    transition: border-color 0.2s;
    box-sizing: border-box;
  }

  .form-group input:focus {
    outline: none;
    border-color: #e8c97a;
  }

  .form-group input.is-invalid {
    border-color: #e05555;
  }

  .invalid-feedback {
    color: #e05555;
    font-size: 0.8rem;
    margin-top: 0.4rem;
  }

  .btn-primary {
    width: 100%;
    background: #e8c97a;
    color: #0f0f0f;
    border: none;
    border-radius: 8px;
    padding: 0.85rem;
    font-size: 0.95rem;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: background 0.2s, transform 0.1s;
    margin-top: 0.5rem;
  }

  .btn-primary:hover  { background: #f0d98a; }
  .btn-primary:active { transform: scale(0.98); }

  .auth-footer {
    text-align: center;
    margin-top: 1.5rem;
    color: #666;
    font-size: 0.875rem;
  }

  .auth-footer a {
    color: #e8c97a;
    text-decoration: none;
    font-weight: 500;
  }

  .auth-footer a:hover { text-decoration: underline; }

  .hint {
    color: #555;
    font-size: 0.78rem;
    margin-top: 0.35rem;
  }
</style>

<div class="auth-wrapper">
  <div class="auth-card">
    <h1>Create account</h1>
    <p class="subtitle">Fill in the details below to get started</p>

    <form method="POST" action="{{ route('register') }}">
      @csrf

      <div class="form-group">
        <label for="name">Full name</label>
        <input
          type="text"
          id="name"
          name="name"
          value="{{ old('name') }}"
          placeholder="John Doe"
          autocomplete="name"
          class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
          required
        >
        @error('name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="email">Email address</label>
        <input
          type="email"
          id="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="you@example.com"
          autocomplete="email"
          class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
          required
        >
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="••••••••"
          autocomplete="new-password"
          class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
          required
        >
        <div class="hint">Minimum 8 characters</div>
        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm password</label>
        <input
          type="password"
          id="password_confirmation"
          name="password_confirmation"
          placeholder="••••••••"
          autocomplete="new-password"
          required
        >
      </div>

      <button type="submit" class="btn-primary">Create account</button>
    </form>

    <div class="auth-footer">
      Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </div>
  </div>
</div>
@endsection