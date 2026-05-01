import { useMemo, useState } from 'react';
import type { CalendarProps } from '../types';
import { buildCalendarGrid, formatMonthLabel, shiftMonth } from '../shared';

export function CalendarWidget({ month, events }: CalendarProps): JSX.Element {
  const [visibleMonth, setVisibleMonth] = useState(month);
  const grid = useMemo(() => buildCalendarGrid(visibleMonth), [visibleMonth]);
  const visibleLabel = formatMonthLabel(visibleMonth);

  const eventCount = events.length;

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">Calendar</p>
        <h2>Responsive event grid</h2>
        <p className="lede">Semantic markup keeps the schedule readable even without JavaScript.</p>
      </div>
      <div className="card__body">
        <div className="calendar">
          <div className="calendar__toolbar">
            <button className="button button--ghost" type="button" onClick={() => setVisibleMonth(shiftMonth(visibleMonth, -1))}>
              Prev
            </button>
            <strong>{visibleLabel}</strong>
            <button className="button button--ghost" type="button" onClick={() => setVisibleMonth(shiftMonth(visibleMonth, 1))}>
              Next
            </button>
          </div>
          <table className="calendar__table">
            <thead>
              <tr>
                {['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].map((label) => (
                  <th key={label} scope="col">
                    {label}
                  </th>
                ))}
              </tr>
            </thead>
            <tbody>
              {grid.map((week, index) => (
                <tr key={`${visibleMonth}-${index}`}>
                  {week.map((cell, cellIndex) => (
                    <td key={`${cell.day}-${cellIndex}`}>
                      <span className={cell.muted ? 'calendar__day calendar__day--muted' : 'calendar__day'}>{Math.abs(cell.day)}</span>
                      {!cell.muted && index === 0 && cell.day % 4 === 0 ? <span className="calendar__event">Workshop</span> : null}
                    </td>
                  ))}
                </tr>
              ))}
            </tbody>
          </table>
          <div className="calendar__list">
            {events.map((event) => (
              <article className="calendar-item" key={event.id} style={{ ['--event-color' as never]: event.color }}>
                <strong>{event.title}</strong>
                <span>{new Date(event.starts_at).toLocaleString()}</span>
              </article>
            ))}
          </div>
          <p className="help-inline">{eventCount} upcoming events loaded from Postgres.</p>
        </div>
      </div>
    </>
  );
}

