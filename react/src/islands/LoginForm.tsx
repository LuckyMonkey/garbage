import { useState, type FormEvent } from 'react';
import type { LoginProps, LoginUser } from '../types';
import { postJson } from '../shared';

export function LoginForm({ user: initialUser }: LoginProps): JSX.Element {
  const [user, setUser] = useState<LoginUser | null>(initialUser);
  const [error, setError] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);

  async function onSubmit(event: FormEvent<HTMLFormElement>): Promise<void> {
    event.preventDefault();
    setBusy(true);
    setError(null);
    const form = new FormData(event.currentTarget);
    try {
      const payload = await postJson<{ ok: boolean; user?: LoginUser; message?: string }>('/api/login.php', {
        email: String(form.get('email') ?? ''),
        password: String(form.get('password') ?? ''),
      });
      if (payload.ok && payload.user) {
        setUser(payload.user);
      } else {
        setError(payload.message ?? 'Login failed');
      }
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Login failed');
    } finally {
      setBusy(false);
    }
  }

  async function onLogout(): Promise<void> {
    setBusy(true);
    await fetch('/api/logout.php', { method: 'POST' });
    setUser(null);
    setBusy(false);
  }

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">Auth demo</p>
        <h2>User login</h2>
        <p className="lede">The form posts to PHP, sets a session, and can be enhanced by React.</p>
      </div>
      <div className="card__body">
        {user ? (
          <div className="status status--success" role="status">
            <strong>{user.display_name}</strong>
            <span>
              {user.email} · {user.role}
            </span>
            <form method="post" action="/api/logout.php" onSubmit={(event) => { event.preventDefault(); void onLogout(); }}>
              <button className="button button--ghost" type="submit" disabled={busy}>
                Log out
              </button>
            </form>
          </div>
        ) : (
          <form className="stack" method="post" action="/api/login.php" onSubmit={onSubmit}>
            <label className="field">
              <span>Email</span>
              <input type="email" name="email" defaultValue="demo@example.com" autoComplete="email" required />
            </label>
            <label className="field">
              <span>Password</span>
              <input type="password" name="password" defaultValue="demo123" autoComplete="current-password" required />
            </label>
            {error ? (
              <p className="status status--error" role="alert">
                {error}
              </p>
            ) : null}
            <button className="button" type="submit" disabled={busy}>
              {busy ? 'Signing in...' : 'Sign in'}
            </button>
            <p className="help-inline">Demo credentials: demo@example.com / demo123</p>
          </form>
        )}
      </div>
    </>
  );
}
