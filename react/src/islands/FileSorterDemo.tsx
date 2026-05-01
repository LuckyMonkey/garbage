import { useMemo, useState } from 'react';
import type { FileSorterFile, FileSorterProps } from '../types';
import { postJson } from '../shared';

type SortResponse = {
  ok: boolean;
  sorted?: Record<string, string[]>;
  groups?: Record<string, string[]>;
  message?: string;
};

function listToText(files: FileSorterFile[]): string {
  return files.map((file) => file.name).join('\n');
}

function textToFiles(text: string): FileSorterFile[] {
  return text
    .split(/\r?\n/)
    .map((name) => name.trim())
    .filter(Boolean)
    .map((name) => ({ name }));
}

export function FileSorterDemo(props: FileSorterProps): JSX.Element {
  const [text, setText] = useState('');
  const [picked, setPicked] = useState<FileSorterFile[]>([]);
  const [result, setResult] = useState<Record<string, string[]> | null>(null);
  const [busy, setBusy] = useState(false);

  const fileCount = useMemo(() => Math.max(textToFiles(text).length, picked.length), [picked.length, text]);

  async function sortFiles(): Promise<void> {
    setBusy(true);
    try {
      const payload = await postJson<SortResponse>('/api/filesort.php', {
        files: picked.length > 0 ? picked : textToFiles(text),
      });
      setResult(payload.sorted ?? null);
    } finally {
      setBusy(false);
    }
  }

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">File sorter</p>
        <h2>React input, PHP classifier</h2>
        <p className="lede">Drop filenames or paste a list. PHP sorts them into categories and returns a batch log.</p>
      </div>
      <div className="card__body">
        <form className="file-drop" method="post" action="/api/filesort.php" encType="multipart/form-data" onSubmit={(event) => { event.preventDefault(); void sortFiles(); }}>
          <p className="file-drop__hint">Paste file names here or upload files. PHP classifies the batch either way.</p>
          <label className="field">
            <span>Upload files</span>
            <input
              type="file"
              name="files[]"
              multiple
              onChange={(event) => {
                const files = Array.from(event.target.files ?? []).map((file) => ({ name: file.name, size: file.size }));
                setPicked(files);
              }}
            />
          </label>
          <label className="field">
            <span>Paste filenames</span>
            <textarea name="file_names" value={text} rows={6} placeholder="one-file.php&#10;logo.svg&#10;report.pdf" onChange={(event) => setText(event.target.value)} />
          </label>
        <button className="button" type="submit" disabled={busy}>
          {busy ? 'Sorting...' : `Sort ${fileCount} files with PHP`}
          </button>
        </form>
        <p className="status" role="status" aria-live="polite">
          {result ? 'Sorted batch returned from PHP.' : 'Ready to sort files.'}
        </p>
        <div className="file-sorter__columns">
          {Object.entries(props.groups).map(([group, extensions]) => (
            <article className="file-group" key={group}>
              <strong>{group}</strong>
              <p>{extensions.map((ext) => `.${ext}`).join(', ')}</p>
            </article>
          ))}
        </div>
        {result ? (
          <div className="file-sorter__result">
            {Object.entries(result).map(([group, names]) => (
              <article className="file-result-group" key={group}>
                <strong>{group}</strong>
                <ul>
                  {names.map((name) => (
                    <li key={name}>{name}</li>
                  ))}
                </ul>
              </article>
            ))}
          </div>
        ) : null}
      </div>
    </>
  );
}
