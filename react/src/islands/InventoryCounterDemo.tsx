import { useMemo, useState } from 'react';
import type { InventoryItem, InventoryProps } from '../types';
import { clamp, money, postJson, toQuery } from '../shared';

function inventoryLabel(item: InventoryItem): string {
  const status = item.stock <= item.min_stock ? 'Low stock' : 'Healthy';
  return `${item.name} · ${status}`;
}

export function InventoryCounterDemo(props: InventoryProps): JSX.Element {
  const [items, setItems] = useState<InventoryItem[]>(props.items);
  const [filter, setFilter] = useState('');
  const [selectedSku, setSelectedSku] = useState(props.selected && 'sku' in props.selected ? props.selected.sku : props.items[0]?.sku ?? '');
  const selected = useMemo(() => items.find((item) => item.sku === selectedSku) ?? items[0], [items, selectedSku]);

  const filtered = useMemo(
    () =>
      items.filter((item) =>
        [item.name, item.sku, item.category].some((value) => value.toLowerCase().includes(filter.toLowerCase())),
      ),
    [filter, items],
  );

  const barcodeSrc = selected
    ? `/image.php?${toQuery({
        variant: 'barcode',
        title: selected.barcode_value,
        accent: '0f766e',
      })}`
    : props.barcode_src;
  const qrSrc = selected
    ? `/image.php?${toQuery({
        variant: 'qr',
        title: selected.qr_value,
        accent: '0f766e',
      })}`
    : props.qr_src;

  async function adjust(delta: number): Promise<void> {
    if (!selected) {
      return;
    }
    const payload = await postJson<{ ok: boolean; item?: InventoryItem }>('/api/inventory-adjust.php', {
      id: selected.id,
      delta,
    });
    if (payload.ok && payload.item) {
      setItems((current) => current.map((item) => (item.id === payload.item?.id ? payload.item! : item)));
    }
  }

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">Inventory</p>
        <h2>Counter, barcode, and QR preview</h2>
        <p className="lede">This island reads live stock rows from Postgres and previews generated codes from PHP.</p>
      </div>
      <div className="card__body">
        <label className="field">
          <span>Filter inventory</span>
          <input value={filter} onChange={(event) => setFilter(event.target.value)} placeholder="Search SKU, name, or category" />
        </label>
        <div className="inventory-grid">
          {filtered.map((item) => (
            <button
              className={`inventory-card ${item.sku === selectedSku ? 'inventory-card--active' : ''}`}
              type="button"
              key={item.id}
              onClick={() => setSelectedSku(item.sku)}
              aria-pressed={item.sku === selectedSku}
            >
              <strong>{item.name}</strong>
              <span>{item.sku}</span>
              <em>{inventoryLabel(item)}</em>
              <div className="inventory-card__footer">
                <span>{item.category}</span>
                <strong>{item.stock} {item.unit}</strong>
              </div>
            </button>
          ))}
        </div>
        {selected ? (
          <div className="inventory-panel">
            <div className="inventory-panel__codes">
              <img src={barcodeSrc} alt="Barcode preview" />
              <img src={qrSrc} alt="QR preview" />
            </div>
            <div className="inventory-panel__summary">
              <strong>{selected.name}</strong>
              <p>
                {selected.category} · {selected.sku}
              </p>
              <div className="stepper">
                <button className="button button--ghost" type="button" onClick={() => void adjust(-1)} aria-label={`Decrease stock for ${selected.name}`}>
                  -
                </button>
                <span>{selected.stock}</span>
                <button className="button button--ghost" type="button" onClick={() => void adjust(1)} aria-label={`Increase stock for ${selected.name}`}>
                  +
                </button>
              </div>
              <p className="help-inline">
                Min stock {selected.min_stock} · {money(selected.stock * 100)}
              </p>
            </div>
          </div>
        ) : null}
      </div>
    </>
  );
}
