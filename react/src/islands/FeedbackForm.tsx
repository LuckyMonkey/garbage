import { useState, type FormEvent } from 'react';
import { postJson } from '../shared';

export function FeedbackForm(): JSX.Element {
  const [status, setStatus] = useState<string>('');
  const [busy, setBusy] = useState(false);

  async function onSubmit(event: FormEvent<HTMLFormElement>): Promise<void> {
    event.preventDefault();
    setBusy(true);
    setStatus('');
    const form = new FormData(event.currentTarget);
    try {
      const payload = await postJson<{ ok: boolean; message?: string }>('/api/feedback.php', {
        name: String(form.get('name') ?? ''),
        email: String(form.get('email') ?? ''),
        topic: String(form.get('topic') ?? 'general'),
        message: String(form.get('message') ?? ''),
      });
      setStatus(payload.ok ? 'Feedback stored.' : payload.message ?? 'Unable to store feedback.');
      event.currentTarget.reset();
    } catch (err) {
      setStatus(err instanceof Error ? err.message : 'Unable to store feedback.');
    } finally {
      setBusy(false);
    }
  }

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">Forms</p>
        <h2>Feedback capture</h2>
        <p className="lede">A responsive form that stores submissions in Postgres.</p>
      </div>
      <div className="card__body">
        <form className="stack" method="post" action="/api/feedback.php" onSubmit={onSubmit}>
          <div className="grid-2">
            <label className="field">
              <span>Name</span>
              <input type="text" name="name" autoComplete="name" required />
            </label>
            <label className="field">
              <span>Email</span>
              <input type="email" name="email" autoComplete="email" required />
            </label>
          </div>
          <label className="field">
            <span>Topic</span>
            <select name="topic" required>
              <option value="general">General</option>
              <option value="bug">Bug report</option>
              <option value="feature">Feature request</option>
            </select>
          </label>
          <label className="field">
            <span>Message</span>
            <textarea name="message" rows={4} required />
          </label>
          {status ? (
            <p className="status" role="status" aria-live="polite">
              {status}
            </p>
          ) : null}
          <button className="button" type="submit" disabled={busy}>
            {busy ? 'Saving...' : 'Submit feedback'}
          </button>
        </form>
      </div>
    </>
  );
}
