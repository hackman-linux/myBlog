@extends('Layout')
@section('title', 'Edit Post')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg:       #080810; --surface: #10101a; --border: #1e1e2e;
  --border2:  #28283a; --text: #e2e2f0;   --subtle: #8888a8;
  --muted:    #444460; --accent: #6c63ff;
  --accent-dim: rgba(108,99,255,.12);
  --red: #f06b6b; --red-dim: rgba(240,107,107,.12);
  --gold: #f5c842;
}

body { background: var(--bg); font-family: 'Outfit', sans-serif; color: var(--text); }

.topbar {
  position: sticky; top: 0; z-index: 200; height: 60px;
  background: rgba(8,8,16,.9); backdrop-filter: blur(16px);
  border-bottom: 1px solid var(--border);
  display: flex; align-items: center; padding: 0 2rem; gap: 1rem;
}

.brand {
  font-family: 'Playfair Display', serif; font-size: 1.4rem;
  font-style: italic;
  background: linear-gradient(135deg, #a78bfa, #6c63ff);
  -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  background-clip: text;
}

.back-link {
  margin-left: auto;
  color: var(--subtle); text-decoration: none; font-size: .85rem;
  display: flex; align-items: center; gap: .3rem;
  padding: .35rem .75rem; border-radius: 6px;
  transition: color .2s, background .2s;
}
.back-link:hover { color: var(--text); background: var(--surface); }

.page {
  display: grid;
  grid-template-columns: 1fr min(640px, 100%) 1fr;
  padding: 3rem 1rem 5rem;
}

.edit-col { grid-column: 2; }

.edit-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 16px; padding: 2rem;
  position: relative; overflow: hidden;
}

.edit-card::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0; height: 2px;
  background: linear-gradient(90deg, var(--gold), #f5c842aa, transparent);
}

.edit-heading {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem; font-weight: 600; font-style: italic;
  color: var(--text); margin-bottom: 1.5rem;
  display: flex; align-items: center; gap: .5rem;
}

.field { margin-bottom: 1.1rem; }

.field label {
  display: block; font-size: .72rem; font-weight: 600;
  letter-spacing: .1em; text-transform: uppercase;
  color: var(--muted); margin-bottom: .5rem;
}

.field input,
.field textarea {
  width: 100%;
  background: var(--bg);
  border: 1px solid var(--border2);
  border-radius: 10px;
  padding: .75rem 1rem;
  color: var(--text);
  font-size: .925rem;
  font-family: 'Outfit', sans-serif;
  transition: border-color .2s, box-shadow .2s;
  resize: vertical;
}

.field input:focus,
.field textarea:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 0 3px var(--accent-dim);
}

.field input::placeholder,
.field textarea::placeholder { color: var(--muted); }

.field-error { color: var(--red); font-size: .78rem; margin-top: .35rem; }

.form-actions {
  display: flex; gap: .75rem; justify-content: flex-end;
  margin-top: 1.5rem;
  padding-top: 1.25rem;
  border-top: 1px solid var(--border);
}

.btn-cancel {
  background: transparent;
  border: 1px solid var(--border2);
  color: var(--subtle);
  padding: .65rem 1.25rem;
  border-radius: 8px; font-size: .875rem; font-weight: 500;
  font-family: 'Outfit', sans-serif;
  cursor: pointer; text-decoration: none;
  transition: border-color .2s, color .2s;
  display: inline-flex; align-items: center;
}
.btn-cancel:hover { border-color: var(--red); color: var(--red); }

.btn-save {
  background: linear-gradient(135deg, var(--accent), #a78bfa);
  color: #fff; border: none;
  border-radius: 8px; padding: .65rem 1.4rem;
  font-size: .875rem; font-weight: 600;
  font-family: 'Outfit', sans-serif;
  cursor: pointer;
  transition: opacity .2s, transform .1s;
}
.btn-save:hover  { opacity: .88; }
.btn-save:active { transform: scale(.98); }
</style>

<header class="topbar">
  <div class="brand">Pulse</div>
  <a href="{{ route('posts.feed') }}" class="back-link">← Back to feed</a>
</header>

<div class="page">
<div class="edit-col">
  <div class="edit-card">
    <div class="edit-heading">✏ Edit Post</div>

    <form method="POST" action="{{ route('posts.update', $post) }}">
      @csrf
      @method('PUT')

      <div class="field">
        <label for="title">Title</label>
        <input
          type="text"
          id="title"
          name="title"
          value="{{ old('title', $post->title) }}"
          placeholder="Post title…"
          required
        >
        @error('title')<p class="field-error">{{ $message }}</p>@enderror
      </div>

      <div class="field">
        <label for="body">Content</label>
        <textarea
          id="body"
          name="body"
          rows="7"
          placeholder="Post content…"
          required
        >{{ old('body', $post->body) }}</textarea>
        @error('body')<p class="field-error">{{ $message }}</p>@enderror
      </div>

      <div class="form-actions">
        <a href="{{ route('posts.feed') }}" class="btn-cancel">Cancel</a>
        <button type="submit" class="btn-save">Save changes</button>
      </div>
    </form>
  </div>
</div>
</div>
@endsection