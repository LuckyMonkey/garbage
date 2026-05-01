import { useDeferredValue, useMemo, useState } from 'react';
import type { ImageEditorProps } from '../types';
import { toQuery } from '../shared';

const variants = [
  { value: 'gradient', label: 'Gradient' },
  { value: 'portrait', label: 'Portrait' },
  { value: 'chart', label: 'Chart' },
  { value: 'barcode', label: 'Barcode' },
  { value: 'qr', label: 'QR style' },
] as const;

export function ImageEditorDemo(props: ImageEditorProps): JSX.Element {
  const [title, setTitle] = useState(props.title);
  const [variant, setVariant] = useState(props.variant);
  const [accent, setAccent] = useState(props.accent);
  const [overlay, setOverlay] = useState(props.overlay);

  const deferredTitle = useDeferredValue(title);
  const deferredAccent = useDeferredValue(accent);
  const deferredOverlay = useDeferredValue(overlay);
  const src = useMemo(
    () =>
      `/image.php?${toQuery({
        variant,
        title: deferredTitle,
        accent: deferredAccent,
        overlay: deferredOverlay,
      })}`,
    [variant, deferredTitle, deferredAccent, deferredOverlay],
  );

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">Image manipulator</p>
        <h2>PHP-rendered image controls</h2>
        <p className="lede">Tune the preview, then regenerate the image from the PHP endpoint.</p>
      </div>
      <div className="card__body">
        <div className="image-editor__preview">
          <img src={src} alt="Editable PHP generated image preview" />
        </div>
        <div className="grid-2">
          <label className="field">
            <span>Title</span>
            <input value={title} onChange={(event) => setTitle(event.target.value)} />
          </label>
          <label className="field">
            <span>Variant</span>
            <select value={variant} onChange={(event) => setVariant(event.target.value)}>
              {variants.map((entry) => (
                <option key={entry.value} value={entry.value}>
                  {entry.label}
                </option>
              ))}
            </select>
          </label>
        </div>
        <div className="grid-2">
          <label className="field">
            <span>Accent</span>
            <input value={accent} onChange={(event) => setAccent(event.target.value)} />
          </label>
          <label className="field">
            <span>Overlay</span>
            <input value={overlay} onChange={(event) => setOverlay(event.target.value)} />
          </label>
        </div>
        <p className="help-inline">The React layer updates the image URL; PHP generates the SVG response.</p>
      </div>
    </>
  );
}

