export type Theme = 'dark' | 'light';

export interface CheckoutItem {
  name: string;
  description: string;
  quantity: number;
  price_cents: number;
}

export interface CheckoutShippingMethod {
  id: string;
  label: string;
  price_cents: number;
}

export interface CheckoutProps {
  customer_name: string;
  email: string;
  coupon: string;
  shipping_method: string;
  shipping_methods: CheckoutShippingMethod[];
  items: CheckoutItem[];
  subtotal_cents: number;
  shipping_cents: number;
  tax_cents: number;
  discount_cents: number;
  total_cents: number;
  order_ref: string;
}

export interface ImageEditorProps {
  title: string;
  variant: string;
  accent: string;
  overlay: string;
  src: string;
}

export interface FileSorterFile {
  name: string;
  size?: number;
}

export interface FileSorterProps {
  groups: Record<string, string[]>;
  files: FileSorterFile[];
}

export interface InventoryItem {
  id: number;
  sku: string;
  name: string;
  category: string;
  stock: number;
  min_stock: number;
  unit: string;
  barcode_value: string;
  qr_value: string;
}

export interface InventoryProps {
  items: InventoryItem[];
  selected: InventoryItem | Record<string, never>;
  barcode_src: string;
  qr_src: string;
}

export interface RecipeIngredient {
  name: string;
  amount: number;
  unit: string;
}

export interface RecipeProps {
  name: string;
  servings: number;
  target_servings: number;
  ingredients: RecipeIngredient[];
}

export interface LiveSnapshot {
  app: string;
  theme: Theme;
  plain_mode: boolean;
  sheet_count: number;
  table_counts: Record<string, number>;
  user: Record<string, unknown> | null;
  generated_at: string;
}

export interface LoginUser {
  id: number;
  email: string;
  display_name: string;
  role: string;
}

export interface GisSite {
  id: number;
  name: string;
  kind: string;
  lat: number;
  lng: number;
  notes: string;
}

export interface GisProps {
  sites: GisSite[];
}

export interface LoginProps {
  user: LoginUser | null;
}

export interface CalendarEvent {
  id: number;
  title: string;
  starts_at: string;
  ends_at: string;
  color: string;
  notes: string;
}

export interface CalendarProps {
  month: string;
  events: CalendarEvent[];
}
