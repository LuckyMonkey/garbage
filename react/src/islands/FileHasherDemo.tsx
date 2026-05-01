import { useMemo, useState, type ChangeEvent } from 'react';
import { postJson } from '../shared';

type FileHashResult = {
  ok: boolean;
  hash?: {
    file_name: string;
    original_name: string;
    mime_type: string;
    size_bytes: number;
    sha256: string;
    md5: string;
    id: number;
  };
  message?: string;
};

async function fileToPayload(file: File): Promise<{ name: string; mime_type: string; content_b64: string }> {
  const buffer = await file.arrayBuffer();
  const bytes = new Uint8Array(buffer);
  let binary = '';
  const chunkSize = 0x8000;
  for (let i = 0; i < bytes.length; i += chunkSize) {
    const chunk = bytes.subarray(i, i + chunkSize);
    binary += String.fromCharCode(...chunk);
  }
  return {
    name: file.name,
    mime_type: file.type || 'application/octet-stream',
    content_b64: btoa(binary),
  };
}

export function FileHasherDemo(): JSX.Element {
  const [text, setText] = useState('');
  const [fileName, setFileName] = useState('');
  const [filePayload, setFilePayload] = useState<{ name: string; mime_type: string; content_b64: string } | null>(null);
  const [result, setResult] = useState<FileHashResult['hash'] | null>(null);
  const [status, setStatus] = useState<string>('Ready.');
  const [busy, setBusy] = useState(false);

  const activeLabel = useMemo(() => filePayload?.name ?? 'text.txt', [filePayload]);

  async function onPickFile(event: ChangeEvent<HTMLInputElement>): Promise<void> {
    const file = event.target.files?.[0];
    if (!file) {
      return;
    }
    setFileName(file.name);
    setStatus(`Prepared ${file.name}.`);
    setFilePayload(await fileToPayload(file));
  }

  async function runHash(): Promise<void> {
    setBusy(true);
    setStatus('Hashing...');
    try {
      const payload = filePayload ?? { name: fileName || 'text.txt', mime_type: 'text/plain', content: text };
      const response = await postJson<FileHashResult>(
        '/api/file-hash.php',
        filePayload ? payload : { ...payload, content: text },
      );
      setResult(response.hash ?? null);
      setStatus(response.ok ? 'Hash stored in Postgres.' : response.message ?? 'Hash failed.');
    } catch (error) {
      setStatus(error instanceof Error ? error.message : 'Hash failed.');
    } finally {
      setBusy(false);
    }
  }

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">File hasher</p>
        <h2>Server-side SHA-256 and MD5</h2>
        <p className="lede">Choose a real file or hash pasted text. PHP stores the result and returns a persisted audit row.</p>
      </div>
      <div className="card__body">
        <form className="stack" method="post" action="/api/file-hash.php" encType="multipart/form-data" onSubmit={(event) => { event.preventDefault(); void runHash(); }}>
          <label className="field">
            <span>Select a file</span>
            <input type="file" name="file" onChange={onPickFile} />
          </label>
          <label className="field">
            <span>Or hash text</span>
            <textarea name="content" value={text} rows={5} placeholder="Hash this text if no file is selected." onChange={(event) => setText(event.target.value)} />
          </label>
          <button className="button" type="submit" disabled={busy}>
            {busy ? 'Hashing...' : `Hash ${activeLabel}`}
          </button>
        </form>
        <p className="status" role="status" aria-live="polite">
          {status}
        </p>
        {result ? (
          <div className="hash-result">
            <div><span>Name</span><strong>{result.original_name}</strong></div>
            <div><span>Size</span><strong>{result.size_bytes} bytes</strong></div>
            <div><span>SHA-256</span><code>{result.sha256}</code></div>
            <div><span>MD5</span><code>{result.md5}</code></div>
          </div>
        ) : null}
      </div>
    </>
  );
}
