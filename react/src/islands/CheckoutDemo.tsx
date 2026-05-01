import { useMemo, useState } from 'react';
import type { CheckoutItem, CheckoutProps, CheckoutShippingMethod } from '../types';
import { clamp, money, postJson } from '../shared';

function computeSubtotal(items: CheckoutItem[]): number {
  return items.reduce((sum, item) => sum + item.price_cents * item.quantity, 0);
}

export function CheckoutDemo(props: CheckoutProps): JSX.Element {
  const [items, setItems] = useState<CheckoutItem[]>(props.items);
  const [coupon, setCoupon] = useState(props.coupon);
  const [shippingMethod, setShippingMethod] = useState(props.shipping_method);
  const [customerName, setCustomerName] = useState(props.customer_name);
  const [email, setEmail] = useState(props.email);
  const [status, setStatus] = useState<string>('Ready to place order.');
  const [busy, setBusy] = useState(false);

  const shipping = useMemo<CheckoutShippingMethod | undefined>(
    () => props.shipping_methods.find((method) => method.id === shippingMethod) ?? props.shipping_methods[0],
    [props.shipping_methods, shippingMethod],
  );

  const subtotal = useMemo(() => computeSubtotal(items), [items]);
  const tax = Math.round(subtotal * 0.0875);
  const discount = coupon.toUpperCase() === 'SAVE10' ? 1000 : 0;
  const total = subtotal + (shipping?.price_cents ?? 0) + tax - discount;

  function adjustItem(index: number, delta: number): void {
    setItems((current) =>
      current.map((item, itemIndex) => (itemIndex === index ? { ...item, quantity: clamp(item.quantity + delta, 1, 99) } : item)),
    );
  }

  async function submitOrder(): Promise<void> {
    setBusy(true);
    setStatus('Submitting order...');
    try {
      const payload = await postJson<{ ok: boolean; order?: { order_ref: string; total_cents: number } }>('/api/checkout.php', {
        customer_name: customerName,
        email,
        coupon,
        shipping_method: shippingMethod,
        shipping_cents: shipping?.price_cents ?? 0,
        discount_cents: discount,
        items,
      });
      if (payload.ok && payload.order) {
        setStatus(`Order ${payload.order.order_ref} stored for ${money(payload.order.total_cents)}.`);
      } else {
        setStatus('Checkout failed.');
      }
    } catch (err) {
      setStatus(err instanceof Error ? err.message : 'Checkout failed.');
    } finally {
      setBusy(false);
    }
  }

  return (
    <>
      <div className="card__header">
        <p className="eyebrow">Checkout</p>
        <h2>Cart, taxes, shipping, and promo codes</h2>
        <p className="lede">This demo behaves like a real checkout, but it remains lightweight and fast.</p>
      </div>
      <div className="card__body">
        <div className="checkout">
          {items.map((item, index) => (
            <article className="checkout-item" key={item.name}>
              <div>
                <strong>{item.name}</strong>
                <p>{item.description}</p>
              </div>
              <div className="checkout-item__meta">
                <div className="stepper" aria-label={`${item.name} quantity`}>
                  <button type="button" className="button button--ghost" onClick={() => adjustItem(index, -1)}>
                    -
                  </button>
                  <span>{item.quantity}</span>
                  <button type="button" className="button button--ghost" onClick={() => adjustItem(index, 1)}>
                    +
                  </button>
                </div>
                <strong>{money(item.price_cents * item.quantity)}</strong>
              </div>
            </article>
          ))}
        </div>
        <div className="checkout-summary" aria-live="polite">
          <div>
            <span>Subtotal</span>
            <strong>{money(subtotal)}</strong>
          </div>
          <div>
            <span>Tax</span>
            <strong>{money(tax)}</strong>
          </div>
          <div>
            <span>Shipping</span>
            <strong>{money(shipping?.price_cents ?? 0)}</strong>
          </div>
          <div>
            <span>Discount</span>
            <strong>-{money(discount)}</strong>
          </div>
          <div className="checkout-summary__total">
            <span>Total</span>
            <strong>{money(total)}</strong>
          </div>
        </div>
        <form className="stack" method="post" action="/api/checkout.php" onSubmit={(event) => { event.preventDefault(); void submitOrder(); }}>
          <input type="hidden" name="items_json" value={JSON.stringify(items)} />
          <input type="hidden" name="shipping_cents" value={String(shipping?.price_cents ?? 0)} />
          <input type="hidden" name="discount_cents" value={String(discount)} />
          <div className="grid-2">
            <label className="field">
              <span>Name</span>
              <input name="customer_name" value={customerName} onChange={(event) => setCustomerName(event.target.value)} />
            </label>
            <label className="field">
              <span>Email</span>
              <input type="email" name="email" value={email} onChange={(event) => setEmail(event.target.value)} />
            </label>
          </div>
          <div className="grid-2">
            <label className="field">
              <span>Coupon</span>
              <input name="coupon" value={coupon} onChange={(event) => setCoupon(event.target.value)} />
            </label>
            <label className="field">
              <span>Shipping</span>
              <select name="shipping_method" value={shippingMethod} onChange={(event) => setShippingMethod(event.target.value)}>
                {props.shipping_methods.map((method) => (
                  <option key={method.id} value={method.id}>
                    {method.label} - {money(method.price_cents)}
                  </option>
                ))}
              </select>
            </label>
          </div>
          <button className="button" type="submit" disabled={busy}>
            {busy ? 'Submitting...' : 'Place order'}
          </button>
          <p className="status" role="status" aria-live="polite">
            {status}
          </p>
        </form>
      </div>
    </>
  );
}
