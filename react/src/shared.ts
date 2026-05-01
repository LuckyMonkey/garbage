export function readProps<T>(node: HTMLElement): T {
  const raw = node.dataset.props ?? '{}';
  try {
    return JSON.parse(raw) as T;
  } catch {
    return {} as T;
  }
}

export function money(cents: number): string {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
  }).format(cents / 100);
}

export function clamp(value: number, min: number, max: number): number {
  return Math.max(min, Math.min(max, value));
}

export function toQuery(params: Record<string, string | number | undefined>): string {
  const search = new URLSearchParams();
  for (const [key, value] of Object.entries(params)) {
    if (value === undefined) {
      continue;
    }
    search.set(key, String(value));
  }
  return search.toString();
}

export async function postJson<T>(url: string, body: unknown): Promise<T> {
  const response = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
    },
    body: JSON.stringify(body),
  });
  const payload = (await response.json()) as T;
  if (!response.ok) {
    throw payload;
  }
  return payload;
}

export function monthKey(date: Date): string {
  return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
}

export function shiftMonth(month: string, delta: number): string {
  const [year, monthIndex] = month.split('-').map(Number);
  const date = new Date(year, monthIndex - 1 + delta, 1);
  return monthKey(date);
}

export function formatMonthLabel(month: string): string {
  const [year, monthIndex] = month.split('-').map(Number);
  return new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' }).format(
    new Date(year, monthIndex - 1, 1),
  );
}

export function buildCalendarGrid(month: string): Array<Array<{ day: number; muted: boolean }>> {
  const [year, monthIndex] = month.split('-').map(Number);
  const first = new Date(year, monthIndex - 1, 1);
  const lastDay = new Date(year, monthIndex, 0).getDate();
  const leading = first.getDay();
  const cells: Array<{ day: number; muted: boolean }> = [];

  for (let i = leading - 1; i >= 0; i -= 1) {
    cells.push({ day: 0 - i, muted: true });
  }

  for (let day = 1; day <= lastDay; day += 1) {
    cells.push({ day, muted: false });
  }

  while (cells.length % 7 !== 0) {
    cells.push({ day: cells.length - lastDay + 1, muted: true });
  }

  const rows: Array<Array<{ day: number; muted: boolean }>> = [];
  for (let i = 0; i < cells.length; i += 7) {
    rows.push(cells.slice(i, i + 7));
  }
  return rows;
}

