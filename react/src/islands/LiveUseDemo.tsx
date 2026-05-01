import { Suspense, use } from 'react';
import type { LiveSnapshot } from '../types';

const livePromise = fetch('/api/live.php').then(async (response) => response.json() as Promise<LiveSnapshot>);

function LiveBody(): JSX.Element {
  const live = use(livePromise);
  return <pre className="code-block">{JSON.stringify(live, null, 2)}</pre>;
}

export function LiveUseDemo({ snapshot }: { snapshot: LiveSnapshot }): JSX.Element {
  return (
    <>
      <div className="card__header">
        <p className="eyebrow">React use()</p>
        <h2>Live data promise</h2>
        <p className="lede">This island demonstrates a promise-driven read with use().</p>
      </div>
      <div className="card__body">
        <Suspense fallback={<pre className="code-block">{JSON.stringify(snapshot, null, 2)}</pre>}>
          <LiveBody snapshot={snapshot} />
        </Suspense>
      </div>
    </>
  );
}
