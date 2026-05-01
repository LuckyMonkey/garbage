import { useEffect, useState } from 'react';
import type { Theme } from '../types';
import { postJson } from '../shared';

export function ThemeToggle({ theme }: { theme: Theme }): JSX.Element {
  const [currentTheme, setCurrentTheme] = useState<Theme>(theme);
  const nextTheme: Theme = currentTheme === 'dark' ? 'light' : 'dark';

  useEffect(() => {
    document.documentElement.dataset.theme = currentTheme;
    document.body.dataset.theme = currentTheme;
  }, [currentTheme]);

  async function applyTheme(): Promise<void> {
    const payload = await postJson<{ ok: boolean; theme: Theme }>('/api/theme.php', { theme: nextTheme });
    if (payload.ok) {
      setCurrentTheme(payload.theme);
    }
  }

  return (
    <form className="theme-toggle" method="post" action="/api/theme.php" onSubmit={(event) => { event.preventDefault(); void applyTheme(); }} data-island="theme-toggle">
      <input type="hidden" name="theme" value={nextTheme} />
      <button className="chip-button" type="submit" aria-label={`Switch to ${nextTheme} mode`}>
        <span className="chip-button__icon" aria-hidden="true">
          <i className={`fa-solid ${currentTheme === 'dark' ? 'fa-moon' : 'fa-sun'}`} />
        </span>
        <span className="chip-button__label">{currentTheme === 'dark' ? 'Dark mode' : 'Light mode'}</span>
      </button>
      <noscript>
        <p className="help-inline">JavaScript is off. Submit this form to change the theme.</p>
      </noscript>
    </form>
  );
}
