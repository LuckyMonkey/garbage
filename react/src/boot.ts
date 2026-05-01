import { createRoot, hydrateRoot } from 'react-dom/client';
import type { CheckoutProps, CalendarProps, FileSorterProps, GisSite, ImageEditorProps, InventoryProps, LiveSnapshot, LoginProps, RecipeProps, Theme } from './types';
import { readProps } from './shared';
import { CheckoutDemo } from './islands/CheckoutDemo';
import { CalendarWidget } from './islands/CalendarWidget';
import { FileSorterDemo } from './islands/FileSorterDemo';
import { FileHasherDemo } from './islands/FileHasherDemo';
import { ImageEditorDemo } from './islands/ImageEditorDemo';
import { GisDemo } from './islands/GisDemo';
import { InventoryCounterDemo } from './islands/InventoryCounterDemo';
import { LiveUseDemo } from './islands/LiveUseDemo';
import { LoginForm } from './islands/LoginForm';
import { FeedbackForm } from './islands/FeedbackForm';
import { RecipeScalerDemo } from './islands/RecipeScalerDemo';
import { ThemeToggle } from './islands/ThemeToggle';

type IslandMount = (node: HTMLElement) => void;

function mount<T>(node: HTMLElement, render: (props: T) => JSX.Element): void {
  const root = createRoot(node);
  root.render(render(readProps<T>(node)));
}

function hydrate<T>(node: HTMLElement, render: (props: T) => JSX.Element): void {
  hydrateRoot(node, render(readProps<T>(node)));
}

const islands: Record<string, IslandMount> = {
  'theme-toggle': (node) => hydrate<{ theme: Theme }>(node, (props) => <ThemeToggle {...props} />),
  'auth-login': (node) => hydrate<LoginProps>(node, (props) => <LoginForm {...props} />),
  'feedback-form': (node) => hydrate<Record<string, never>>(node, () => <FeedbackForm />),
  'calendar-widget': (node) => mount<CalendarProps>(node, (props) => <CalendarWidget {...props} />),
  'use-demo': (node) => mount<{ snapshot: LiveSnapshot }>(node, (props) => <LiveUseDemo {...props} />),
  'checkout-demo': (node) => hydrate<CheckoutProps>(node, (props) => <CheckoutDemo {...props} />),
  'image-editor': (node) => mount<ImageEditorProps>(node, (props) => <ImageEditorDemo {...props} />),
  'file-sorter': (node) => hydrate<FileSorterProps>(node, (props) => <FileSorterDemo {...props} />),
  'file-hasher': (node) => hydrate<Record<string, never>>(node, () => <FileHasherDemo />),
  'inventory-counter': (node) => mount<InventoryProps>(node, (props) => <InventoryCounterDemo {...props} />),
  'recipe-scaler': (node) => mount<RecipeProps>(node, (props) => <RecipeScalerDemo {...props} />),
  'gis-demo': (node) => mount<{ sites: GisSite[] }>(node, (props) => <GisDemo {...props} />),
};

export function boot(): void {
  document.querySelectorAll<HTMLElement>('[data-island]').forEach((node) => {
    const name = node.dataset.island ?? '';
    const mountIsland = islands[name];
    if (mountIsland) {
      mountIsland(node);
    }
  });

  const theme = document.documentElement.dataset.theme as Theme | undefined;
  if (theme) {
    document.body.dataset.theme = theme;
  }
}
