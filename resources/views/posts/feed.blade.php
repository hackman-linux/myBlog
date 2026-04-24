@extends('Layout')
@section('title', 'Feed')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg:         #080810;
  --surface:    #10101a;
  --surface2:   #161620;
  --border:     #1e1e2e;
  --border2:    #28283a;
  --text:       #e2e2f0;
  --subtle:     #8888a8;
  --muted:      #444460;
  --accent:     #6c63ff;
  --accent-dim: rgba(108,99,255,.12);
  --green:      #3ecf8e;
  --green-dim:  rgba(62,207,142,.12);
  --red:        #f06b6b;
  --red-dim:    rgba(240,107,107,.12);
  --gold:       #f5c842;
}

body { background: var(--bg); font-family: 'Outfit', sans-serif; color: var(--text); }

/* ─── TOPBAR ─────────────────────────────────────────────────── */
.topbar {
  position: sticky; top: 0; z-index: 200;
  height: 60px;
  background: rgba(8,8,16,.9);
  backdrop-filter: blur(16px);
  border-bottom: 1px solid var(--border);
  display: flex; align-items: center;
  padding: 0 2rem;
  gap: 1rem;
}

.brand {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  font-style: italic;
  background: linear-gradient(135deg, #a78bfa, #6c63ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  letter-spacing: -.02em;
  flex-shrink: 0;
}

.topbar-spacer { flex: 1; }

.nav-link {
  color: var(--subtle);
  text-decoration: none;
  font-size: 0.85rem;
  font-weight: 500;
  padding: 0.4rem 0.8rem;
  border-radius: 6px;
  transition: color .2s, background .2s;
}
.nav-link:hover { color: var(--text); background: var(--surface2); }

.topbar-user {
  display: flex; align-items: center; gap: 0.55rem;
  font-size: 0.85rem;
}

.user-dot {
  width: 30px; height: 30px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent), #a78bfa);
  display: flex; align-items: center; justify-content: center;
  font-size: 0.75rem; font-weight: 600; color: #fff;
}

.topbar-username { color: var(--text); font-weight: 500; }

.btn-logout {
  background: transparent;
  border: 1px solid var(--border2);
  color: var(--subtle);
  padding: 0.35rem 0.85rem;
  border-radius: 6px;
  font-size: 0.8rem;
  font-family: 'Outfit', sans-serif;
  cursor: pointer;
  transition: border-color .2s, color .2s;
}
.btn-logout:hover { border-color: var(--red); color: var(--red); }

/* ─── LAYOUT ──────────────────────────────────────────────────── */
.page {
  display: grid;
  grid-template-columns: 1fr min(680px, 100%) 1fr;
  min-height: calc(100vh - 60px);
  padding: 2.5rem 1rem 5rem;
  gap: 0;
}

.feed-col { grid-column: 2; }

/* ─── FLASH ───────────────────────────────────────────────────── */
.flash {
  display: flex; align-items: center; gap: 0.5rem;
  background: var(--green-dim);
  border: 1px solid rgba(62,207,142,.2);
  color: var(--green);
  padding: .7rem 1rem;
  border-radius: 10px;
  font-size: .85rem;
  margin-bottom: 1.5rem;
}

/* ─── COMPOSE CARD ────────────────────────────────────────────── */
.compose-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 1.6rem;
  margin-bottom: 2rem;
  position: relative;
  overflow: hidden;
}

.compose-card::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0; height: 2px;
  background: linear-gradient(90deg, var(--accent), #a78bfa, transparent);
}

.compose-label {
  font-size: 0.7rem;
  font-weight: 600;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 1rem;
}

.compose-field { margin-bottom: .85rem; }

.compose-field input,
.compose-field textarea {
  width: 100%;
  background: var(--bg);
  border: 1px solid var(--border2);
  border-radius: 10px;
  padding: .75rem 1rem;
  color: var(--text);
  font-size: .9rem;
  font-family: 'Outfit', sans-serif;
  transition: border-color .2s, box-shadow .2s;
  resize: vertical;
}

.compose-field input:focus,
.compose-field textarea:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 0 3px var(--accent-dim);
}

.compose-field input::placeholder,
.compose-field textarea::placeholder { color: var(--muted); }

.compose-footer {
  display: flex; align-items: center; justify-content: space-between;
}

.compose-hint { font-size: .78rem; color: var(--muted); }

.btn-publish {
  background: linear-gradient(135deg, var(--accent), #a78bfa);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: .65rem 1.4rem;
  font-size: .875rem;
  font-weight: 600;
  font-family: 'Outfit', sans-serif;
  cursor: pointer;
  transition: opacity .2s, transform .1s;
  display: flex; align-items: center; gap: .4rem;
}
.btn-publish:hover  { opacity: .9; }
.btn-publish:active { transform: scale(.98); }

/* ─── SECTION HEADER ──────────────────────────────────────────── */
.section-header {
  display: flex; align-items: center; gap: .75rem;
  margin-bottom: 1.25rem;
}
.section-line {
  flex: 1; height: 1px; background: var(--border);
}
.section-label {
  font-size: .7rem; font-weight: 600;
  letter-spacing: .12em; text-transform: uppercase;
  color: var(--muted);
  white-space: nowrap;
}

/* ─── POST CARD ───────────────────────────────────────────────── */
.post-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 16px;
  margin-bottom: 1.25rem;
  transition: border-color .2s;
}
.post-card:hover { border-color: var(--border2); }

.post-top {
  padding: 1.35rem 1.5rem .9rem;
}

.post-meta {
  display: flex; align-items: center; gap: .6rem;
  margin-bottom: .85rem;
}

.avatar {
  width: 36px; height: 36px; border-radius: 50%;
  background: linear-gradient(135deg, #4f46e5, #7c3aed);
  display: flex; align-items: center; justify-content: center;
  font-size: .8rem; font-weight: 600; color: #fff;
  flex-shrink: 0;
}
.avatar.alt { background: linear-gradient(135deg, #0891b2, #0e7490); }
.avatar.alt2 { background: linear-gradient(135deg, #059669, #047857); }

.meta-info { flex: 1; }
.post-author { font-size: .875rem; font-weight: 600; color: var(--text); }
.post-time   { font-size: .75rem; color: var(--muted); }

.post-actions { display: flex; gap: .4rem; }

.btn-icon {
  background: transparent;
  border: 1px solid transparent;
  border-radius: 6px;
  padding: .3rem .55rem;
  font-size: .75rem;
  color: var(--muted);
  cursor: pointer;
  font-family: 'Outfit', sans-serif;
  transition: background .2s, border-color .2s, color .2s;
  text-decoration: none;
  display: inline-flex; align-items: center; gap: .25rem;
}
.btn-icon:hover          { background: var(--surface2); border-color: var(--border2); color: var(--subtle); }
.btn-icon.edit:hover     { color: var(--gold); border-color: rgba(245,200,66,.25); background: rgba(245,200,66,.07); }
.btn-icon.delete:hover   { color: var(--red);  border-color: rgba(240,107,107,.25); background: var(--red-dim); }

.post-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.2rem;
  font-weight: 600;
  line-height: 1.3;
  color: var(--text);
  margin-bottom: .5rem;
}

.post-body {
  font-size: .9rem;
  line-height: 1.7;
  color: var(--subtle);
}

/* ─── REACTION BAR ────────────────────────────────────────────── */
.reaction-bar {
  padding: .85rem 1.5rem;
  display: flex; align-items: center; gap: .5rem;
  border-top: 1px solid var(--border);
}

.react-btn {
  display: inline-flex; align-items: center; gap: .35rem;
  background: transparent;
  border: 1px solid var(--border2);
  border-radius: 99px;
  padding: .35rem .9rem;
  font-size: .8rem; font-weight: 500;
  font-family: 'Outfit', sans-serif;
  cursor: pointer;
  color: var(--subtle);
  transition: all .2s;
}
.react-btn:hover:not(.active-like):not(.active-dislike) {
  border-color: var(--border2); color: var(--text);
  background: var(--surface2);
}
.react-btn.active-like    { background: var(--green-dim); border-color: rgba(62,207,142,.35); color: var(--green); }
.react-btn.active-dislike { background: var(--red-dim);   border-color: rgba(240,107,107,.35); color: var(--red); }

.reaction-spacer { flex: 1; }

.comment-tally {
  font-size: .78rem;
  color: var(--muted);
  display: flex; align-items: center; gap: .3rem;
}

/* ─── COMMENTS ────────────────────────────────────────────────── */
.comments-wrap {
  border-top: 1px solid var(--border);
}

.comments-list {
  padding: .6rem 1.5rem 0;
}

.comment-row {
  display: flex; gap: .65rem;
  padding: .65rem 0;
  border-bottom: 1px solid var(--border);
  position: relative;
}
.comment-row:last-child { border-bottom: none; }

.comment-av {
  width: 28px; height: 28px; border-radius: 50%;
  background: var(--surface2);
  border: 1px solid var(--border2);
  display: flex; align-items: center; justify-content: center;
  font-size: .68rem; font-weight: 600; color: var(--subtle);
  flex-shrink: 0; margin-top: 1px;
}

.comment-body-wrap { flex: 1; min-width: 0; }

.comment-header {
  display: flex; align-items: baseline; gap: .5rem;
  margin-bottom: .2rem;
}
.comment-name { font-size: .82rem; font-weight: 600; color: var(--text); }
.comment-ago  { font-size: .72rem; color: var(--muted); }

.comment-text {
  font-size: .875rem; line-height: 1.55; color: var(--subtle);
  word-break: break-word;
}

.btn-del-comment {
  background: transparent; border: none;
  color: var(--muted); font-size: .72rem;
  cursor: pointer; padding: .1rem .3rem; border-radius: 4px;
  transition: color .2s, background .2s;
  flex-shrink: 0; align-self: flex-start; margin-top: 2px;
}
.btn-del-comment:hover { color: var(--red); background: var(--red-dim); }

/* ─── ADD COMMENT ─────────────────────────────────────────────── */
.add-comment {
  padding: .85rem 1.5rem 1.1rem;
  display: flex; gap: .5rem;
}

.add-comment input {
  flex: 1;
  background: var(--bg);
  border: 1px solid var(--border2);
  border-radius: 99px;
  padding: .55rem 1rem;
  color: var(--text);
  font-size: .85rem;
  font-family: 'Outfit', sans-serif;
  transition: border-color .2s, box-shadow .2s;
}
.add-comment input:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 0 3px var(--accent-dim);
}
.add-comment input::placeholder { color: var(--muted); }

.btn-send {
  background: var(--accent);
  color: #fff; border: none;
  border-radius: 99px;
  padding: .55rem 1.1rem;
  font-size: .82rem; font-weight: 600;
  font-family: 'Outfit', sans-serif;
  cursor: pointer;
  transition: opacity .2s;
  white-space: nowrap;
}
.btn-send:hover { opacity: .85; }

/* ─── EMPTY STATE ─────────────────────────────────────────────── */
.empty-state {
  text-align: center;
  padding: 4rem 2rem;
}
.empty-icon  { font-size: 2.5rem; margin-bottom: 1rem; }
.empty-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem; font-weight: 400; font-style: italic;
  color: var(--subtle); margin-bottom: .5rem;
}
.empty-sub { font-size: .875rem; color: var(--muted); }

/* ─── VALIDATION ERRORS ───────────────────────────────────────── */
.field-error { color: var(--red); font-size: .78rem; margin-top: .3rem; }

/* ─── RESPONSIVE ──────────────────────────────────────────────── */
@media (max-width: 640px) {
  .topbar { padding: 0 1rem; }
  .page   { padding: 1.5rem .75rem 4rem; }
  .post-top, .reaction-bar, .comments-list, .add-comment { padding-left: 1rem; padding-right: 1rem; }
}
</style>

<div class="feed-layout">

{{-- ── TOPBAR ─────────────────────────────────────────────────────── --}}
<header class="topbar">
  <div class="brand">Pulse</div>
  <div class="topbar-spacer"></div>
  <a href="{{ route('users.index') }}" class="nav-link">Members</a>
  <div class="topbar-user">
    <div class="user-dot">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
    <span class="topbar-username">{{ auth()->user()->name }}</span>
  </div>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn-logout">Sign out</button>
  </form>
</header>

{{-- ── FEED BODY ──────────────────────────────────────────────────── --}}
<div class="page">
<div class="feed-col">

  {{-- Flash --}}
  @if (session('success'))
    <div class="flash">✓ {{ session('success') }}</div>
  @endif

  {{-- ── COMPOSE ──────────────────────────────────────────────────── --}}
  <div class="compose-card">
    <div class="compose-label">New post</div>
    <form method="POST" action="{{ route('posts.store') }}">
      @csrf
      <div class="compose-field">
        <input type="text" name="title" placeholder="Give it a title…" value="{{ old('title') }}" required>
        @error('title')<p class="field-error">{{ $message }}</p>@enderror
      </div>
      <div class="compose-field">
        <textarea name="body" rows="3" placeholder="What's on your mind?" required>{{ old('body') }}</textarea>
        @error('body')<p class="field-error">{{ $message }}</p>@enderror
      </div>
      <div class="compose-footer">
        <span class="compose-hint">Visible to everyone</span>
        <button type="submit" class="btn-publish">Publish ↑</button>
      </div>
    </form>
  </div>

  {{-- ── POSTS ─────────────────────────────────────────────────────── --}}
  <div class="section-header">
    <span class="section-label">{{ $posts->count() }} {{ Str::plural('post', $posts->count()) }}</span>
    <div class="section-line"></div>
  </div>

  @forelse ($posts as $post)
    @php
      $likeCount    = $post->likesOnly()->count();
      $dislikeCount = $post->dislikesOnly()->count();
      $userLiked    = $post->likedBy(auth()->id());
      $userDisliked = $post->dislikedBy(auth()->id());
      $isOwner      = $post->user_id === auth()->id();
      $avatarColors = ['', 'alt', 'alt2'];
      $avatarClass  = $avatarColors[$post->id % 3];
    @endphp

    <div class="post-card">

      {{-- Meta row --}}
      <div class="post-top">
        <div class="post-meta">
          <div class="avatar {{ $avatarClass }}">{{ strtoupper(substr($post->author->name, 0, 1)) }}</div>
          <div class="meta-info">
            <div class="post-author">{{ $post->author->name }}</div>
            <div class="post-time">{{ $post->created_at->diffForHumans() }}</div>
          </div>
          @if ($isOwner)
            <div class="post-actions">
              <a href="{{ route('posts.edit', $post) }}" class="btn-icon edit">✏ Edit</a>
              <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-icon delete">✕ Delete</button>
              </form>
            </div>
          @endif
        </div>

        <div class="post-title">{{ $post->title }}</div>
        <p class="post-body">{{ $post->body }}</p>
      </div>

      {{-- Reactions --}}
      <div class="reaction-bar">
        <form method="POST" action="{{ route('posts.like', $post) }}">
          @csrf
          <button type="submit" class="react-btn {{ $userLiked ? 'active-like' : '' }}">
            👍 {{ $likeCount }}
          </button>
        </form>

        <form method="POST" action="{{ route('posts.dislike', $post) }}">
          @csrf
          <button type="submit" class="react-btn {{ $userDisliked ? 'active-dislike' : '' }}">
            👎 {{ $dislikeCount }}
          </button>
        </form>

        <div class="reaction-spacer"></div>

        <div class="comment-tally">
          💬 {{ $post->comments->count() }}
        </div>
      </div>

      {{-- Comments --}}
      <div class="comments-wrap">

        @if ($post->comments->count() > 0)
          <div class="comments-list">
            @foreach ($post->comments as $comment)
              <div class="comment-row">
                <div class="comment-av">{{ strtoupper(substr($comment->author->name, 0, 1)) }}</div>
                <div class="comment-body-wrap">
                  <div class="comment-header">
                    <span class="comment-name">{{ $comment->author->name }}</span>
                    <span class="comment-ago">{{ $comment->created_at->diffForHumans() }}</span>
                  </div>
                  <div class="comment-text">{{ $comment->body }}</div>
                </div>
                @if ($comment->user_id === auth()->id())
                  <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-del-comment" title="Delete comment">✕</button>
                  </form>
                @endif
              </div>
            @endforeach
          </div>
        @endif

        {{-- Add comment --}}
        <form method="POST" action="{{ route('comments.store', $post) }}" class="add-comment">
          @csrf
          <input type="text" name="body" placeholder="Add a comment…" required>
          <button type="submit" class="btn-send">Send</button>
        </form>

      </div>
    </div>

  @empty
    <div class="empty-state">
      <div class="empty-icon">✦</div>
      <div class="empty-title">Nothing here yet</div>
      <div class="empty-sub">Be the first to share something above.</div>
    </div>
  @endforelse

</div>
</div>
</div>
@endsection